<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Sleep;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        DB::listen(function (QueryExecuted $query) {
            $dumpQuery = [
                'SQL'   =>  $query->sql,
                'BINDINGS'  =>  $query->bindings,
                'TIME(ms)'  =>  $query->time,
            ];
            Log::channel('query')->info(print_r($dumpQuery, true));
            // Log::debug(print_r($dumpQuery,true));
        });
        // Sleep::sleep(2);
        // new Sleep(1)->seconds();

        //Configura limite de requisições para a API
        $this->configureRateLimiting();

        //Força o uso de HTTPs
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }

    //Para limitar requisições na API por usuário ou IP
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        //Para evitar brutal force nas rotas de login
        RateLimiter::for('login', function (Request $request) {
            return [
                Limit::perMinute(5)->by($request->ip()),
                Limit::perMinute(10)->by($request->input('email')),
            ];
        });
    }
}
