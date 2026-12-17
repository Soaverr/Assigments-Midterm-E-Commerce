<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(protected PaymentService $paymentService) {}

    public function index()
    {
        $payments = Payment::with('order')->latest()->paginate(15);

        return view('admin.payments.index', compact('payments'));
    }

    public function edit(Payment $payment)
    {
        return view('admin.payments.edit', [
            'payment' => $payment->load('order'),
            'methods' => PaymentMethod::cases(),
            'statuses' => PaymentStatus::cases(),
        ]);
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'method' => ['required', 'string', 'in:'.implode(',', array_column(PaymentMethod::cases(), 'value'))],
            'amount' => ['required', 'numeric', 'min:0'],
            'transaction_ref' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', 'in:'.implode(',', array_column(PaymentStatus::cases(), 'value'))],
        ]);

        $payment->update($validated);

        return redirect()->route('admin.payments.index')->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return back()->with('success', 'Payment deleted successfully.');
    }

    public function verify(Request $request, Payment $payment)
    {
        $request->validate(['approved' => 'required|boolean']);
        $this->paymentService->verify($payment, auth()->id(), (bool) $request->approved);

        return back()->with('success', 'Payment verification updated.');
    }
}
