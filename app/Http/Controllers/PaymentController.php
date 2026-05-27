<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Appointment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $payments = Payment::all();
        return view('payments.index', compact('payments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $appointments = \App\Models\Appointment::all();
        $services = \App\Models\Service::all();
        return view('payments.create', compact('appointments', 'services'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
                       'appointment_id' => 'required|exists:appointments,id',
                       'amount' => 'required|numeric|min:0',
                       'payment_status' => 'required|string|max:255',
              ]);

              Payment::create($request->all());
               
              return redirect()->route('payments.index')->with('success', 'Payment added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Payment $payment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Payment $payment)
    {
        //
        $appointments = \App\Models\Appointment::all();
        $services = \App\Models\Service::all();
        return view('payments.edit', compact('payment', 'appointments', 'services'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Payment $payment)
    {
        //
        $request->validate([
                          'appointment_id' => 'required|exists:appointments,id',
                          'amount' => 'required|numeric|min:0',
                          'payment_status' => 'required|string|max:255',
                 ]);

        $payment->update($request->all());
        return redirect()->route('payments.index')->with('success', 'Payment updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payment $payment)
    {
        //
        $payment->delete();
        return redirect()->route('payments.index')->with('success', 'Payment deleted successfully!');
    }
}
