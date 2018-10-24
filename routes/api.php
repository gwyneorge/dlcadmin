<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/lift-status', function () {
    $status = DB::table('lift_status')->first();
    return json_encode($status);
});

Route::post('/lift-action', function (Request $request) {
	$actionName = $request->input('action');

	DB::table('lift_actions')->insert([
		'name' => $actionName, 
		'from_ip' => $request->ip(),
		'executed' => false
	]);

    return response('ok', 200);
});
