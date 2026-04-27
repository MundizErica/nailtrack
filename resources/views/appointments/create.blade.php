@extends('layouts.app')
@section('content')

<h1 class="text-2xl font-bold text-pink-700 mb-6">New Appointment</h1>

<div class="bg-white rounded-xl shadow-sm p-6">
    <form method="POST" action="{{ route('appointments.store') }}">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Customer Name</label>
            <input type="text" name="customer_name"
                value="{{ old('customer_name') }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            @error('customer_name')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Contact Number</label>
            <input type="text" name="customer_contact"
                value="{{ old('customer_contact') }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            @error('customer_contact')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Select Service</label>
            <select name="service_id"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                <option value="">-- Choose a service --</option>
                @foreach($services as $service)
                    <option value="{{ $service->id }}"
                        {{ old('service_id') == $service->id ? 'selected' : '' }}>
                        {{ $service->name }} — &#8369;{{ number_format($service->price, 2) }}
                        ({{ $service->duration }})
                    </option>
                @endforeach
            </select>
            @error('service_id')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium mb-1">Date and Time</label>
            <input type="datetime-local" name="scheduled_at"
                value="{{ old('scheduled_at') }}"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            @error('scheduled_at')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-3">
            <button class="bg-pink-600 text-white px-6 py-2 rounded-lg text-sm">
                Book Appointment
            </button>
            <a href="{{ route('appointments.index') }}"
               class="text-gray-500 px-6 py-2 text-sm">Cancel</a>
        </div>
    </form>
</div>

@endsection
