<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {        
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instance_id')->constrained('instances')->onDelete('cascade');
            $table->foreignId('receiver_instance_id')->constrained('instances')->onDelete('cascade');
            $table->string('recipient_phone')->nullable();
            $table->text('content');
            $table->string('message_type')->default('text');
            $table->enum('status', ['queued', 'sent', 'delivered', 'failed'])->default('queued');
            $table->json('metadata')->nullable();
            $table->text('generation_prompt')->nullable();
            $table->string('model_used')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->unsignedTinyInteger('retry_count')->default(0);
            $table->timestamp('next_retry_at')->nullable();
            $table->string('idempotency_key')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            
            // Indexes para consultas comuns
            $table->index('instance_id');
            $table->index('receiver_instance_id');
            $table->index('recipient_phone');
            $table->index('status');
            $table->index('sent_at');
            $table->index('scheduled_at');
            $table->index('next_retry_at');
            $table->unique('idempotency_key');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
