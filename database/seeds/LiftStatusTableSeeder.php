<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LiftStatusTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
		DB::table('lift_status')->insert([
            'main_params' => 'feff8b15050203020000010102010000000000010113610500000302ec',
            'auxilary_params' => 'feff8b1601010000010300000000010f0100000000000101010101010000000005080000000000000d02020100052d00000000000000010000000000000102000001000000209b',
            'time_params' => 'feff8b1700c81770005001900064001e0007006400960000012c000100040014000a0258000000000000000a00000007006400080bb80000000001c200c8003200320258001e0002032000000050006400000096000a0023000000340000000000000013',
            'last_updated_at' => DB::raw('now()')
        ]);    
	}
}
