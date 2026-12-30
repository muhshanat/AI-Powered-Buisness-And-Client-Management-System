<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class OrganizationSettingsController extends Controller
{
    private function currentOrganization()
    {
        return auth('organization')->user()
            ->organizations()
            ->where('organizations.status', 'approved')
            ->wherePivot('is_active', true)
            ->firstOrFail();
    }

    public function index()
    {
        $organization = $this->currentOrganization();
        $owner = auth('organization')->user();

        return view('organization.settings.index', compact(
            'organization',
            'owner'
        ));
    }

    public function updateProfile(Request $request)
    {
        $organization = $this->currentOrganization();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('organizations', 'email')
                    ->ignore($organization->id),
            ],
            'phone' => ['nullable', 'string', 'max:50'],
            'website' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:2000'],
            'description' => ['nullable', 'string', 'max:5000'],
        ]);

        $organization->update($validated);

        return redirect()
            ->route('organization.settings.index')
            ->with('success', 'Organization profile updated successfully.');
    }

    public function updateOwner(Request $request)
    {
        $owner = auth('organization')->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($owner->id),
            ],
        ]);

        $owner->update($validated);

        return redirect()
            ->route('organization.settings.index')
            ->with('success', 'Owner information updated successfully.');
    }

    public function updateOwnerPhoto(Request $request)
    {
        $owner = auth('organization')->user();

        $validated = $request->validate([
            'profile_photo' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $newPath = $validated['profile_photo']
            ->store('profile-photos', 'public');

        if ($owner->profile_photo_path) {
            Storage::disk('public')->delete($owner->profile_photo_path);
        }

        $owner->profile_photo_path = $newPath;
        $owner->save();

        return redirect()
            ->route('organization.settings.index')
            ->with('success', 'Owner photo updated successfully.');
    }

    public function deleteOwnerPhoto()
    {
        $owner = auth('organization')->user();

        if ($owner->profile_photo_path) {
            Storage::disk('public')->delete($owner->profile_photo_path);
        }

        $owner->profile_photo_path = null;
        $owner->save();

        return redirect()
            ->route('organization.settings.index')
            ->with('success', 'Owner photo removed successfully.');
    }
}