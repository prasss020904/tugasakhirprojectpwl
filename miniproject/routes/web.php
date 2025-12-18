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



use Illuminate\Support\Facades\Route;


// Route::get('/menu', 'PageController@index');
// Route::get('/create', 'PageController@create');
// Route::post('/store', 'PageController@store');
// Route::get('/edit/{id}', 'PageController@edit');
// Route::put('/update/{id}', 'PageController@update');
// Route::get('/delete/{id}', 'PageController@delete');
// Route::get('/users', 'PageController@users');
// Route::get('/users/addform','PageController@useraddform');
// Route::post('/users/save','PageController@usersave'); 
// Route::get("/users/delete/{id}","PageController@userdelete");
// Route::get('/',"AuthController@login");


// Route::post('/ceklogin', "AuthController@ceklogin"); 
// Route::get('/logout',"AuthController@logout");

Route::group(['middleware' => ['auth']], function () {  

    //admin
    Route::get('/menu', 'PageController@index');
    Route::get('/create', 'PageController@create');
    Route::post('/store', 'PageController@store');
    Route::get('/edit/{id}', 'PageController@edit');
    Route::put('/update/{id}', 'PageController@update');
    Route::get('/delete/{id}', 'PageController@delete');

    Route::get('/users', 'PageController@users');
    Route::get('/users/addform','PageController@useraddform');
    Route::post('/users/save','PageController@usersave'); 
    Route::get('/users/delete/{id}','PageController@userdelete');

    Route::get('/logout','AuthController@logout');
    Route::get('/changepass', 'PageController@changepass');
    Route::put('/updatepass',"PageController@updatepass");



});


Route::group(['middleware' => ['guest']], function () {
    //pengunjung
    Route::get('/login',"AuthController@login")->name('login');  
    Route::post('/ceklogin', "AuthController@ceklogin");
    Route::get('/',"VisitorController@searchmenu");
    Route::get('/actsearchmenu',"VisitorController@actsearchmenu");
});