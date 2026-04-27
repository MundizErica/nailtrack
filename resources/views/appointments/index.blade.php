@extends('layouts.app')
@section('content')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-pink-700">Appointments</h1>
    <a href="{{ route('appointments.create') }}"
       class="bg-pink-600 text-white px-4 py-2 rounded-lg text-sm">
        + New Booking
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-pink-100 text-pink-800">
            <tr>
                <th class="px-4 py-3 text-left">Customer</th>
                <th class="px-4 py-3 text-left">Contact</th>
                <th class="px-4 py-3 text-left">Service</th>
                <th class="px-4 py-3 text-left">Schedule</th>
                <th class="px-4 py-3 text-left">Price</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($appointments as $appointment)
            <tr class="border-t border-gray-100 hover:bg-pink-50">
                <td class="px-4 py-3 font-medium">{{ $appointment->customer_name }}</td>
                <td class="px-4 py-3 text-gray-500">{{ $appointment->customer_contact }}</td>
                <td class="px-4 py-3">{{ $appointment->service->name }}</td>
                <td class="px-4 py-3">
                    {{ $appointment->scheduled_at->format('M d, Y h:i A') }}
                </td>
                <td class="px-4 py-3">
                    &#8369;{{ number_format($appointment->service->price, 2) }}
                </td>
                <td class="px-4 py-3">
                    <form method="POST"
                        action="{{ route('appointments.destroy', $appointment) }}">
                        @csrf @method('DELETE')
                        <button class="text-red-500 hover:underline text-xs"
                            onclick="return confirm('Delete this appointment?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-4 py-6 text-center text-gray-400">
                No appointments yet.
            </td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
