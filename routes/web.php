<?php

use Illuminate\Support\Facades\Route;
use MrBohem\Larasync\Http\Livewire\SyncDashboard;


Route::get('/', SyncDashboard::class)
    ->name('larasync.dashboard');