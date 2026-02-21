<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
    Role::create([
        'name'=>'admin',
        'description'=>'this is an administrator'
    ]);

    Role::create([
        'name'=>'trainer',
        'description'=>'this is a trainer'
    ]);

    Role::create([
        'name'=>'user',
        'description'=>'This is a normal user'
    ]);
    
    Role::create([
        'name'=>'staff',
        'description'=>'this is staff'
    ]);
   
    }
}
 