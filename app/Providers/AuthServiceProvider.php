<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Comment;
use App\Policies\CommentPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /** The model-to-policy mappings for the application. */
    protected $policies = [
        Comment::class => CommentPolicy::class,
    ];

    /** Register any application authorization policies. */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
