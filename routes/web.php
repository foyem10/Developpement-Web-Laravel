<?php

use App\Http\Controllers\EtudiantController;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});


require __DIR__.'/auth.php';
Route::get('/blog1', function (){
    return "bonjour je suis un informaticien";
});
Route::get('/create2', [EtudiantController::class,'create']);
Route::get('/affiche2', [EtudiantController::class,'affiche']);
Route::get('/search2-{id}', [EtudiantController::class,'search']);
Route::get('/update2-{id}', [EtudiantController::class,'update']);
Route::get('/destroy2-{id}', [EtudiantController::class,'destroy']);
