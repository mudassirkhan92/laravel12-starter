<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Business;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BusinessController extends Controller
{
    public function index()
    {
        $businesses = Business::withCount('users')->latest()->paginate(15);

        return view('superadmin.businesses.index', compact('businesses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'display_name' => ['required', 'string', 'max:255'],
            'description'  => ['nullable', 'string', 'max:255'],
        ]);

        // is_active request se nahi lete, default true
        Business::create([
            'name'         => Str::slug($data['display_name']).'-'.Str::lower(Str::random(5)),
            'display_name' => $data['display_name'],
            'description'  => $data['description'] ?? null,
        ]);

        return back()->with('status', 'Business create ho gaya.');
    }

    public function toggle(Business $business)
    {
        $business->update(['is_active' => ! $business->is_active]);

        return back()->with('status', 'Business status update ho gaya.');
    }
}