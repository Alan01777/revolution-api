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
        Schema::create('instance_instance_group', function (Blueprint $table) {
            $table->foreignId('instance_id')->constrained()->onDelete('cascade');
            $table->foreignId('instance_group_id')->constrained()->onDelete('cascade');
            $table->primary(['instance_id', 'instance_group_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instance_instance_group');
    }
};
