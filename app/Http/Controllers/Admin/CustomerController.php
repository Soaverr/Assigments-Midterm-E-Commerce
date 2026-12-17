<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $validated['role'] = UserRole::Customer;

        User::create($validated);

        return redirect()->route('admin.customers.index')->with('success', 'Customer created successfully.');
    }

    public function index(Request $request)
    {
        $customers = User::where('role', UserRole::Customer)
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->withCount('orders')
            ->latest()
            ->paginate(15);

        return view('admin.customers.index', compact('customers'));
    }

    public function block(User $user)
    {
        if ($user->role !== UserRole::Customer) {
            abort(403);
        }

        $user->update(['is_blocked' => ! $user->is_blocked]);

        return back()->with('success', $user->is_blocked ? 'Customer blocked.' : 'Customer unblocked.');
    }

    public function resetPassword(Request $request, User $user)
    {
        if ($user->role !== UserRole::Customer) {
            abort(403);
        }

        $validated = $request->validate([
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $user->update(['password' => Hash::make($validated['password'])]);

        return back()->with('success', 'Customer password reset successfully.');
    }

    public function destroy(User $user)
    {
        if ($user->role !== UserRole::Customer) {
            abort(403);
        }

        $user->delete();

        return back()->with('success', 'Customer deleted.');
    }
}
