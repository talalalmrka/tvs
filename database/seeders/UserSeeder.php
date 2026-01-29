<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Talal Almrka',
            'email' => 'talalminfo@gmail.com',
            'password' => Hash::make('raysh77@@'),
        ]);
        User::factory(29)->create();
        
    }
}
