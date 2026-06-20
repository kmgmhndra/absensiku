<?php

namespace Database\Seeders;

use App\Models\CompanySetting;
use App\Models\Department;
use App\Models\Position;
use App\Models\Shift;
use App\Models\ShiftAssignment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ========================
        // Company Settings
        // ========================
        $settings = [
            ['key' => 'company_name', 'value' => 'RS Sehat Sejahtera', 'type' => 'string', 'group' => 'general', 'description' => 'Nama perusahaan'],
            ['key' => 'office_latitude', 'value' => '-8.28646787797892', 'type' => 'float', 'group' => 'location', 'description' => 'Latitude kantor'],
            ['key' => 'office_longitude', 'value' => '114.97641831746809', 'type' => 'float', 'group' => 'location', 'description' => 'Longitude kantor'],
            ['key' => 'allowed_radius', 'value' => '100', 'type' => 'integer', 'group' => 'location', 'description' => 'Radius absensi yang diperbolehkan (meter)'],
            ['key' => 'office_address', 'value' => 'Jl. Raya Kuta No. 123, Badung, Bali', 'type' => 'string', 'group' => 'location', 'description' => 'Alamat kantor'],
        ];

        foreach ($settings as $setting) {
            CompanySetting::create($setting);
        }

        // ========================
        // Departments
        // ========================
        $departments = [
            ['name' => 'Instalasi Gawat Darurat', 'code' => 'IGD', 'description' => 'Unit Gawat Darurat 24 Jam'],
            ['name' => 'Rawat Inap', 'code' => 'RI', 'description' => 'Unit Perawatan Pasien Rawat Inap'],
            ['name' => 'Rawat Jalan', 'code' => 'RJ', 'description' => 'Unit Pelayanan Pasien Rawat Jalan'],
            ['name' => 'Farmasi', 'code' => 'FAR', 'description' => 'Unit Farmasi dan Apotek'],
            ['name' => 'Laboratorium', 'code' => 'LAB', 'description' => 'Unit Laboratorium Klinik'],
            ['name' => 'Radiologi', 'code' => 'RAD', 'description' => 'Unit Radiologi dan Pencitraan'],
            ['name' => 'Administrasi', 'code' => 'ADM', 'description' => 'Unit Administrasi dan Keuangan'],
            ['name' => 'HRD', 'code' => 'HRD', 'description' => 'Human Resource Department'],
        ];

        foreach ($departments as $dept) {
            Department::create($dept);
        }

        // ========================
        // Positions
        // ========================
        $positions = [
            // IGD
            ['name' => 'Dokter Jaga IGD', 'department_id' => 1],
            ['name' => 'Perawat IGD', 'department_id' => 1],
            // Rawat Inap
            ['name' => 'Dokter Spesialis', 'department_id' => 2],
            ['name' => 'Perawat Rawat Inap', 'department_id' => 2],
            ['name' => 'Bidan', 'department_id' => 2],
            // Rawat Jalan
            ['name' => 'Dokter Umum', 'department_id' => 3],
            ['name' => 'Perawat Poliklinik', 'department_id' => 3],
            // Farmasi
            ['name' => 'Apoteker', 'department_id' => 4],
            ['name' => 'Asisten Apoteker', 'department_id' => 4],
            // Laboratorium
            ['name' => 'Analis Kesehatan', 'department_id' => 5],
            // Radiologi
            ['name' => 'Radiografer', 'department_id' => 6],
            // Administrasi
            ['name' => 'Staff Administrasi', 'department_id' => 7],
            ['name' => 'Kasir', 'department_id' => 7],
            // HRD
            ['name' => 'Manager HRD', 'department_id' => 8],
            ['name' => 'Staff HRD', 'department_id' => 8],
        ];

        foreach ($positions as $pos) {
            Position::create($pos);
        }

        // ========================
        // Shifts
        // ========================
        Shift::create([
            'name' => 'Shift Pagi',
            'code' => 'PAGI',
            'start_time' => '07:00',
            'end_time' => '14:00',
            'is_overnight' => false,
            'break_duration_minutes' => 60,
            'grace_period_minutes' => 15,
            'color' => '#3B82F6',
        ]);

        Shift::create([
            'name' => 'Shift Siang',
            'code' => 'SIANG',
            'start_time' => '14:00',
            'end_time' => '21:00',
            'is_overnight' => false,
            'break_duration_minutes' => 60,
            'grace_period_minutes' => 15,
            'color' => '#F59E0B',
        ]);

        Shift::create([
            'name' => 'Shift Malam',
            'code' => 'MALAM',
            'start_time' => '21:00',
            'end_time' => '07:00',
            'is_overnight' => true,
            'break_duration_minutes' => 60,
            'grace_period_minutes' => 15,
            'color' => '#8B5CF6',
        ]);

        // ========================
        // Admin User
        // ========================
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@hospital.com',
            'password' => Hash::make('password'),
            'employee_id' => 'ADM-001',
            'department_id' => 8,
            'position_id' => 14,
            'role' => 'admin',
            'phone' => '081234567890',
            'join_date' => '2024-01-01',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        // ========================
        // Manager User
        // ========================
        $manager = User::create([
            'name' => 'Dr. Kadek Suardana',
            'email' => 'manager@hospital.com',
            'password' => Hash::make('password'),
            'employee_id' => 'MGR-001',
            'department_id' => 1,
            'position_id' => 1,
            'role' => 'manager',
            'phone' => '081234567891',
            'join_date' => '2024-01-15',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        // ========================
        // Sample Employees
        // ========================
        $employees = [
            ['name' => 'Ni Luh Putu Sari', 'email' => 'sari@hospital.com', 'employee_id' => 'EMP-001', 'department_id' => 1, 'position_id' => 2, 'phone' => '081234567892'],
            ['name' => 'I Made Wirawan', 'email' => 'wirawan@hospital.com', 'employee_id' => 'EMP-002', 'department_id' => 2, 'position_id' => 4, 'phone' => '081234567893'],
            ['name' => 'Ni Wayan Dewi', 'email' => 'dewi@hospital.com', 'employee_id' => 'EMP-003', 'department_id' => 4, 'position_id' => 8, 'phone' => '081234567894'],
            ['name' => 'I Ketut Adi Pratama', 'email' => 'adi@hospital.com', 'employee_id' => 'EMP-004', 'department_id' => 5, 'position_id' => 10, 'phone' => '081234567895'],
            ['name' => 'Ni Komang Ayu', 'email' => 'ayu@hospital.com', 'employee_id' => 'EMP-005', 'department_id' => 7, 'position_id' => 12, 'phone' => '081234567896'],
        ];

        $createdEmployees = [];
        foreach ($employees as $emp) {
            $createdEmployees[] = User::create(array_merge($emp, [
                'password' => Hash::make('password'),
                'role' => 'employee',
                'join_date' => '2024-03-01',
                'status' => 'active',
                'email_verified_at' => now(),
            ]));
        }

        // ========================
        // Sample Shift Assignments (this month)
        // ========================
        $shifts = Shift::all();
        $today = Carbon::today();
        $startOfMonth = $today->copy()->startOfMonth();
        $daysInMonth = $today->daysInMonth;

        $allStaff = array_merge([$admin, $manager], $createdEmployees);

        for ($i = 0; $i < $daysInMonth; $i++) {
            $date = $startOfMonth->copy()->addDays($i);
            foreach ($allStaff as $index => $staff) {
                $shiftIndex = ($index + $i) % 3;
                ShiftAssignment::create([
                    'user_id' => $staff->id,
                    'shift_id' => $shifts[$shiftIndex]->id,
                    'date' => $date->format('Y-m-d'),
                    'status' => $date->lt($today) ? 'completed' : 'scheduled',
                ]);
            }
        }
    }
}
