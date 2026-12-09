<?php

namespace App\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginRedirectResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = auth()->user();

        if ($user->hasRole('superadmin')) {
            return redirect()->intended('/superadmin/dashboard');
        }

        if ($user->hasRole('admin')) {
            return redirect()->intended('/admin/dashboard');
        }

        if ($user->hasRole('employee')) {
            return redirect()->intended('/employee/dashboard');
        }

        return redirect()->intended('/customer/dashboard');
    }
}