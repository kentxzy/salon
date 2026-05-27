<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $appointments = Appointment::all();
        return view('appointments.index', compact('appointments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $services = \App\Models\Service::all();
        return view('appointments.create', compact('services'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
                       'service_id' => 'required|exists:services,id',
                       'customer_name' => 'required|string|max:255',
                       'customer_contact' => 'required|string|max:255',
                       'appointment_date' => 'required|date',
                       'appointment_time' => 'required|string|max:255',
              ]);

              Appointment::create($request->all());
               
              return redirect()->route('appointments.index')->with('success', 'Appointment added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Appointment $appointment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Appointment $appointment)
    {
        //grab tanan all services para ma display siya sa edit form
        $services = \App\Models\Service::all();
        //ma send siya both sa appointment na gina edit ug sa list services para ma display siya sa dropdown
        return view('appointments.edit', compact('appointment', 'services'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Appointment $appointment)
    {
        //
        $request->validate([
                            'service_id' => 'required|exists:services,id',
                            'customer_name' => 'required|string|max:255',
                            'customer_contact' => 'required|string|max:255',
                            'appointment_date' => 'required|date',
                            'appointment_time' => 'required|string|max:255',
                 ]);

        $appointment->update($request->all());
        return redirect()->route('appointments.index')->with('success', 'Appointment updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Appointment $appointment)
    {
        //
        $appointment->delete();
        return redirect()->route('appointments.index')->with('success', 'Appointment deleted successfully!');
    }
}
