<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Appointments') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('appointments.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-4 inline-block">
                    + Add New Appointment
                </a>

                <table class="w-full text-left border-collapse mt-4">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">Service Name</th>
                            <th class="border p-2">Customer Name</th>
                            <th class="border p-2">Customer Contact</th>
                            <th class="border p-2">Appointment Date</th>
                            <th class="border p-2">Appointment Time</th>
                            <th class="border p-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($appointments as $appointment)
                        <tr>
                            <td class="border p-2">{{ $appointment->service->name }}</td>
                            <td class="border p-2">{{ $appointment->customer_name }}</td>
                            <td class="border p-2">{{ $appointment->customer_contact }}</td>
                            <td class="border p-2">{{ $appointment->appointment_date }}</td>
                            <td class="border p-2">{{ $appointment->appointment_time }}</td>
                            <td class="border p-2">
                                <a href="{{ route('appointments.edit', $appointment) }}" class="text-blue-600 hover:underline">Edit</a>

                                <form action="{{ route('appointments.destroy', $appointment) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline ml-2" onclick="return confirm('Are you sure you want to delete this appointment?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>