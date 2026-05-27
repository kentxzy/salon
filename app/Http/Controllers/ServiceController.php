<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // mao ni ang read ga show sa services

    public function index()
    {
        //
         $services = Service::all();
         return view('services.index', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    // mao ning create na mag show ug form para maka add ug new service
    public function create()
    {
        //
        return view('services.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    // mao ning ga store sa mga bag ong service sa database 

    public function store(Request $request)
    {
        //
        $request->validate([
                       'name' => 'required|string|max:255',
                       'price' => 'required|numeric|min:0',
                       'duration' => 'required|string|max:255',
                       'description' => 'nullable|string',
              ]);

              Service::create($request->all());
               
              return redirect()->route('services.index')->with('success', 'Service added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    // mao ning edit na form para sa service nga ga already exist

    public function edit(Service $service)
    {
        //
              return view('services.edit', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    // mao ning update ga save sa edited changes
    public function update(Request $request, Service $service)
    {
        //
         $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $service->update($request->all());

        return redirect()->route('services.index')->with('success', 'Service updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        //
         $service->delete();
         return redirect()->route('services.index')->with('success', 'Service deleted successfully');
    }
}
