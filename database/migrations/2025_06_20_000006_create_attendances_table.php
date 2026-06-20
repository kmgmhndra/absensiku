<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('shift_assignment_id')->nullable()->constrained()->nullOnDelete();
            $table->dateTime('clock_in')->nullable();
            $table->dateTime('clock_out')->nullable();
            $table->date('date');

            // Status tracking
            $table->enum('clock_in_status', ['on_time', 'late', 'very_late'])->nullable();
            $table->enum('clock_out_status', ['on_time', 'early_leave', 'overtime'])->nullable();

            // Time calculations
            $table->integer('late_minutes')->default(0);
            $table->integer('early_leave_minutes')->default(0);
            $table->integer('overtime_minutes')->default(0);
            $table->decimal('working_hours', 5, 2)->default(0);

            // Notes
            $table->text('clock_in_notes')->nullable();
            $table->text('clock_out_notes')->nullable();

            // Anti-fraud: IP tracking
            $table->string('clock_in_ip', 45)->nullable();
            $table->string('clock_out_ip', 45)->nullable();

            // Anti-fraud: Geolocation
            $table->decimal('clock_in_latitude', 10, 8)->nullable();
            $table->decimal('clock_in_longitude', 11, 8)->nullable();
            $table->decimal('clock_out_latitude', 10, 8)->nullable();
            $table->decimal('clock_out_longitude', 11, 8)->nullable();
            $table->decimal('clock_in_distance', 10, 2)->nullable(); // distance from office in meters
            $table->decimal('clock_out_distance', 10, 2)->nullable();

            // Anti-fraud: Device info
            $table->text('clock_in_device')->nullable();
            $table->text('clock_out_device')->nullable();

            $table->timestamps();

            $table->unique(['user_id', 'date']);
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
