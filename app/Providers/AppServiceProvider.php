<?php

namespace App\Providers;

use App\Models\Admin\Contact;
use App\Models\Admin\MetaData;
use App\Models\Admin\Service;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('components.userlayout', function ($view): void {
            $view->with('navigationServices', Schema::hasTable('services')
                ? Service::oldest('created_at')->get()
                : collect());
            $view->with('sharedContact', Schema::hasTable('contacts')
                ? Contact::oldest('created_at')->first()
                : null);
            $view->with('siteMeta', Schema::hasTable('meta_datas')
                ? MetaData::oldest('created_at')->first()
                : null);
        });
    }
}
