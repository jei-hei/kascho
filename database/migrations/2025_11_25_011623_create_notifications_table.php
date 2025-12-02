<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
Schema::create('notifications', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('student_id')->nullable(); // null = broadcast
    $table->string('title');
    $table->text('body');
    $table->enum('type', ['info','warning','action'])->default('info');
    $table->timestamp('read_at')->nullable();
    $table->unsignedBigInteger('created_by')->nullable();
    $table->timestamps();

    // ✅ Add indexes directly here
    $table->index(['student_id', 'read_at']);
    $table->index('type');
});
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
