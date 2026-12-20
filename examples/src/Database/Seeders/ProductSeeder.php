<?php

namespace Kasparsb\Ui\Examples\Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 0; $i < 434; $i++) {
            DB::table('products')->insert([
                'title' => Str::random(40),
            ]);
        }
    }
}
