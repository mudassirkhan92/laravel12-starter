<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ auth()->user()->business?->display_name }} - Admin Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-lg p-6 space-y-4">
                <p class="text-gray-700">Welcome, {{ auth()->user()->name }}.</p>
                <p class="text-gray-600">Aapke business ke users:
                    <strong>{{ \App\Models\User::where('business_id', auth()->user()->business_id)->count() }}</strong>
                </p>
                @permission('users-view')
                    <a href="{{ route('admin.users.index') }}"
                       class="inline-block px-4 py-2 bg-gray-800 text-white rounded-md text-sm">Manage Users</a>
                @endpermission
            </div>
        </div>
    </div>
</x-app-layout>
