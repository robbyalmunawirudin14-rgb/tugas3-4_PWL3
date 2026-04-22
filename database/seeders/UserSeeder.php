<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $user =['npm'=>$faker->numberBetween(5520120000,5520130000)	,
                'username'=>'AdminGanteng',
                'first_name'=>$faker->name('male'),
                'last_name'=>$faker->name('male'),
                'email'=>$faker->unique()->safeEmail,
                'email_verified_at'=>now(),
                'password'=>Hash::make('adminganteng'),
                'remember_token'=>\Illuminate\Support\Str::random(10),
                'created_at'=>now(),
                'updated_at'=>now()];

        DB::table('users')->insert($user);
    }
}
