@extends('layouts.app')
@section('content')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-pink-700">Services</h1>
    <a href="{{ route('services.create') }}"
       class="bg-pink-600 text-white px-4 py-2 rounded-lg text-sm">
        + Add Service
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-pink-100 text-pink-800">
            <tr>
                <th class="px-4 py-3 text-left">Service</th>
                <th class="px-4 py-3 text-left">Duration</th>
                <th class="px-4 py-3 text-left">Price</th>
                <th class="px-4 py-3 text-left">Description</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($services as $service)
            <tr class="border-t border-gray-100 hover:bg-pink-50">
                <td class="px-4 py-3 font-medium">{{ $service->name }}</td>
                <td class="px-4 py-3 text-gray-500">{{ $service->duration }}</td>
                <td class="px-4 py-3">&#8369;{{ number_format($service->price, 2) }}</td>
                <td class="px-4 py-3 text-gray-500">{{ $service->description }}</td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="{{ route('services.edit', $service) }}"
                       class="text-blue-600 hover:underline">Edit</a>
                    <form method="POST"
                        action="{{ route('services.destroy', $service) }}">
                        @csrf @method('DELETE')
                        <button class="text-red-500 hover:underline"
                            onclick="return confirm('Delete this service?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-4 py-6 text-center text-gray-400">
                No services yet.
            </td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
