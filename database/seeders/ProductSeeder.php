<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products=[];

        for($i=0;$i<5;$i++){
            $products[]=[
                'product_name'=>Str::random(10),
                'product_description'=>Str::random(5),
                'category_id'=>1,
                'brand_id'=>rand(1,5),
                'price'=>rand(0,30000000)/100,
                'stock'=>rand(0,100),
            ];
        }

        DB::table('products')->insert($products);
    }
}
