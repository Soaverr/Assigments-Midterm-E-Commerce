<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class RiderController extends Controller
{
    public function index()
    {
        return view('admin.riders.index', [
            'riders' => User::where('role', UserRole::Rider)
                ->withCount([
                    'riderOrders as delivered_today_count' => fn ($query) => $query->where('status', OrderStatus::Delivered)->whereDate('updated_at', today()),
                    'riderOrders as active_orders_count' => fn ($query) => $query->whereIn('status', [OrderStatus::Confirmed, OrderStatus::Preparing, OrderStatus::Shipping]),
                ])
                ->latest()
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => ['required', 'confirmed', Password::defaults()],
            'avatar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $rider = User::create([
            ...$validated,
            'role' => UserRole::Rider,
            'is_blocked' => false,
        ]);

        return back()->with('success', 'New rider account created.')
            ->with('rider_credentials', [
                'name' => $rider->name,
                'email' => $rider->email,
                'password' => $request->password,
            ]);
    }

    public function edit(User $rider)
    {
        abort_unless($rider->role === UserRole::Rider, 404);

        return view('admin.riders.edit', compact('rider'));
    }

    public function update(Request $request, User $rider)
    {
        abort_unless($rider->role === UserRole::Rider, 404);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$rider->id,
            'phone' => 'nullable|string|max:20',
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'avatar' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        }

        $rider->update($validated);

        return redirect()->route('admin.riders.index')->with('success', 'Rider profile updated.');
    }

    public function destroy(User $rider)
    {
        abort_unless($rider->role === UserRole::Rider, 404);

        $rider->delete();

        return back()->with('success', 'Rider account deleted. Order history was kept.');
    }

    public function resetPassword(User $rider)
    {
        abort_unless($rider->role === UserRole::Rider, 404);

        $password = Str::password(12);
        $rider->update(['password' => Hash::make($password)]);

        return back()->with('success', 'Rider password reset successfully.')
            ->with('rider_credentials', [
                'name' => $rider->name,
                'email' => $rider->email,
                'password' => $password,
            ]);
    }
}