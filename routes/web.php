<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/lift-status', function () {
    $status = DB::table('lift_status')->first();
    return json_encode($status);
})->middleware('auth');

Route::post('/lift-action', function (Illuminate\Http\Request $request) {
	$actionName = $request->input('action');

	DB::table('lift_actions')->insert([
		'name' => $actionName, 
		'from_ip' => $request->ip(),
		'executed' => false
	]);

    return response('ok', 200);
})->middleware('auth');

Route::post('/lift-param-change', function (Illuminate\Http\Request $request) {
	$parameterType = $request->input('parameterType');
	$value = $request->input('value');

	DB::table('lift_param_changes')->insert([
		'parameter_type' => $parameterType,
		'value' => $value, 
		'from_ip' => $request->ip(),
		'executed' => false
	]);

    return response('ok', 200);
})->middleware('auth');

// Authentication Routes...
Route::get('login', 'Auth\LoginController@showLoginForm')->name('login');
Route::post('login', 'Auth\LoginController@login');
Route::get('logout', 'Auth\LoginController@logout')->name('logout');

Route::get('/{any}', 'SpaController@index')->where('any', '.*')->middleware('auth');
