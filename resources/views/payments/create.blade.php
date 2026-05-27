<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add New Payments') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
            @if ($errors->any())
    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
        <ul>
            @foreach ($errors->all() as $error)
                <li>• {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
                <form action="{{ route('payments.store') }}" method="POST">
                    @csrf <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Select Appointment</label>
                        <select name="appointment_id" class="border rounded w-full py-2 px-3" required>
                            // kini makita sa user ang book appointment ug customer name sa dropdown ug kung ih save na ang payment, ang payment_id ang ma save sa database
                            <option value="" disabled selected>Choose an appointment</option>
                            @foreach($appointments as $appointment)
                                <option value="{{ $appointment->id }}">
                                {{ $appointment->customer_name }} - {{ $appointment->service->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Payment Total Amount</label>
                        <input type="number" step="0.01" name="amount" class="border rounded w-full py-2 px-3" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Payment Status</label>
                        <select name="payment_status" class="border rounded w-full py-2 px-3" required>
                            <option value="pending">Pending</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>

                    <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        Save Payment
                    </button>
                    <a href="{{ route('payments.index') }}" class="text-gray-500 ml-4">Cancel</a>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>