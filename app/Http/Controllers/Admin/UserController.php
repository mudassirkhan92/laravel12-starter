<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private const ASSIGNABLE_ROLES = ['employee', 'customer'];

    public function index()
    {
        $users = User::where('business_id', auth()->user()->business_id)
            ->with('roles')
            ->latest()
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role'     => ['required', Rule::in(self::ASSIGNABLE_ROLES)],
        ]);

        $business = auth()->user()->business;

        $user = User::create([
            'name'        => $data['name'],
            'email'       => $data['email'],
            'password'    => $data['password'],
            'business_id' => $business->id,
        ]);

        $user->addRole($data['role'], $business);

        return back()->with('status', 'User create ho gaya.');
    }

    public function updateRole(Request $request, User $user)
    {
        $admin = auth()->user();

        // Dusre business ka user ya khud admin: allowed nahi
        abort_if($user->business_id !== $admin->business_id, 404);
        abort_if($user->id === $admin->id, 403, 'Apna role change nahi kar sakte.');

        $data = $request->validate([
            'role' => ['required', Rule::in(self::ASSIGNABLE_ROLES)],
        ]);

        $business = $admin->business;

        // Purane employee/customer roles hata kar naya lagao
        $user->syncRoles([$data['role']], $business);

        return back()->with('status', 'Role update ho gaya.');
    }
}