<?php

namespace App\Providers;

use App\Models\Producto;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Productos por reponer, para el menú lateral
        View::composer('layouts.app', function ($vista) {
            if (! Auth::check()) {
                return;
            }

            $vista->with('porReponer', Producto::where('stock', '<=', 5)->orderBy('stock')->take(3)->get());
            $vista->with('totalPorReponer', Producto::where('stock', '<=', 5)->count());
        });
    }
}