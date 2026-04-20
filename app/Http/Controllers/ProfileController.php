<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Show the form for editing the authenticated user's profile.
     */
    public function edit()
    {
        $avatars = [
            'avatar-1.svg',
            'avatar-2.svg',
            'avatar-3.svg',
        ];

        return view('profile.edit', [
            'user' => Auth::user(),
            'avatars' => $avatars,
        ]);
    }

    /**
     * Update the authenticated user's profile.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validate input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'avatar_preset' => 'nullable|string|in:avatar-1.svg,avatar-2.svg,avatar-3.svg',
        ]);

        // Update name and email
        $user->name = $validated['name'];
        $user->email = $validated['email'];

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar if it's a custom upload (not a preset)
            if ($user->avatar && !str_contains($user->avatar, 'avatar-')) {
                $oldPath = public_path('images/avatars/' . $user->avatar);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            $file = $request->file('avatar');
            $filename = 'avatar-' . $user->id . '-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/avatars'), $filename);
            $user->avatar = $filename;
        } elseif ($request->filled('avatar_preset')) {
            // Use preset avatar
            $user->avatar = $validated['avatar_preset'];
        }

        $user->save();

        return redirect()->route('dashboard')->with('success', 'Profile updated successfully!');
    }

    /**
     * Delete the user's custom avatar.
     */
    public function deleteAvatar()
    {
        $user = Auth::user();

        if ($user->avatar && !str_contains($user->avatar, 'avatar-')) {
            $path = public_path('images/avatars/' . $user->avatar);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $user->avatar = null;
        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Avatar deleted successfully!');
    }
}
