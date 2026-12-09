<?php

use App\Livewire\Admin;
use App\Livewire\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Tienda pública
Route::livewire('/', Store::class)->name('home');

// Panel de administración
Route::livewire('/admin/login', Admin\Login::class)->middleware('guest')->name('login');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::livewire('/', Admin\Dashboard::class)->name('dashboard');
    Route::livewire('/productos', Admin\Products::class)->name('products');
    Route::livewire('/categorias', Admin\Categories::class)->name('categories');
    Route::livewire('/pedidos', Admin\Orders::class)->name('orders');
    Route::livewire('/resenas', Admin\Reviews::class)->name('reviews');
    Route::livewire('/promociones', Admin\Promotions::class)->name('promotions');
    Route::livewire('/ajustes', Admin\Settings::class)->name('settings');

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');
});
