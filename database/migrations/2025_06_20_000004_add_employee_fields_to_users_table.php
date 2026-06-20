<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('employee_id', 20)->unique()->nullable()->after('id');
            $table->foreignId('department_id')->nullable()->after('name')->constrained()->nullOnDelete();
            $table->foreignId('position_id')->nullable()->after('department_id')->constrained()->nullOnDelete();
            $table->enum('role', ['admin', 'manager', 'employee'])->default('employee')->after('password');
            $table->string('phone', 20)->nullable()->after('role');
            $table->string('avatar')->nullable()->after('phone');
            $table->date('join_date')->nullable()->after('avatar');
            $table->enum('status', ['active', 'inactive'])->default('active')->after('join_date');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropForeign(['position_id']);
            $table->dropColumn([
                'employee_id', 'department_id', 'position_id',
                'role', 'phone', 'avatar', 'join_date', 'status'
            ]);
        });
    }
};
