<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user (pengunjung) is already logged in
        if (Auth::guard('web')->check()) {
            return $next($request);
        }

        // If user is not logged in, redirect to user login page
        // Never redirect to admin dashboard - this is for user/visitor authentication
        return redirect()->guest(route('user.login'))->with('info', 'Silakan login untuk melanjutkan pemesanan.');
    }
}
