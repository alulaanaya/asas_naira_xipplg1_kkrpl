<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
   public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@pplg.test'], [
            'name'     => 'Admin PPLG',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);
    }
}