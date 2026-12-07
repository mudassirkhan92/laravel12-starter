<?php

namespace App\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginRedirectResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        // dd('lala');
        $user = auth()->user();
        // dd($user->hasRole('admin'));

        if ($user->hasRole('administrator')) {
            return redirect()->intended('/admin/dashboard');
        } elseif ($user->hasRole('superadministrator')) {
            return redirect()->intended('/superadmin/dashboard');
        } elseif ($user->hasRole('employee')) {
            return redirect()->intended('/employee/dashboard');
        }else {
            return redirect()->intended('/customer/dashboard');
        }
    }
}
