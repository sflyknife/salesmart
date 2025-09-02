<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Services\IAIServiceProvider::class,
            \App\Services\AnthropicAIService::class,
        );
        $this->app->bind(
            \App\Services\IPaymentService::class,
            \App\Services\StripeService::class,
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Blade::directive('money', function ($amount) {
            return "<?php echo '\$', number_format($amount / 100, 2); ?>";
        });

        if (env('SQL_DEBUG') && env('LOG_LEVEL') === 'debug') {
            DB::listen(function ($query) {
                Log::debug(
                    $query->sql,
                    [ 'bindings' => $query->bindings, 'time' => $query->time, ],
                );
            });
        }
    }
}
