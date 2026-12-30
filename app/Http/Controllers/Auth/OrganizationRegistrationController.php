<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class OrganizationRegistrationController extends Controller
{
    public function create(): View
    {
        return view('auth.organization-register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'organization_name' => ['required', 'string', 'max:255'],
            'organization_email' => ['required', 'email', 'max:255', 'unique:organizations,email'],
            'phone' => ['required', 'string', 'max:50'],
            'website' => ['nullable', 'url', 'max:255'],
            'address' => ['nullable', 'string', 'max:2000'],
            'description' => ['nullable', 'string', 'max:5000'],

            'owner_name' => ['required', 'string', 'max:255'],
            'owner_email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        DB::transaction(function () use ($validated) {
            $owner = User::create([
                'name' => $validated['owner_name'],
                'email' => strtolower($validated['owner_email']),
                'password' => Hash::make($validated['password']),
                'role' => 'organization',
            ]);

            $organization = Organization::create([
                'name' => $validated['organization_name'],
                'email' => strtolower($validated['organization_email']),
                'phone' => $validated['phone'],
                'website' => $validated['website'] ?? null,
                'address' => $validated['address'] ?? null,
                'description' => $validated['description'] ?? null,
                // Organizations start pending and need admin approval.
                'status' => 'pending',
            ]);

            $organization->users()->attach($owner->id, [
                'organization_role' => 'owner',
                'is_active' => true,
            ]);
        });

        return redirect()
            ->route('login')
            ->with(
                'status',
                'Registration submitted. You can sign in after your organization is approved.'
            );
    }
}