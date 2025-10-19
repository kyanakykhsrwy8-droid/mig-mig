<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // جلوگیری از خطای "Specified key was too long"
        Schema::defaultStringLength(191);
    }
    protected $policies = [
        \App\Models\Note::class => \App\Policies\NotePolicy::class,
    ];
}
