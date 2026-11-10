<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
            'name' => 'FDako',
            'email' => 'fdako@technodatasolutions.bj',
            'role' => 'administrateur',
            'password' => Hash::make('fdako@2024@'),
        ]);
    }
}
