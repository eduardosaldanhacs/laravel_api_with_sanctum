<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    //add user
    $user = new User();
    $user->name = 'AppConsumer001';
    $user->email = 'app_consumer_001@api.com';
    $user->password = bcrypt('Aa123456'); // Hash the password
    $user->save();
    }
}
