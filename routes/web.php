<?php

use App\Http\Controllers\RecipeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('recipes.index');
});

Route::get('/login-demo', function (Request $request) {
    $request->session()->put('logged_in', true);

    return redirect()->route('recipes.index')
        ->with('success', 'Demo login successful. You can now manage recipes.');
})->name('demo.login');

Route::get('/logout-demo', function (Request $request) {
    $request->session()->forget('logged_in');

    return redirect()->route('recipes.index')
        ->with('success', 'Demo logout successful.');
})->name('demo.logout');

Route::controller(RecipeController::class)->group(function () {
    Route::get('/recipes', 'index')->name('recipes.index');
    Route::get('/recipes/{recipe}', 'show')->whereNumber('recipe')->name('recipes.show');
});

Route::middleware('demo.auth')->controller(RecipeController::class)->group(function () {
    Route::get('/recipes/create', 'create')->name('recipes.create');
    Route::post('/recipes', 'store')->name('recipes.store');
    Route::get('/recipes/{recipe}/edit', 'edit')->whereNumber('recipe')->name('recipes.edit');
    Route::put('/recipes/{recipe}', 'update')->whereNumber('recipe')->name('recipes.update');
    Route::delete('/recipes/{recipe}', 'destroy')->whereNumber('recipe')->name('recipes.destroy');
});