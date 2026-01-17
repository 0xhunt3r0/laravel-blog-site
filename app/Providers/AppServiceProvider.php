<?php

namespace App\Providers;
use App\Models\Article;
use App\Policies\ArticlePolicy;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    protected $policies = [
    Article::class => ArticlePolicy::class,
    ];

    public function register(): void
    {
        //
    }
    public const HOME = '/home'; // Modifiez cette valeur

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
