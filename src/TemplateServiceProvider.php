<?php

declare(strict_types=1);

namespace MOE\Template;

use Illuminate\Support\ServiceProvider;
use MOE\Template\Contracts\TemplateEngineInterface;
use MOE\Template\Contracts\TemplateRendererInterface;
use MOE\Template\Engines\BladeEngine;
use MOE\Template\Engines\PlaceholderEngine;
use MOE\Template\Services\TemplateCompiler;
use MOE\Template\Services\TemplateService;

class TemplateServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/moe-template.php', 'moe-template');

        $this->app->singleton('template.engine.placeholder', fn ($app) => new PlaceholderEngine);
        $this->app->singleton('template.engine.blade', fn ($app) => new BladeEngine($app['view']));
        $this->app->singleton(TemplateCompiler::class);
        $this->app->singleton(TemplateService::class);
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/moe-template.php' => config_path('moe-template.php'),
            ], 'moe-template-config');

            $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        }
    }
}
