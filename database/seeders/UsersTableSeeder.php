<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create User
        $user = User::create([
            'staff_number' => '4014',
            'fname' => 'Josephine',
            'other_names' => '',
            'surname' => 'Achieng',
            'name' => 'Josephine Achieng',
            'email' => 'joachieng@strathmore.edu',
            'username' => 'joachieng',
            'password' => Hash::make(1),
            'department_key' => 1,
        ]);

        //Assign default Role: 3=User
        DB::table('role_user')->insert(['user_id'=>1,'role_id'=>1]);

        // Assign Default PIN
        DB::table('staff_pins')->insert([
            'staff_key' => $user->id,
            'staff_pin' => '25858',
            'staff_pin_last_update' => Carbon::now(),
        ]);
    }
}
