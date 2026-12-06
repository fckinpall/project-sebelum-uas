<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gunungsindur.desa.id'],
            [
                'name' => 'Administrator Desa Gunungsindur',
                'password' => Hash::make('admin12345'),
            ]
        );
    }
}