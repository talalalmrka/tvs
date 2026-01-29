<?php

use Illuminate\Support\Facades\Route;
Route::get('/', function () {
    return view('welcome');
})->name('home');
Route::group(['prefix' => 'dashboard', 'middleware' => ['auth', 'verified']], function(){
	Route::view('/', 'dashboard')->name('dashboard');
	Route::livewire('test', 'dashboard::test.index')->name('dashboard.test');
});
/*Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
    */

require __DIR__.'/settings.php';
