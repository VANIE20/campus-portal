<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
use Illuminate\Contracts\Support\Htmlable;

class Login extends BaseLogin
{
    /**
     * @var array<string, mixed>
     */
    protected array $extraBodyAttributes = [
        'class' => 'campus-login-body',
    ];

    public function getHeading(): string|Htmlable|null
    {
        return 'Registrar Sign In';
    }

    public function getSubheading(): string|Htmlable|null
    {
        return 'Sign in with your administrative credentials to manage campus records.';
    }
}
