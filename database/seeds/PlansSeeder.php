<?php

use Illuminate\Database\Seeder;

class PlansSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('plans')->insert([
            [
                'expiration' => '7',
                'name' => '7',
                'slug' => '7',
                'price' => '100',
                'description' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nesciunt, deserunt.'
            ],
            [
	            'expiration' => '30',
                'name' => '30',
	            'slug' => '30',
                'price' => '200',
                'description' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nesciunt, deserunt.'
	        ],
            [
                'expiration' => '60',
                'name' => '60',
                'slug' => '60',
                'price' => '300',
                'description' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nesciunt, deserunt.'
            ],
            [
                'expiration' => '90',
                'name' => '90',
                'slug' => '90',
                'price' => '400',
                'description' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nesciunt, deserunt.'
            ]
        ]);
    }
}
