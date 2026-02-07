<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use function Symfony\Component\Clock\now;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert(
            [
                'fullname' => 'test 1',
                'email' => 'test1@gmail.com',
                'created_at' => now()
            ],
            [
                'fullname' => 'test 2',
                'email' => 'test2@gmail.com',
                'created_at' => now()
            ]
        );
    }
}