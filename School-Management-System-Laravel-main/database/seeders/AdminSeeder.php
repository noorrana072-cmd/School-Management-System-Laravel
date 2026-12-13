<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Default admin user create karo
     */
    public function run(): void
    {
        // Admin user banao agar exist nahi karta
        User::firstOrCreate(
            ['email' => 'admin@school.com'],
            [
                'name'     => 'School Admin',
                'email'    => 'admin@school.com',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
                'status'   => 'active',
            ]
        );

        // Test Teacher banao
        User::firstOrCreate(
            ['email' => 'teacher@school.com'],
            [
                'name'     => 'Demo Teacher',
                'email'    => 'teacher@school.com',
                'password' => Hash::make('teacher123'),
                'role'     => 'teacher',
                'status'   => 'active',
            ]
        );

        $this->command->info('Admin & Teacher accounts created!');
        $this->command->info('Admin: admin@school.com / admin123');
        $this->command->info('Teacher: teacher@school.com / teacher123');
    }
}
