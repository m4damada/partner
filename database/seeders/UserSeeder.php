<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\ProfileUsers;
use App\Models\Timeline;
use DateTime;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //create admin
        User::create([
            'name' => 'Automotive mania',
            'password' => Hash::make('12345678'),
            'email' => 'auto@gmail.com',
            'email_verified_at' => now(),
            'role' => 'Dealer',
            'created_at' => now()
        ]);
        
    }
}
