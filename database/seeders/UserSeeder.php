<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['Super Admin', 'admin@example.com', 'Super Admin', 'Chief Administrator'],
            ['Aarav Mehta', 'manager@example.com', 'Manager', 'Operations Manager'],
            ['Diya Sharma', 'staff@example.com', 'Staff', 'Support Executive'],
            ['Rohan Kapoor', 'administrator@example.com', 'Admin', 'Administrator'],
        ];

        foreach ($users as [$name, $email, $role, $designation]) {
            $user = User::updateOrCreate(['email' => $email], [
                'name' => $name,
                'password' => 'password', // hashed by the model cast
                'designation' => $designation,
                'company_name' => 'Crimson Corporation',
                'phone' => '+91 98765 43210',
                'address' => 'Corporate Tower, Business District, Mumbai, India',
                'bio' => 'Part of the administration team responsible for customer enquiries and operations.',
                'is_active' => true,
                'email_verified_at' => now(),
            ]);
            $user->syncRoles([$role]);
        }
    }
}
