<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Employee Dashboard</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-xl sm:rounded-lg p-6 space-y-2">
                <p class="text-gray-700">Welcome, {{ auth()->user()->name }} ({{ auth()->user()->business?->display_name }}).</p>
                @permission('products-create') <p>Aap products add kar sakte hain.</p> @endpermission
                @permission('orders-update') <p>Aap orders update kar sakte hain.</p> @endpermission
            </div>
        </div>
    </div>
</x-app-layout>
