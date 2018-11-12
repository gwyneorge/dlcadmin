<?php

use App\User;
use Illuminate\Database\Seeder;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
		User::create([
            'name' => 'Doppler User',
            'email' => 'info@doppler.gr',
            'password' => bcrypt('12345'),
        ]);    
	}
}
