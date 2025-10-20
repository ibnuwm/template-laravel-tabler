<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        User::create([
            'id_account'  => '100001',
            'name'        => 'Super Admin',
            'role'        => 'superadmin',
            'email'       => 'admin@admin.com',
            'password'    => bcrypt('superadmin123'),
        ]);
    }
}
