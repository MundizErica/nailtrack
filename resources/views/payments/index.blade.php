@extends('layouts.app')
@section('content')

<h1 class="text-2xl font-bold text-pink-700 mb-6">Payment History</h1>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-pink-100 text-pink-800">
            <tr>
                <th class="px-4 py-3 text-left">Customer</th>
                <th class="px-4 py-3 text-left">Service</th>
                <th class="px-4 py-3 text-left">Schedule</th>
                <th class="px-4 py-3 text-left">Amount</th>
                <th class="px-4 py-3 text-left">Status</th>
                <th class="px-4 py-3 text-left">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
            <tr class="border-t border-gray-100 hover:bg-pink-50">
                <td class="px-4 py-3 font-medium">
                    {{ $payment->appointment->customer_name }}
                </td>
                <td class="px-4 py-3">
                    {{ $payment->appointment->service->name }}
                </td>
                <td class="px-4 py-3 text-gray-500">
                    {{ $payment->appointment->scheduled_at->format('M d, Y h:i A') }}
                </td>
                <td class="px-4 py-3">
                    &#8369;{{ number_format($payment->amount, 2) }}
                </td>
                <td class="px-4 py-3">
                    @if($payment->status === 'paid')
                        <span class="bg-green-100 text-green-700 text-xs px-2 py-1
                            rounded-full">Paid</span>
                    @else
                        <span class="bg-red-100 text-red-600 text-xs px-2 py-1
                            rounded-full">Unpaid</span>
                    @endif
                </td>
                <td class="px-4 py-3">
                    @if($payment->status === 'unpaid')
                        <form method="POST"
                            action="{{ route('payments.markPaid', $payment) }}">
                            @csrf @method('PATCH')
                            <button class="text-green-600 hover:underline text-xs">
                                Mark Paid
                            </button>
                        </form>
                    @else
                        <form method="POST"
                            action="{{ route('payments.markUnpaid', $payment) }}">
                            @csrf @method('PATCH')
                            <button class="text-gray-400 hover:underline text-xs">
                                Mark Unpaid
                            </button>
                        </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-4 py-6 text-center text-gray-400">
                No payment records yet.
            </td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
