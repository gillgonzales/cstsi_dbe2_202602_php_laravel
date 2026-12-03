<?php

namespace App\Providers;

use App\Http\Controllers\Api\ProdutoController;
use App\Interfaces\RepositoryInterface;
use App\Repositories\ProdutoRepository;
use App\Services\ProdutoService;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
    //    $this->app->bind(RepositoryInterface::class, ProdutoRepository::class);
        $this->app->when(
            [
                ProdutoController::class,
                ProdutoService::class
            ])
            ->needs(RepositoryInterface::class)
            ->give(ProdutoRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
