<?php

namespace App\Providers;

use App\Services\AnthropicAIService;
use App\Services\IAIServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            IAIServiceProvider::class,
            AnthropicAIService::class,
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
    }
}
