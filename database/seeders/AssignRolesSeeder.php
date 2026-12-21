<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\RoleUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AssignRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function () {

            // Create the user if it does not exist.
            $user = User::firstOrCreate(
                [
                    'email' => 'lyubomir_stoyanov33@abv.bg',
                ],
                [
                    'name' => 'Lyubomir Stoyanov',
                    'password' => Hash::make('Slyubomir12!'),
                    'email_verified_at' => now(),
                ]
            );

            // Retrieve the administrator role.
            $adminRole = Role::where('role_name',Role::SUPER_ADMIN)->firstOrFail();
            // Retrieve the regular customer role.
            $clientRole = Role::where('role_name', Role::CLIENT_TYPE_B2B)->firstOrFail();

            // Assign the administrator role.
            RoleUser::firstOrCreate([
                'user_id' => $user->id,
                'role_id' => $adminRole->id,
            ]);

            // Assign the regular customer role.
            RoleUser::firstOrCreate([
                'user_id' => $user->id,
                'role_id' => $clientRole->id,
            ]);
        });
    }
}
