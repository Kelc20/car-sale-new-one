<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Image; // Image Model 
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage; // Storage Facade
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('userdash.profile', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        // 1. (Name, Email etc.) Update 
        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        // 2. 
        if ($request->hasFile('profile_photo')) {
            
            // 
            $existingImage = Image::where('related_id', $user->id)
                                 ->where('related_table', 'users')
                                 ->where('type', 'profile')
                                 ->first();

            if ($existingImage) {
                Storage::disk('public')->delete($existingImage->path);
            }

            // 
            $path = $request->file('profile_photo')->store('profile_photos', 'public');

            // Images table 
            Image::updateOrCreate(
                [
                    'related_id' => $user->id,
                    'related_table' => 'users',
                    'type' => 'profile',
                ],
                [
                    'path' => $path,
                ]
            );
        }

        return Redirect::route('profile.edit')->with('status', 'Profile updated successfully!');
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Profile Photo
        $profileImage = Image::where('related_id', $user->id)
                             ->where('related_table', 'users')
                             ->where('type', 'profile')
                             ->first();
        if ($profileImage) {
            Storage::disk('public')->delete($profileImage->path);
            $profileImage->delete();
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}