<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-[#0a192f]">Edit Customer</h2>
    </x-slot>

    <div class="py-8 bg-slate-100 min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-xl shadow border-t-4 border-[#0f294a]">
                <form method="POST" action="{{ route('customers.update', $customer) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $customer->name) }}" required class="mt-1 block w-full rounded-md border-slate-300">
                        @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Email</label>
                        <input type="email" name="email" value="{{ old('email', $customer->email) }}" required class="mt-1 block w-full rounded-md border-slate-300">
                        @error('email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" required class="mt-1 block w-full rounded-md border-slate-300">
                        @error('phone') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Address</label>
                        <textarea name="address" rows="3" class="mt-1 block w-full rounded-md border-slate-300">{{ old('address', $customer->address) }}</textarea>
                    </div>
                    <div class="flex justify-end space-x-3 pt-2">
                        <a href="{{ route('customers.index') }}" class="px-4 py-2 bg-slate-200 text-slate-700 rounded-md text-xs font-semibold uppercase">Cancel</a>
                        <x-primary-button>Update Customer</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>