<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Domains\Identity\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@admin.admin'],
            [
                'name' => 'Admin',
                'password' => bcrypt('admin'),
                'email_verified_at' => now(),
            ]);

        $admin->assignRole('admin');
    }
}
