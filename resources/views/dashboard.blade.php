<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-[#0a192f] leading-tight">POS Management Dashboard</h2>
    </x-slot>

    <div class="py-10 bg-slate-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl shadow border-l-4 border-[#0f294a] p-6">
                <p class="text-sm font-semibold text-slate-500 uppercase">Total Customers</p>
                <p class="text-4xl font-extrabold text-[#0a192f] mt-2">{{ $customerCount }}</p>
                <a href="{{ route('customers.index') }}" class="inline-block mt-4 text-sm font-semibold text-[#1e3a8a] hover:underline">Manage Customers &rarr;</a>
            </div>

            <div class="bg-white rounded-xl shadow border-l-4 border-sky-500 p-6">
                <p class="text-sm font-semibold text-slate-500 uppercase">System User Accounts</p>
                <p class="text-4xl font-extrabold text-[#0a192f] mt-2">{{ $userCount }}</p>
                <a href="{{ route('users.index') }}" class="inline-block mt-4 text-sm font-semibold text-[#1e3a8a] hover:underline">Manage User Accounts &rarr;</a>
            </div>
        </div>
    </div>
</x-app-layout>