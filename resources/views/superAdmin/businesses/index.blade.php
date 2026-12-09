<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Businesses</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="p-3 bg-red-100 text-red-800 rounded">
                    <ul class="list-disc ml-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <h3 class="font-semibold mb-4">Naya Business + Admin</h3>
                <form method="POST" action="{{ route('superadmin.businesses.store') }}" class="grid md:grid-cols-2 gap-4">
                    @csrf
                    <input name="business_name" value="{{ old('business_name') }}" placeholder="Business name" class="border-gray-300 rounded-md" required>
                    <input name="admin_name" value="{{ old('admin_name') }}" placeholder="Admin name" class="border-gray-300 rounded-md" required>
                    <input type="email" name="admin_email" value="{{ old('admin_email') }}" placeholder="Admin email" class="border-gray-300 rounded-md" required>
                    <div></div>
                    <input type="password" name="password" placeholder="Password" class="border-gray-300 rounded-md" required>
                    <input type="password" name="password_confirmation" placeholder="Confirm password" class="border-gray-300 rounded-md" required>
                    <div class="md:col-span-2">
                        <button class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">Create</button>
                    </div>
                </form>
            </div>

            <div class="bg-white shadow-xl sm:rounded-lg p-6 overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="text-left border-b">
                            <th class="py-2">Business</th><th>Users</th><th>Status</th><th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($businesses as $b)
                            <tr class="border-b">
                                <td class="py-2">{{ $b->display_name ?? $b->name }}</td>
                                <td>{{ $b->users_count }}</td>
                                <td>{{ $b->is_active ? 'Active' : 'Disabled' }}</td>
                                <td>
                                    <form method="POST" action="{{ route('superadmin.businesses.toggle', $b) }}">
                                        @csrf @method('PATCH')
                                        <button class="text-indigo-600 underline">{{ $b->is_active ? 'Disable' : 'Enable' }}</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
