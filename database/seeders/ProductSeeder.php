<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('product')->insert([
            [
                'name' => 'Laptop Asus',
                'price' => 12000000,
                'qty' => 5,
                'category_id' => 1
            ],
            [
                'name' => 'Headphone Sony',
                'price' => 1500000,
                'qty' => 10,
                'category_id' => 1
            ],
            [
                'name' => 'Kaos Polos',
                'price' => 75000,
                'qty' => 20,
                'category_id' => 2
            ],
            [
                'name' => 'Jaket Hoodie',
                'price' => 250000,
                'qty' => 12,
                'category_id' => 2
            ],
            [
                'name' => 'Roti Coklat',
                'price' => 15000,
                'qty' => 30,
                'category_id' => 3
            ],
            [
                'name' => 'Pulpen Standard',
                'price' => 5000,
                'qty' => 50,
                'category_id' => 4
            ],
        ]);
    }
}
