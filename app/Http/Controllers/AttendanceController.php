<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Models\Attendance;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(): View
    {
        $attendances = Attendance::with('user')->latest('scanned_at')->paginate(20);

        return view('attendance.index', compact('attendances'));
    }

    public function scan(Request $request)
    {
        $request->validate([
            'qr' => ['required', 'string', 'min:3'],
        ]);

        $qrValue = trim($request->input('qr'));

        if (! str_contains($qrValue, ':')) {
            return back()->with('error', 'QR code is invalid.');
        }

        [$type, $value] = explode(':', $qrValue, 2);

        if ($type !== 'user' || ! is_numeric($value)) {
            return back()->with('error', 'QR code must follow the format user:ID');
        }

        $user = User::find((int) $value);

        if (! $user) {
            return back()->with('error', 'User not found.');
        }

        $currentUser = Auth::user();
        if (! $currentUser || $currentUser->id !== $user->id) {
            return back()->with('error', 'This QR code does not belong to the current user.');
        }

        $hasVerifiedPayment = Payment::whereHas('order', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->where('status', PaymentStatus::Verified)
            ->exists();

        if (! $hasVerifiedPayment) {
            return back()->with('error', 'Payment not verified yet. Please complete payment before scan.');
        }

        $today = now()->toDateString();
        $alreadyScanned = Attendance::where('user_id', $user->id)
            ->whereDate('scanned_at', $today)
            ->exists();

        if ($alreadyScanned) {
            return back()->with('error', 'You already scanned today.');
        }

        Attendance::create([
            'user_id' => $user->id,
            'scan_type' => 'checkin',
            'qr_code' => $qrValue,
            'scanned_at' => now(),
            'note' => 'Payment verified and QR scan successful',
        ]);

        return redirect()->route('attendance.index')->with('success', 'Payment verified! Scan successful. Time saved.');
    }
}
