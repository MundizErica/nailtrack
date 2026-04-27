<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\Payment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $appointments = Appointment::with(['service', 'payment'])
            ->latest()->get();
        return view('appointments.index', compact('appointments'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $services = Service::all();
        return view('appointments.create', compact('services'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_name'    => 'required|string|max:100',
            'customer_contact' => 'required|string|max:100',
            'service_id'       => 'required|exists:services,id',
            'scheduled_at'     => 'required|date',
        ]);

        $appointment = Appointment::create($request->all());

        // Auto-create a payment record as unpaid
        $service = Service::find($request->service_id);
        Payment::create([
            'appointment_id' => $appointment->id,
            'amount'         => $service->price,
            'status'         => 'unpaid',
        ]);

        return redirect()->route('appointments.index')
            ->with('success', 'Appointment booked successfully.');

    }

    /**
     * Display the specified resource.
     */
    // public function show(string $id)
    // {
    //     //
    // }

    // /**
    //  * Show the form for editing the specified resource.
    //  */
    // public function edit(string $id)
    // {
    //     //
    // }

    // /**
    //  * Update the specified resource in storage.
    //  */
    // public function update(Request $request, string $id)
    // {
    //     //
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Appointment $appointment) 
    {
        $appointment->delete();
        return redirect()->route('appointments.index')
            ->with('success', 'Appointment deleted.');
    }

    
}
