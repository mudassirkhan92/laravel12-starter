<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureBusinessIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Guest ya superadmin (business nahi) ko skip karo
        if ($user && $user->business_id && ! $user->isSuperAdmin()) {
            $business = $user->business;

            if (! $business || ! $business->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors([
                    'email' => 'Aapka business disabled hai. Admin se rabta karein.',
                ]);
            }
        }

        return $next($request);
    }
}