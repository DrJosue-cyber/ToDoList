<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeders extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $pass = Hash::make('1234');
        $users = [
            'name' => 'Moussa diarra',
        'email' => 'moussadiarra@gmail.com',
        'password' => $pass,
        'role' => 'Admin',
        'telephone' => '70705451',
        'code' => '1234',
        ];
        $Verifie = User::where('email', 'LIKE', "%moussadiarra@gmail.com%")->first();
        if(!$Verifie){
            User::create($users);
        }
    }
}
