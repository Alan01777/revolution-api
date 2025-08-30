<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Instance extends Model
{
    /** @use HasFactory<\Database\Factories\InstanceFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'evolution_instance_id',
        'name',
        'phone',
        'profile_name',
        'profile_pic_url',
        'integration',
        'token',
        'client_name',
        'connection_status',
        'disconnection_reason',
        'disconnection_at',
        'evolution_created_at',
        'evolution_updated_at',
        'status',
        'timezone',
        'allowed_days',
        'initial_schedule',
        'final_schedule',
        'min_interval_seconds',
        'max_messages_per_day',
        'jitter_seconds',
        'priority',
        'temperature',
        'next_send_at',
        'last_sent_at',
        'messages_sent_today',
        'daily_sent_count',
        'daily_count_date',
        'response_cooldown_minutes',
    ];

    /**
     * Attribute casting.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'allowed_days' => 'integer',
        'min_interval_seconds' => 'integer',
        'max_messages_per_day' => 'integer',
        'jitter_seconds' => 'integer',
        'priority' => 'integer',
        'temperature' => 'float',
        'messages_sent_today' => 'integer',
        'daily_sent_count' => 'integer',
        'daily_count_date' => 'date',
        'response_cooldown_minutes' => 'integer',
        'disconnection_reason' => 'integer',
        'next_send_at' => 'datetime',
        'last_sent_at' => 'datetime',
        'disconnection_at' => 'datetime',
        'evolution_created_at' => 'datetime',
        'evolution_updated_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];


    /**
     * The instance groups that belong to the instance.
     */
    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(InstanceGroup::class, 'instance_instance_group');
    }

    /**
     * Backward-compatible alias expected by orchestrator
     */
    public function instanceGroups(): BelongsToMany
    {
        return $this->groups();
    }

    /**
     * Get the messages sent by this instance.
     */
    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'instance_id');
    }
}
