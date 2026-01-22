<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Filvents',
            'email' => 'filvents@gmail.com',
            'password' => bcrypt('@Filvents'),
        ]);
    }
}
