<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {

            $table->id();

            $table->string('student_id')->unique();
            $table->text('first_name');
            $table->text('middle_name')->nullable();
            $table->text('last_name');

            $table->enum('course', [
                'BSIT',
                'BSCS',
                'BSA',
                'BSBA',
                'BEED',
                'BSED'
            ]);

            $table->enum('year_level', [
                '1st Year',
                '2nd Year',
                '3rd Year',
                '4th Year'
            ]);

            $table->enum('school_year', [
                '2025-2026',
                '2026-2027',
                '2027-2028',
                '2028-2029'
            ]);

            $table->enum('semester', [
                '1st Semester',
                '2nd Semester',
                'Summer'
            ]);

            $table->date('enrollment_date');
            $table->integer('tuition_fee');
            $table->integer('payment')
                ->default(0);
            $table->integer('balance')
                ->default(0);
            $table->text('payment_proof')
                ->nullable();
            $table->enum('status', [
                'Pending',
                'Enrolled'
            ])->default('Pending');
            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};