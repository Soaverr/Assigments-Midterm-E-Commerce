<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules\Password as PasswordRule;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login', [
            'loginRole' => null,
            'loginAction' => route('login'),
        ]);
    }

    public function login(Request $request, CartService $cartService)
    {
        return $this->authenticate($request, $cartService);
    }

    public function showAdminLogin()
    {
        if (Auth::check() && Auth::user()->role === UserRole::Admin) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login', [
            'loginRole' => 'admin',
            'loginAction' => route('admin.login.post'),
        ]);
    }

    public function showRiderLogin()
    {
        if (Auth::check() && Auth::user()->role === UserRole::Rider) {
            return redirect()->route('rider.dashboard');
        }

        return view('auth.login', [
            'loginRole' => 'rider',
            'loginAction' => route('rider.login.post'),
        ]);
    }

    public function adminLogin(Request $request, CartService $cartService)
    {
        return $this->authenticateRole($request, UserRole::Admin, 'admin.dashboard');
    }

    public function riderLogin(Request $request, CartService $cartService)
    {
        return $this->authenticateRole($request, UserRole::Rider, 'rider.dashboard');
    }

    public function adminLogout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function riderLogout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('rider.login');
    }

    private function authenticateRole(Request $request, UserRole $role, string $dashboardRoute)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password) || $user->role !== $role) {
            return back()->with('error', 'Invalid credentials for this login.')->withInput($request->only('email'));
        }

        if ($user->is_blocked) {
            return back()->with('error', 'This account has been blocked.')->withInput($request->only('email'));
        }

        Auth::login($user, $request->boolean('remember', true));
        $request->session()->regenerate();

        return redirect()->route($dashboardRoute)->with('success', 'Logged in as ' . ucfirst($role->value) . '.');
    }

    private function authenticate(Request $request, CartService $cartService, ?UserRole $expectedRole = null)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            if ($expectedRole && $user->role !== $expectedRole) {
                Auth::logout();

                return back()->with('error', 'This login is only for ' . $expectedRole->value . ' accounts.');
            }

            if ($user->is_blocked) {
                Auth::logout();

                return back()->with('error', 'Your account has been blocked.');
            }

            $request->session()->regenerate();
            $cartService->mergeGuestCartOnLogin($user->id);

            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Logged in as Admin. Redirected to Admin Panel.');
            }

            if ($user->role === UserRole::Rider) {
                return redirect()->route('rider.dashboard')
                    ->with('success', 'Welcome to Rider Delivery.');
            }

            return redirect()->intended(route('home'))
                ->with('success', 'Welcome back, ' . $user->name . '!');
        }

        return back()->withErrors(['email' => 'Invalid email or password.'])->onlyInput('email');
    }

    public function showVerify(Request $request)
    {
        if (! $request->session()->has('auth_otp')) {
            return redirect()->route('login')->with('error', 'Please enter your email and password first.');
        }

        return view('auth.verify');
    }

    public function verifyOtp(Request $request, CartService $cartService)
    {
        $otp = $request->session()->get('auth_otp');

        if (! $otp) {
            return redirect()->route('login')->with('error', 'Please enter your email and password first.');
        }

        $request->validate([
            'otp_code' => 'required|digits:6',
        ]);

        if (now()->greaterThan($otp['expires_at'])) {
            $request->session()->forget('auth_otp');

            return redirect()->route('login')->with('error', 'The verification code has expired. Please login again.');
        }

        if ($request->otp_code !== $otp['code']) {
            return back()->withErrors(['otp_code' => 'The verification code is invalid.'])->onlyInput('otp_code');
        }

        $user = User::find($otp['user_id']);
        if (! $user) {
            return redirect()->route('login')->with('error', 'Unable to find user for this email.');
        }

        Auth::login($user, $otp['remember']);
        $request->session()->forget('auth_otp');
        $request->session()->regenerate();
        $cartService->mergeGuestCartOnLogin($user->id);

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === UserRole::Rider) {
            return redirect()->route('rider.dashboard');
        }

        return redirect()->intended(route('home'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => ['required', 'confirmed', PasswordRule::defaults()],
        ]);

        $user = User::create([
            ...$validated,
            'role' => UserRole::Customer,
        ]);

        Auth::login($user);

        return redirect()->route('home')->with('success', 'Welcome to Smart Grocery!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetPassword(string $token)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => request('email')]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => ['required', 'confirmed', PasswordRule::defaults()],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->update(['password' => $password]);
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }
}
