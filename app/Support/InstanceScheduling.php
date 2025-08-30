<?php

namespace App\Support;

use App\Models\Instance;
use App\Models\Message;

class InstanceScheduling
{
    public static function reasonsNotEligible(Instance $i): array
    {
        $reasons = [];
        $now = now();
        if (($i->status ?? 'inactive') !== 'active') $reasons[] = 'status_not_active';
        if (empty($i->phone)) $reasons[] = 'missing_phone';
        // Temporarily allow instances without evolution_instance_id for testing
        // if (empty($i->evolution_instance_id)) $reasons[] = 'missing_connection';
        if ($i->paused_until && $now->lt($i->paused_until)) $reasons[] = 'paused_until_future';
        if ($i->cooldown_until && $now->lt($i->cooldown_until)) $reasons[] = 'cooldown_until_future';
        // sending_lock_until is scheduler-only and should not block a dispatched job
        if ($i->next_send_at && $now->lt($i->next_send_at)) $reasons[] = 'next_send_at_future';

        self::normalizeDailyCounter($i);
        if ($i->max_messages_per_day && $i->daily_sent_count >= $i->max_messages_per_day) $reasons[] = 'daily_limit_reached';
        if (!self::isAllowedDay($i)) $reasons[] = 'not_allowed_day';
        if (!self::withinWindow($i)) $reasons[] = 'outside_time_window';
        return $reasons;
    }

    public static function normalizeDailyCounter(Instance $i): void
    {
        $tz = $i->timezone ?: config('app.timezone');
        $nowTz = now($tz);
        $today = $nowTz->toDateString();
        
        // Reset counter if it's a new day
        if ($i->daily_count_date !== $today) {
            $i->forceFill([
                'daily_sent_count' => 0,
                'daily_count_date' => $today
            ])->save();
        }
    }

    public static function isAllowedDay(Instance $i): bool
    {
        if (!$i->allowed_days) return true;
        $tz = $i->timezone ?: config('app.timezone');
        $dow = (int) now($tz)->dayOfWeekIso; // 1..7
        $bit = 1 << ($dow - 1);
        return (bool) ($i->allowed_days & $bit);
    }

    public static function withinWindow(Instance $i): bool
    {
        if (empty($i->initial_schedule) || empty($i->final_schedule)) return true;
        $tz = $i->timezone ?: config('app.timezone');
        $now = now($tz);
        [$sh, $sm] = array_map('intval', explode(':', $i->initial_schedule));
        [$eh, $em] = array_map('intval', explode(':', $i->final_schedule));
        $start = $now->copy()->setTime($sh, $sm, 0);
        $end = $now->copy()->setTime($eh, $em, 0);

        if ($end->lessThanOrEqualTo($start)) {
            return $now->greaterThanOrEqualTo($start) || $now->lessThan($end);
        }
        return $now->betweenIncluded($start, $end);
    }

    public static function computeNextEligibleTime(Instance $i)
    {
        $tz = $i->timezone ?: config('app.timezone');
        $now = now($tz);

        $candidates = [];
        foreach (['paused_until', 'cooldown_until', 'sending_lock_until', 'next_send_at'] as $field) {
            if ($i->{$field}) {
                // Ensure we have a Carbon instance before calling copy()
                $fieldValue = $i->{$field};
                if (is_string($fieldValue)) {
                    $fieldValue = \Carbon\Carbon::parse($fieldValue);
                }
                if ($fieldValue && $now->lt($fieldValue)) {
                    $candidates[] = $fieldValue->copy()->setTimezone($tz);
                }
            }
        }

        if (!self::isAllowedDay($i) || !self::withinWindow($i)) {
            $target = self::nextWindowStart($i);
            if ($target) $candidates[] = $target;
        }

        if ($i->last_sent_at && $i->min_interval_seconds) {
            // Ensure we have a Carbon instance before calling copy()
            $lastSentAt = $i->last_sent_at;
            if (is_string($lastSentAt)) {
                $lastSentAt = \Carbon\Carbon::parse($lastSentAt);
            }
            $candidates[] = $lastSentAt->copy()->addSeconds($i->min_interval_seconds)->setTimezone($tz);
        }

        // Calculate optimal send time for uniform distribution
        if ($i->max_messages_per_day > 0 && self::withinWindow($i) && self::isAllowedDay($i)) {
            $optimalTime = self::calculateOptimalSendTime($i);
            if ($optimalTime) {
                $candidates[] = $optimalTime;
            }
        }

        if (empty($candidates)) {
            return now()->addMinutes(1);
        }
        $min = collect($candidates)->sort()->first();
        return $min->setTimezone(config('app.timezone'));
    }

