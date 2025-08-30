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
        Schema::create('instances', function (Blueprint $table) {
            $table->id();
            $table->string('evolution_instance_id')->nullable()->unique();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('profile_name')->nullable();
            $table->text('profile_pic_url')->nullable();
            $table->string('integration')->nullable();
            $table->string('token')->nullable();
            $table->string('client_name')->nullable();
            $table->string('connection_status')->nullable();
            $table->integer('disconnection_reason')->nullable();
            $table->timestamp('disconnection_at')->nullable();
            $table->timestamp('evolution_created_at')->nullable();
            $table->timestamp('evolution_updated_at')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->enum('temperature', ['cold', 'warm', 'hot'])->default('cold');
            $table->time('initial_schedule')->default('07:00:00');
            $table->time('final_schedule')->default('22:00:00');
            $table->string('timezone', 64)->default('UTC');
            $table->unsignedTinyInteger('allowed_days')->default(127);
            $table->timestamp('next_send_at')->nullable();
            $table->timestamp('last_sent_at')->nullable();
            $table->unsignedSmallInteger('min_interval_seconds')->default(60);
            $table->unsignedSmallInteger('max_messages_per_day')->default(200);
            $table->unsignedSmallInteger('jitter_seconds')->default(30);
            $table->integer('response_cooldown_minutes')->default(15);
            $table->integer('daily_sent_count')->default(0);
            $table->date('daily_count_date')->nullable();
            $table->smallInteger('priority')->default(0);
            $table->timestamp('paused_until')->nullable();
            $table->timestamp('cooldown_until')->nullable();
            $table->timestamp('sending_lock_until')->nullable();
            $table->enum('health_status', ['ok', 'degraded', 'down'])->default('ok');
            $table->timestamp('last_error_at')->nullable();
            $table->text('last_error_message')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();

            // Indexes
            $table->unique(['name']);
            $table->index(['status', 'next_send_at']);
            $table->index('next_send_at');
            $table->index('paused_until');
            $table->index('cooldown_until');
            $table->index('sending_lock_until');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instances');
    }
};
