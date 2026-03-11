<?php

namespace Aranus\MinaraChatbot;

use Aranus\MinaraChatbot\Console\InstallMinaraChatbot;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class MinaraChatbotServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Blade::directive('minaraChatbot', function () {
            return "<?php echo view('minara-chatbot::widget')->render(); ?>";
        });

        $this->publishes([
            __DIR__ . '/../resources/views' => resource_path('views/vendor/minara-chatbot'),
        ], 'minara-chatbot-views');

        $this->publishes([
            __DIR__ . '/../config/minara-chatbot.php' => config_path('minara-chatbot.php'),
        ], 'minara-chatbot-config');

        $this->publishes([
            __DIR__ . '/../assets' => public_path('vendor/minara-chatbot'),
        ], 'minara-chatbot-assets');

        if (config('minara-chatbot.routes.enabled', true)) {
            $this->loadRoutesFrom(__DIR__ . '/routes/web.php');
        }
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'minara-chatbot');
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
    }

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/minara-chatbot.php', 'minara-chatbot');

        if ($this->app->runningInConsole()) {
            $this->commands([InstallMinaraChatbot::class]);
        }
    }
}
