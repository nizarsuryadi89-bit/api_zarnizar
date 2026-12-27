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
        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@kulapos.com'],
            [
                'name' => 'Super Admin KulaPOS',
                'password' => 'admin123',
                'role' => 'super_admin',
            ],
        );

        if ($admin->role !== 'super_admin') {
            $admin->update(['role' => 'super_admin']);
        }
    }
}
