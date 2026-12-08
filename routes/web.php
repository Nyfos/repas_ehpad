<?php

use App\Http\Middleware\CheckPagePermission;
use App\Models\Chambre;
use App\Models\Resident;
use Illuminate\Support\Facades\Route;

// Route::view('/', 'welcome')->name('home');

Route::view('/', 'home')->name('home');

Route::middleware(['auth', 'verified'])->group(function() {
    Route::get('dashboard', function () {
        return view('dashboard', [
            'residentCount' => Resident::query()->count(),
            'availableRoomCount' => Chambre::query()->doesntHave('resident')->count(),
        ]);
    })->name('dashboard');
});

Route::middleware(
    [
        'auth',
        'verified',
        CheckPagePermission::class,
    ]
)->group(function () {
    // Administration
    Route::view('/staff', 'dashboard.staff')->name('staff');
    Route::view('/services', 'dashboard.services')->name('services');
    Route::view('/rooms', 'dashboard.rooms')->name('rooms');
    Route::view('/residents', 'dashboard.residents')->name('residents');

    // Repas
    Route::view('/food', 'dashboard.food')->name('food');
    Route::view('/food-types', 'dashboard.food-types')->name('food-types');
    Route::view('/containers', 'dashboard.containers')->name('containers');
    Route::view('/dietary-constraints', 'dashboard.dietary-constraints')->name('dietary-constraints');
    Route::view('/trays', 'dashboard.trays')->name('trays');

});

require __DIR__.'/settings.php';
