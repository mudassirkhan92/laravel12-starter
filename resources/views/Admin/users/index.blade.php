<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $business->display_name }} - Users</h2>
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

            @permission('users-create')
            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <h3 class="font-semibold mb-4">Naya User</h3>
                <form method="POST" action="{{ route('admin.users.store') }}" class="grid md:grid-cols-2 gap-4">
                    @csrf
                    <input name="name" value="{{ old('name') }}" placeholder="Name" class="border-gray-300 rounded-md" required>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="border-gray-300 rounded-md" required>
                    <input type="password" name="password" placeholder="Password" class="border-gray-300 rounded-md" required>
                    <input type="password" name="password_confirmation" placeholder="Confirm password" class="border-gray-300 rounded-md" required>
                    <select name="role" class="border-gray-300 rounded-md" required>
                        @foreach ($assignable as $r)
                            <option value="{{ $r }}">{{ ucfirst($r) }}</option>
                        @endforeach
                    </select>
                    <div><button class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">Create</button></div>
                </form>
            </div>
            @endpermission

            <div class="bg-white shadow-xl sm:rounded-lg p-6 overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="text-left border-b"><th class="py-2">Name</th><th>Email</th><th>Role</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $u)
                            @php $locked = $u->is(auth()->user()) || $u->hasRole(['admin', 'superadmin']); @endphp
                            <tr class="border-b">
                                <td class="py-2">{{ $u->name }}</td>
                                <td>{{ $u->email }}</td>
                                <td>{{ $u->roles->pluck('display_name')->implode(', ') }}</td>
                                <td>
                                    @permission('users-update')
                                    @unless ($locked)
                                        <form method="POST" action="{{ route('admin.users.role', $u) }}" class="flex gap-2">
                                            @csrf @method('PATCH')
                                            <select name="role" class="border-gray-300 rounded-md text-sm">
                                                @foreach ($assignable as $r)
                                                    <option value="{{ $r }}" @selected($u->hasRole($r))>{{ ucfirst($r) }}</option>
                                                @endforeach
                                            </select>
                                            <button class="text-indigo-600 underline">Save</button>
                                        </form>
                                    @endunless
                                    @endpermission
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
