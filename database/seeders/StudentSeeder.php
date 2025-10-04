<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // Penting!
use App\Models\Student; // Penting!

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        Student::create([
            'nama' => 'Feryl',
            'nis' => '039', // NIS untuk login
            'password' => Hash::make('password'), // Passwordnya 'password'
        ]);

        Student::create([
            'nama' => 'Ainun',
            'nis' => '037', // NIS untuk login
            'password' => Hash::make('password'), // Passwordnya 'password'
        ]);
    }
}