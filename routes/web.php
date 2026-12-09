<?php

use App\Livewire\Store;
use Illuminate\Support\Facades\Route;

Route::livewire('/', Store::class)->name('home');
