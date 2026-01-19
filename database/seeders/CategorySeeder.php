<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('category')->insert([
            [
                'id' => 1,
                'category_name' => 'Elektronik'
            ],
            [
                'id' => 2,
                'category_name' => 'Pakaian'
            ],
            [
                'id' => 3,
                'category_name' => 'Makanan'
            ],
            [
                'id' => 4,
                'category_name' => 'Alat Tulis'
            ],
        ]);
    }
}
