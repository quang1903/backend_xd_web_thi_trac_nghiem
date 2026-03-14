<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            ['name' => 'Nguyễn Văn A', 'email' => 'a@gmail.com', 'password' => bcrypt('123456')],
            ['name' => 'Trần Thị B', 'email' => 'b@gmail.com', 'password' => bcrypt('123456')],
            ['name' => 'Lê Văn C', 'email' => 'c@gmail.com', 'password' => bcrypt('123456')],
            ['name' => 'Phạm Thị D', 'email' => 'd@gmail.com', 'password' => bcrypt('123456')],
            ['name' => 'Hoàng Văn E', 'email' => 'e@gmail.com', 'password' => bcrypt('123456')],
        ]);
    }
}