<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RiderMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (! $user || $user->role !== UserRole::Rider || $user->is_blocked) {
            Auth::logout();

            return redirect()->route('rider.login')->with('error', 'Please login with a rider account to access Rider Delivery.');
        }

        return $next($request);
    }
}