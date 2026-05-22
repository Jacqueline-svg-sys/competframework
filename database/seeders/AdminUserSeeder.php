<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or update the default admin user
        User::updateOrCreate(
            ['email' => 'admin@company.com'], // Change this email if you prefer something else
            [
                'name' => 'System Administrator',
                'email' => 'admin@company.com',
                'password' => Hash::make('admin123'), // Temporary password - CHANGE THIS AFTER FIRST LOGIN!
                'role' => 'admin',
                'email_verified_at' => now(), // Optional: mark as verified so no verification email needed
            ]
        );

        // Optional: Output a message in the console when seeding
        $this->command->info('Admin user created/updated successfully!');
        $this->command->warn('Email: admin@company.com');
        $this->command->warn('Password: admin123');
        $this->command->alert('⚠️  CHANGE THE PASSWORD IMMEDIATELY AFTER FIRST LOGIN!');
    }
}
