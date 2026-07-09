<?php

namespace Database\Seeders;

use App\Models\Users;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class DummySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Users::insert([
            [
            'name'=> 'hamza',
            'email'=> 'student@gmail.com',
            'password'=> bcrypt('123456'),
            'role'=> 'students',
            // 'status'=> 1,
            ],
             [
            'name'=> 'zia',
            'email'=> 'teacher@gmail.com',
            'password'=> bcrypt('123456'),
            'role'=> 'teachers',
            // 'status'=> 1,
            ],
            [
            'name'=> 'baber',
            'email'=> 'admin@gmail.com',
            'password'=> bcrypt('123456'),
            'role'=> 'admin',
            // 'status'=> 1,
            ]
        
        ]);
    }
}
