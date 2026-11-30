<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-xl text-[#0a192f]">System User Accounts</h2>
            <a href="{{ route('users.create') }}" class="px-4 py-2 bg-[#0f294a] text-white text-xs font-semibold uppercase rounded-md hover:bg-[#1e3a8a]">+ Add User</a>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-emerald-100 border-l-4 border-emerald-600 text-emerald-800 rounded">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 border-l-4 border-red-600 text-red-800 rounded">{{ session('error') }}</div>
            @endif

            <div class="bg-white shadow rounded-xl overflow-hidden">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-[#0a192f] text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase">Created</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($users as $user)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4 font-medium text-slate-900">{{ $user->name }}</td>
                                <td class="px-6 py-4 text-slate-600">{{ $user->email }}</td>
                                <td class="px-6 py-4 text-slate-500 text-sm">{{ $user->created_at->format('M d, Y') }}</td>
                                <td class="px-6 py-4 text-right space-x-2 text-sm">
                                    <a href="{{ route('users.show', $user) }}" class="text-sky-700 hover:underline">View</a>
                                    <a href="{{ route('users.edit', $user) }}" class="text-indigo-700 hover:underline">Edit</a>
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Delete this user?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="p-4">{{ $users->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>