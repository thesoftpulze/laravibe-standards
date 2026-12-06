<?php

declare(strict_types=1);

namespace TheSoftPulze\LaravibeStandards;

use Illuminate\Support\ServiceProvider;
use TheSoftPulze\LaravibeStandards\Console\Commands\MakeActionCommand;
use TheSoftPulze\LaravibeStandards\Console\Commands\MakeDTOCommand;

class LaravibeStandardsServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            __DIR__.'/../stubs/action.stub' => $this->app->basePath('stubs/action.stub'),
            __DIR__.'/../stubs/dto.stub' => $this->app->basePath('stubs/dto.stub'),
            __DIR__.'/../stubs/enum.stub' => $this->app->basePath('stubs/enum.stub'),
            __DIR__.'/../stubs/enum.backed.stub' => $this->app->basePath('stubs/enum.backed.stub'),
            __DIR__.'/../stubs/resource.stub' => $this->app->basePath('stubs/resource.stub'),
            __DIR__.'/../stubs/resource-collection.stub' => $this->app->basePath('stubs/resource-collection.stub'),
        ], ['laravibe-standards', 'laravibe-standards-stubs']);

        $this->commands([
            MakeActionCommand::class,
            MakeDTOCommand::class,
        ]);
    }
}
