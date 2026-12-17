<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (! $user || $user->role !== UserRole::Admin || $user->is_blocked) {
            Auth::logout();

            return redirect()->route('admin.login')->with('error', 'Please login with an admin account to access Admin Dashboard.');
        }

        return $next($request);
    }
}
