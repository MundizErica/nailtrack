@extends('layouts.app')
@section('content')

<h1 class="text-2xl font-bold text-pink-700 mb-6">Add New Service</h1>

<div class="bg-white rounded-xl shadow-sm p-6">
    <form method="POST" action="{{ route('services.store') }}">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Service Name</label>
            <input type="text" name="name" value="{{ old('name') }}"
                placeholder="e.g. Manicure, Gel Polish"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Price (&#8369;)</label>
            <input type="number" name="price" value="{{ old('price') }}" step="0.01"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            @error('price')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Duration</label>
            <input type="text" name="duration" value="{{ old('duration') }}"
                placeholder="e.g. 30 mins, 1 hour"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            @error('duration')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium mb-1">Description (optional)</label>
            <textarea name="description" rows="3"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
{{ old('description') }}</textarea>
        </div>

        <div class="flex gap-3">
            <button class="bg-pink-600 text-white px-6 py-2 rounded-lg text-sm">
                Save Service
            </button>
            <a href="{{ route('services.index') }}"
               class="text-gray-500 px-6 py-2 text-sm">Cancel</a>
        </div>
    </form>
</div>

@endsection
