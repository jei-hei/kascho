<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable(); // who did the action
            $table->string('action');                          // what happened
            $table->unsignedBigInteger('target_id')->nullable(); // which record was affected
            $table->string('target_type')->nullable();         // model class name
            $table->timestamps();

            $table->index(['user_id', 'target_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