    public static function nextWindowStart(Instance $i)
    {
        if (empty($i->initial_schedule)) return now()->addMinutes(5);
        $tz = $i->timezone ?: config('app.timezone');
        $now = now($tz);

        [$sh, $sm] = array_map('intval', explode(':', $i->initial_schedule));
        $start = $now->copy()->setTime($sh, $sm, 0);

        $probe = $start->copy();
        if ($now->greaterThan($start)) {
            $probe->addDay();
        }

        for ($j = 0; $j < 8; $j++) {
            $dow = (int) $probe->dayOfWeekIso;
            $bit = 1 << ($dow - 1);
            if (!$i->allowed_days || ($i->allowed_days & $bit)) {
                return $probe->setTimezone(config('app.timezone'));
            }
            $probe->addDay();
        }
        return now()->addDay();
    }

    /**
     * Calculate optimal send time to distribute messages uniformly throughout the day
     */
    public static function calculateOptimalSendTime(Instance $i)
    {
        if (!$i->max_messages_per_day || !$i->initial_schedule || !$i->final_schedule) {
            return null;
        }

        $tz = $i->timezone ?: config('app.timezone');
        $now = now($tz);
        
        [$sh, $sm] = array_map('intval', explode(':', $i->initial_schedule));
        [$eh, $em] = array_map('intval', explode(':', $i->final_schedule));
        
        $start = $now->copy()->setTime($sh, $sm, 0);
        $end = $now->copy()->setTime($eh, $em, 0);
        
        // If end time is before start time, it means it crosses midnight
        if ($end->lessThanOrEqualTo($start)) {
            if ($now->lessThan($end)) {
                // We're in the early hours of the next day
                $start = $start->subDay();
            } else {
                // We're in the late hours, end time is tomorrow
                $end = $end->addDay();
            }
        }
        
        // If we're before the window, return start time
        if ($now->lessThan($start)) {
            return $start->setTimezone(config('app.timezone'));
        }
        
        // If we're after the window, return next day's start
        if ($now->greaterThan($end)) {
            return self::nextWindowStart($i);
        }
        
        // Calculate remaining time and messages
        $remainingMinutes = $now->diffInMinutes($end);
        $remainingMessages = $i->max_messages_per_day - $i->daily_sent_count;
        
        if ($remainingMessages <= 0) {
            return self::nextWindowStart($i);
        }
        
        // Distribute remaining messages uniformly
        $intervalMinutes = max(1, floor($remainingMinutes / $remainingMessages));
        
        // Add some randomization to avoid predictable patterns
        $jitterMinutes = $i->jitter_seconds ? random_int(0, $i->jitter_seconds / 60) : 0;
        
        return $now->copy()->addMinutes($intervalMinutes + $jitterMinutes)->setTimezone(config('app.timezone'));
    }

    /**
     * Check if instance should have a response cooldown to avoid instant replies
     */
    public static function shouldApplyResponseCooldown(Instance $fromInstance, Instance $toInstance): bool
    {
        // Only apply cooldown if the recipient has received a message from the sender recently
        $recentMessage = \App\Models\Message::where('instance_id', $fromInstance->id)
            ->where('recipient_phone', $toInstance->phone)
            ->where('created_at', '>=', now()->subMinutes(
                min($fromInstance->response_cooldown_minutes ?? 5, 10) // Max 10 minutes cooldown
            ))
            ->exists();
            
        // Don't apply cooldown if the other instance initiated the last message
        $otherInitiatedLast = \App\Models\Message::where('instance_id', $toInstance->id)
            ->where('recipient_phone', $fromInstance->phone)
            ->where('created_at', '>', 
                \App\Models\Message::where('instance_id', $fromInstance->id)
                    ->where('recipient_phone', $toInstance->phone)
                    ->max('created_at') ?? now()
            )
            ->exists();
            
        return $recentMessage && !$otherInitiatedLast;
    }
}
