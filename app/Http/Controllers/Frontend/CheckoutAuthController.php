<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutAuthController extends Controller
{
    public function showLogin()
    {
        if (auth()->check() && ! auth()->user()->isAdmin()) {
            return redirect()->route('checkout.index');
        }

        return view('frontend.checkout.login');
    }

    public function login(Request $request, CartService $cartService)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (! Auth::validate($credentials)) {
            return back()->withErrors(['email' => 'Invalid email or password.'])->onlyInput('email');
        }

        $user = User::where('email', $credentials['email'])->first();

        if (! $user) {
            return back()->withErrors(['email' => 'Invalid email or password.'])->onlyInput('email');
        }

        if ($user->role === UserRole::Admin) {
            return back()->with('error', 'Admin account cannot be used here. Please login with a customer account, or use Admin Panel for admin access.');
        }

        if ($user->is_blocked) {
            return back()->with('error', 'Your account has been blocked.');
        }

        $guestSessionId = $request->session()->getId();
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        $cartService->mergeGuestCartOnLogin($user->id, $guestSessionId);

        return redirect()->route('checkout.index')->with('success', 'Welcome back! Continue your checkout.');
    }
}
