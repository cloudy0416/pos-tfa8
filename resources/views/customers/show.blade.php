<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-[#0a192f]">Customer Details</h2>
    </x-slot>

    <div class="py-8 bg-slate-100 min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-xl shadow border-t-4 border-[#0f294a] space-y-3">
                <p><span class="font-semibold text-slate-600">Name:</span> {{ $customer->name }}</p>
                <p><span class="font-semibold text-slate-600">Email:</span> {{ $customer->email }}</p>
                <p><span class="font-semibold text-slate-600">Phone:</span> {{ $customer->phone }}</p>
                <p><span class="font-semibold text-slate-600">Address:</span> {{ $customer->address ?? 'N/A' }}</p>
                <div class="pt-4">
                    <a href="{{ route('customers.index') }}" class="px-4 py-2 bg-[#0f294a] text-white rounded-md text-xs font-semibold uppercase">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>