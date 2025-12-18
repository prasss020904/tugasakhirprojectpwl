<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        DB::table('menu')->insert([
            'name' => 'Kopi Hitam',
            'description' => 'Kopi HITAMMMMM',
            'price' => 25000,
            'stock' => 60,
        ]);

        $faker = Faker::create();
        for ($i = 0; $i < 50; $i++) {
            DB::table('menu')->insert([
                'name' => $faker->word(),
                'description' => $faker->sentence(),
                'price' => $faker->randomFloat(2, 10000, 50000),
                'stock' => $faker->numberBetween(1, 200),
                'poster' => null, 
            ]);
        }
    }
}
