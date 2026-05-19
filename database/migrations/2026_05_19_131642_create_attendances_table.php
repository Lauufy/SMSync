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
        Schema::create('attendances', function (Blueprint $table) {

            $table->id();

            $table->string('student_name');

            $table->string('student_id');

            $table->string('course');

            $table->string('subject');

            $table->string('teacher');

            $table->date('date');

            $table->time('time_in');

            $table->time('time_out')->nullable();

            $table->enum('status', [
                'Present',
                'Late',
                'Absent',
                'Excused'
            ]);

            $table->text('remarks')->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};