<?php

namespace App\Filament\Pages;

use Filament\Pages\Auth\Login as BaseLogin;
use Illuminate\Contracts\Support\Htmlable;

class Login extends BaseLogin
{
    public function getHeading(): string|Htmlable
    {
        return 'Welcome back';
    }

    public function getSubHeading(): string|Htmlable|null
    {
        return 'Sign in to manage orders, products and your storefront.';
    }
}
