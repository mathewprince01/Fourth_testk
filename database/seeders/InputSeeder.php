<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InputSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('clients')->insert(['name'=>'Wilson','email'=>'wilson@gmail.com','user_id'=>2]);
        DB::table('clients')->insert(['name'=>'John','email'=>'john@gmail.com','user_id'=>3]);
        DB::table('freelancers')->insert(['name'=>'Albert','email'=>'albert@gmail.com','user_id'=>4]);
        DB::table('freelancers')->insert(['name'=>'Regan','email'=>'regan@gmail.com','user_id'=>5]);

        DB::table('countries')->insert(['name'=>'India']);
        DB::table('countries')->insert(['name'=>'USA']);
        DB::table('countries')->insert(['name'=>'UK']);
        DB::table('countries')->insert(['name'=>'Australia']);

        DB::table('locations')->insert(['name'=>'Chennai', 'country_id'=>1]);
        DB::table('locations')->insert(['name'=>'Bengaluru', 'country_id'=>1]);
        DB::table('locations')->insert(['name'=>'New York', 'country_id'=>2]);
        DB::table('locations')->insert(['name'=>'California', 'country_id'=>2]);
        DB::table('locations')->insert(['name'=>'London', 'country_id'=>3]);
        DB::table('locations')->insert(['name'=>'St.Thomas', 'country_id'=>3]);
        DB::table('locations')->insert(['name'=>'Melbourn', 'country_id'=>4]);
        DB::table('locations')->insert(['name'=>'Adelite', 'country_id'=>4]);

        DB::table('skills')->insert(['skills'=>'PHP']);
        DB::table('skills')->insert(['skills'=>'Laravel']);
        DB::table('skills')->insert(['skills'=>'Java']);
        DB::table('skills')->insert(['skills'=>'Python']);
        DB::table('skills')->insert(['skills'=>'C++']);



    }
}
