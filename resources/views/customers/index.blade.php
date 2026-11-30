<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-[#0a192f]">Customer Accounts</h2>
            <a href="{{ route('customers.create') }}" class="px-4 py-2 bg-[#0f294a] text-white text-xs font-semibold uppercase rounded-md hover:bg-[#1e3a8a]">+ Add Customer</a>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-emerald-100 border-l-4 border-emerald-600 text-emerald-800 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white shadow rounded-xl overflow-hidden">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-[#0a192f] text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase">Phone</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($customers as $customer)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4 font-medium text-slate-900">{{ $customer->name }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $customer->email }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $customer->phone }}</td>
                                <td class="px-6 py-4 text-right space-x-2 text-sm">
                                    <a href="{{ route('customers.show', $customer) }}" class="text-sky-700 hover:underline">View</a>
                                    <a href="{{ route('customers.edit', $customer) }}" class="text-indigo-700 hover:underline">Edit</a>
                                    <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline" onsubmit="return confirm('Delete this customer?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-6 text-center text-slate-500">No customer records found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-4">{{ $customers->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>