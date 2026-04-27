<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = Service::latest()->get();
        return view('services.index', compact('services'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('services.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'price'       => 'required|numeric|min:0',
            'duration'    => 'required|string|max:50',
            'description' => 'nullable|string',
        ]);
        Service::create($request->all());
        return redirect()->route('services.index')
            ->with('success', 'Service added successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function edit(Service $service) 
    {
        return view('services.edit', compact('service'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    // public function edit(string $id)
    // {
    //     //
    // }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Service $service)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'price'       => 'required|numeric|min:0',
            'duration'    => 'required|string|max:50',
            'description' => 'nullable|string',
        ]);
        $service->update($request->all());
        return redirect()->route('services.index')
            ->with('success', 'Service updated successfully.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('services.index')
            ->with('success', 'Service deleted.');

    }
}
