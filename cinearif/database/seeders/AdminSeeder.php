<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create(['name' => 'CineAfri Admin', 'username' => 'cineAfri', 'email' => 'admin@cineafri.com', 'password' => Hash::make('Admin@123'), 'is_company' => 0, 'is_admin' => 1, 'is_staff' => 1]);
    }
}
