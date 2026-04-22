<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Pemrograman', 'Desain Grafis', 'Fiksi', 'Sains', 'Sejarah', 
            'Teknologi', 'Bisnis', 'Kesehatan', 'Psikologi', 'Komik'
        ];

        foreach($categories as $category){
            DB::table('categories')->insert([
                'category'=>$category
            ]);
        }
            

    }
}
