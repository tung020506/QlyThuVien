<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate([
            'email' => 'test@example.com',
        ], [
            'name' => 'Test User',
        ]);
        // Tạo / cập nhật tài khoản admin và sau đó seed sách
        $this->call(\Database\Seeders\AdminUserSeeder::class);
        $this->call(\Database\Seeders\CategorySeeder::class);
        $this->call(BookSeeder::class);
    }
}
