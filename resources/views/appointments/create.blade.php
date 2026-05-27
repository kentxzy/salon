<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add New Appointments') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('appointments.store') }}" method="POST">
                    @csrf <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Select Service</label>
                        <select name="service_id" class="border rounded w-full py-2 px-3" required>
                            // kini makita sa user ang service name ug price sa dropdown ug kung ih save na ang appointment, ang service_id ang ma save sa database
                            <option value="" disabled selected>Choose a service</option>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}">
                                {{ $service->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Customer Name</label>
                        <input type="text" name="customer_name" class="border rounded w-full py-2 px-3" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Customer Contact</label>
                        <input type="text" name="customer_contact" class="border rounded w-full py-2 px-3" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Appointment Date</label>
                        <input type="date" name="appointment_date" class="border rounded w-full py-2 px-3" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Appointment Time</label>
                        <input type="time" name="appointment_time" class="border rounded w-full py-2 px-3" required>
                    </div>

                    <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        Save Appointment
                    </button>
                    <a href="{{ route('appointments.index') }}" class="text-gray-500 ml-4">Cancel</a>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>