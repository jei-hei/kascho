<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('scholarship_id');
            $table->unsignedBigInteger('student_id');
            $table->string('student_username')->nullable();
            $table->enum('status', ['pending','approved','rejected'])->default('pending');
            $table->timestamp('created_at')->useCurrent(); // you said no updated_at
            $table->index(['student_id', 'scholarship_id']);
            $table->index('status');
        });

        // ✅ Add indexes for optimization



    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
