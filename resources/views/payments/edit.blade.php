<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Payment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('payments.update', $payment) }}" method="POST">
                    @csrf 
                    @method('PUT') 
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Select Appointment</label>
                        <select name="appointment_id" class="border rounded w-full py-2 px-3" required>
                            <option value="" disabled selected>Choose an appointment</option>
                            @foreach($appointments as $appointment)
                                <option value="{{ $appointment->id }}" {{ $payment->appointment_id == $appointment->id ? 'selected' : '' }}>
                                {{ $appointment->customer_name }} - {{ $appointment->service->name }}</option>
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Total payment paid (₱)</label>
                        <input type="number" step="0.01" name="amount" value="{{ $payment->amount }}" class="border rounded w-full py-2 px-3" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Payment status</label>
                        <select name="payment_status" class="border rounded w-full py-2 px-3" required>
                            <option value="pending" {{ $payment->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ $payment->payment_status == 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>

                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Update Payment
                    </button>
                    <a href="{{ route('payments.index') }}" class="text-gray-500 ml-4">Cancel</a>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>