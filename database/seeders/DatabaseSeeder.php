<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Notice;
use App\Models\Pdf;
use App\Models\Gallery;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ----- 1. Default Admin User -----
        User::create([
            'name' => 'Admin',
            'email' => 'admin@orchidchitwan.edu.np',
            'password' => Hash::make('IT0fficer'),
        ]);
        
    }
}
