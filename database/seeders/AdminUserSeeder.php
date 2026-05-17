<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Tạo hoặc cập nhật tài khoản admin theo yêu cầu người dùng
        User::updateOrCreate([
            'email' => 'nguao0123@gmail.com',
        ], [
            'name' => 'admin',
            'password' => Hash::make('admin123'),
            'is_admin' => true,
            'is_employee' => false,
        ]);

        // Tạo tài khoản nhân viên mẫu
        User::updateOrCreate([
            'email' => 'employee@library.com',
        ], [
            'name' => 'Nhân viên',
            'password' => Hash::make('employee123'),
            'is_admin' => false,
            'is_employee' => true,
        ]);
    }
}
