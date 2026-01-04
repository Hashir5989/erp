<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Employee;

class EnsureEmployeeRecordsSeeder extends Seeder
{
    public function run()
    {
        $users = User::role('employee')->get();

        foreach ($users as $user) {
            if (!Employee::where('user_id', $user->id)->exists()) {
                // Split name
                $parts = explode(' ', $user->name, 2);
                $firstName = $parts[0];
                $lastName = $parts[1] ?? 'User';

                Employee::create([
                    'user_id' => $user->id,
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'company_email' => $user->email,
                    'personal_email' => $user->email, // fallback
                    'designation' => 'Software Engineer', // Default
                    'department' => 'IT', // Default
                    'joining_date' => now(),
                    'basic_salary' => 50000,
                ]);
            }
        }
    }
}
