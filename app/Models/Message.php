<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    /** @use HasFactory<\Database\Factories\MessageFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'instance_id',
        'receiver_instance_id',
        'recipient_phone',
        'content',
        'message_type',
        'status',
        'metadata',
        'generation_prompt',
        'model_used',
        'error_message',
        'scheduled_at',
        'retry_count',
        'next_retry_at',
        'idempotency_key',
        'sent_at',
        'delivered_at',
        'read_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'metadata' => 'json',
        'scheduled_at' => 'datetime',
        'next_retry_at' => 'datetime',
        'retry_count' => 'integer',
        'sent_at' => 'datetime',
        'delivered_at' => 'datetime',
        'read_at' => 'datetime',
    ];

    /**
     * Get the instance that sent the message.
     */
    public function instance()
    {
        return $this->belongsTo(Instance::class, 'instance_id');
    }

    /**
     * Marca esta mensagem como enviada.
     *
     * @return bool
     */
    public function markAsSent(): bool
    {
        return $this->update([
            'status' => 'sent',
            'sent_at' => now(),
        ]);
    }

    /**
     * Marca esta mensagem como entregue.
     *
     * @return bool
     */
    public function markAsDelivered(): bool
    {
        return $this->update([
            'status' => 'delivered',
            'delivered_at' => now(),
        ]);
    }

    /**
     * Marca esta mensagem como lida.
     *
     * @return bool
     */
    public function markAsRead(): bool
    {
        return $this->update([
            'status' => 'read',
            'read_at' => now(),
        ]);
    }

    /**
     * Marca esta mensagem como falha.
     *
     * @param string|null $errorMessage
     * @return bool
     */
    public function markAsFailed(?string $errorMessage = null): bool
    {
        $attributes = ['status' => 'failed'];

        if ($errorMessage) {
            $attributes['error_message'] = $errorMessage;
        }

        return $this->update($attributes);
    }
}
