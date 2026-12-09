<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Super Admin Dashboard</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-lg p-6 space-y-4">
                <p class="text-gray-700">Welcome, {{ auth()->user()->name }}. Aap sab businesses manage kar sakte hain.</p>
                <p class="text-gray-600">Total businesses: <strong>{{ \App\Models\Business::count() }}</strong></p>
                <a href="{{ route('superadmin.businesses.index') }}"
                   class="inline-block px-4 py-2 bg-gray-800 text-white rounded-md text-sm">Manage Businesses</a>
            </div>
        </div>
    </div>
</x-app-layout>
