<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Profile;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $user    = auth()->user()->load('profile');
        $profile = $user->profile ?? new Profile(['user_id' => $user->id]);
        return view('mahasiswa.profile.edit', compact('user', 'profile'));
    }

    public function update(UpdateProfileRequest $request)
    {
        $user = auth()->user();
        $data = $request->validated();

        // Update user name
        $user->update(['name' => $data['name']]);

        // Handle photo upload
        $profileData = collect($data)->except('name')->toArray();
        if ($request->hasFile('photo')) {
            $existing = $user->profile?->photo;
            if ($existing) {
                Storage::disk('public')->delete($existing);
            }
            $profileData['photo'] = $request->file('photo')->store('profiles', 'public');
        }

        // Upsert profile
        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            $profileData,
        );

        return redirect()->route('mahasiswa.profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
