<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index() {
        $payments = Payment::with('appointment.service')
            ->latest()->get();
        return view('payments.index', compact('payments'));
    }

    public function markPaid(Payment $payment) {
        $payment->update(['status' => 'paid']);
        return back()->with('success', 'Payment marked as paid.');
    }

    public function markUnpaid(Payment $payment) {
        $payment->update(['status' => 'unpaid']);
        return back()->with('success', 'Payment marked as unpaid.');
    }
}


