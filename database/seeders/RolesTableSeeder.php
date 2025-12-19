<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('roles')->insert([
            [
                'name'=>'ADMIN',
                'display_name'=>'System Administrator',
                'description'=>'System Administrator Role has all rights to the system'
            ],
            [
                'name'=>'MANAGER',
                'display_name'=>'Manager',
                'description'=>'Reporting'
            ],
            [
                'name'=>'USER',
                'display_name'=>'Sytem User',
                'description'=>'Sytem User Role has certain rights to the system as specified by the permissions'
            ]
        ]);
    }
}
