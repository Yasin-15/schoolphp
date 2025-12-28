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
        Schema::create('class_student', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('classes')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->string('academic_year');
            $table->integer('roll_number')->nullable();
            $table->date('enrollment_date');
            $table->enum('status', ['active', 'transferred', 'completed'])->default('active');
            $table->timestamps();
            
            $table->unique(['class_id', 'student_id', 'academic_year']);
            $table->index(['class_id', 'academic_year', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_student');
    }
};
