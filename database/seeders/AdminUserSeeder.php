<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // First, ensure admin role exists
        $this->ensureAdminRoleExists();
        
        // Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@vehi.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('Admin@123'),
                'role' => 'admin',
                'contact_number' => '+94 77 123 4567',
                'location' => 'Colombo, Sri Lanka',
                'status' => 'approved',
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Admin user created successfully!');
        $this->command->info('Default admin credentials:');
        $this->command->info('Email: admin@vehiclesell.com');
        $this->command->info('Password: Admin@123');
        $this->command->warn('Please change the password after first login!');
    }

    /**
     * Ensure 'admin' role exists in users table
     */
    private function ensureAdminRoleExists()
    {
        try {
            // First, let's check if we can alter the table directly
            // This is a safer approach
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('seller','buyer','broker','admin') DEFAULT 'buyer'");
            
            $this->command->info("Admin role added to users table.");
        } catch (\Exception $e) {
            // If the enum already has 'admin', just continue
            $this->command->warn("Admin role may already exist: " . $e->getMessage());
        }
    }
}