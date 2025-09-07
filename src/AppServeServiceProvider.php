<?php
/**
 * File: AppServeServiceProvider.php
 * 
 * Purpose: Service provider for the AppServe package.
 * Registers the app:serve command with Laravel.
 * 
 * @package     Ez_IT_Solutions\AppServe
 * @author      Ez IT Solutions Development Team
 * @version     1.0.0
 * @since       2025-09-07
 */

namespace Ez_IT_Solutions\AppServe;

use Illuminate\Support\ServiceProvider;
use Ez_IT_Solutions\AppServe\Commands\AppServeCommand;

class AppServeServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                AppServeCommand::class,
            ]);
        }
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // No additional services to register
    }
}
