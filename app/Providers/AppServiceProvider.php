<?php

namespace App\Providers;

use App\Models\OrderItem;
use App\Traits\Constants;
use App\Transformers\OrderItemTransformer;
use Illuminate\Foundation\Console\ModelMakeCommand;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    use Constants;
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);

        $this->app->extend('command.model.make', function ($command, $app) {
            return new ModelMakeCommand($app['files']);
        });

        view()->composer('*',function($view){

            $view->with([
                'logo_img' => route('homepage').env('RESOURCE_PATH').'/logo.png',
                'favicon_img' => route('homepage').env('RESOURCE_PATH').'/logo.png',
                'web_source' => route('homepage').env('RESOURCE_PATH').'/web',
                'dashboard_source' => route('homepage').env('RESOURCE_PATH').'/dashboard',
                'admin_source' => route('homepage').env('RESOURCE_PATH').'/admin',
                'agent_source' => route('homepage').env('RESOURCE_PATH').'/agent',
                'chef_source' => route('homepage').env('RESOURCE_PATH').'/chef',
                // 'userRole' => $this->bloggerRole,
                // 'bloggerRole' => $this->bloggerRole,
                // 'instructorRole' => $this->instructorRole,
                // 'subAdminRole' => $this->subAdminRole,
                // 'adminRole' => $this->adminRole,
                'activeStatus' => $this->activeStatus,
                'pendingStatus' => $this->pendingStatus,
                'inactiveStatus' => $this->inactiveStatus,
                'declinedStatus' => $this->declinedStatus,
                'completedStatus' => $this->completedStatus,
            ]);
        });

    }
}
