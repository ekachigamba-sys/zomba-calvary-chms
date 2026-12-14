<?php

namespace App\Providers;

use App\Models\Member;
use App\Observers\MemberObserver;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Member::observe(MemberObserver::class);

        // Livewire generates root-relative update/asset URLs, which break when
        // the app is served from a subdirectory (e.g. XAMPP's htdocs).
        $basePath = trim(request()->getBasePath(), '/');

        if ($basePath !== '') {
            Livewire::setUpdateRoute(function ($handle) use ($basePath) {
                return Route::post('/'.$basePath.'/livewire/update', $handle)
                    ->middleware('web')
                    ->name('livewire.update');
            });
        }
    }
}
