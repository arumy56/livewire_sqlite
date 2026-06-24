<?php

use App\Livewire\Food;
use App\Livewire\Goals;
use App\Livewire\Player;
use App\Livewire\PlayerList;
use App\Livewire\Test;
use App\Livewire\Task;

use Illuminate\Support\Facades\Route;

// Route::view('/', 'welcome')->name('home');
Route::get('/', function (){
    return view ('welcome');
    
    });
    Route::get('/goals', Goals::class);
    Route::get('/food', Food::class);
    Route::get('/task', Task::class );
    Route::get('/player-list', PlayerList::class);

    Route::get('/test', Test::class)->name('home'); // also this works fine

// Route::get('/test', function (){
//     return view ('test');
   
// });
// Route::get('/goals', function (){
//     return view ('goals');
   
// });



Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::get('/dashboard', function () {
//         return view('dashboard');
//     })->name('dashboard');
// });

require __DIR__.'/settings.php';
