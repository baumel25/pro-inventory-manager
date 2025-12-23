<?php

namespace Database\Seeders;
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class CreateAdminUserSeeder extends Seeder
{
    public function run()
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Administrator', 
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123')
        ]);
        
        // Create Roles if they don't exist
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $userRole = Role::firstOrCreate(['name' => 'user']);
        
        // Assign Admin Role to User
        $admin->assignRole('admin');
        
        $this->command->info('Admin User Created Successfully:');
        $this->command->info('Email: admin@example.com');
        $this->command->info('Password: admin123');
        $this->command->info('-----------------------------');
    }
}