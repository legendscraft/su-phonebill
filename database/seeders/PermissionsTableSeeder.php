<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('permissions')->insert([
            [
                'name'=>'add-user',
                'display_name'=>'Add User'
            ],

            [
                'name'=>'edit-user',
                'display_name'=>'Edit User'
            ],
            [
                'name'=>'disable-user',
                'display_name'=>'Disable User'
            ],
            [
                'name'=>'enable-user',
                'display_name'=>'Enable User'
            ],
            [
                'name'=>'reset-pin',
                'display_name'=>'Reset User PIN'
            ],
        ]);

        DB::table('permission_role')->insert([
            //Set Admin Role Permissions
            ['permission_id'=>1,'role_id'=>1],
            ['permission_id'=>2,'role_id'=>1],
            ['permission_id'=>3,'role_id'=>1],
            ['permission_id'=>4,'role_id'=>1],
            ['permission_id'=>5,'role_id'=>1]
        ]);
    }
}

