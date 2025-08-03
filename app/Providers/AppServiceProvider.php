<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Interfaces
use App\Repositories\Interfaces\AuthRepositoryInterface;
use App\Repositories\Interfaces\EspacioRepositoryInterface;
use App\Repositories\Interfaces\ParqueaderoRepositoryInterface;

// Implementaciones
use App\Repositories\AuthRepository;
use App\Repositories\EspacioRepository;
use App\Repositories\ParqueaderoRepository;
use App\Repositories\Interfaces\ReservaRepositoryInterface;
use App\Repositories\ReservaRepository;
use App\Repositories\Interfaces\TarifaRepositoryInterface;
use App\Repositories\TarifaRepository;
use App\Repositories\Interfaces\UsuarioRepositoryInterface;
use App\Repositories\UsuarioRepository;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AuthRepositoryInterface::class, AuthRepository::class);
        $this->app->bind(EspacioRepositoryInterface::class, EspacioRepository::class);
        $this->app->bind(ParqueaderoRepositoryInterface::class, ParqueaderoRepository::class);
        $this->app->bind(ReservaRepositoryInterface::class, ReservaRepository::class);
        $this->app->bind(TarifaRepositoryInterface::class, TarifaRepository::class);
        $this->app->bind(UsuarioRepositoryInterface::class, UsuarioRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
