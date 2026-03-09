<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    private function getUser($id = null)
    {
        if ($id) {
            return \App\Models\User::with('profile')->findOrFail($id);
        }
        return Auth::user()->load('profile');
    }

    public function index($id = null)
    {
        $user = $this->getUser($id);
        return view('user.profile', compact('user'));
    }

    public function update(Request $request, $id = null)
    {
        $user = $this->getUser($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:1000',
            'categories' => 'nullable|array',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Update User Name (Synced)
        $user->name = $request->name;
        $user->save();
        // REQUIREMENT: "Nama User" in profile_users.
        // Let's update both for now to avoid breaking other parts, or just sync.
        $user->name = $request->name;
        $user->save();

        // Update/Create Profile Data
        // Use updateOrCreate or similar logic
        $profile = $user->profile()->firstOrNew([]);

        $profile->nama_user = $request->name; // Syncing name
        $profile->handphone = $request->phone;
        $profile->deskripsi_user = $request->bio;
        $profile->bidang = $request->categories;

        if ($request->hasFile('foto_profil')) {
            // Delete old photo if exists
            if ($profile->foto_profil_user && file_exists(public_path('uploads/profile_photos/' . $profile->foto_profil_user))) {
                unlink(public_path('uploads/profile_photos/' . $profile->foto_profil_user));
            }

            $file = $request->file('foto_profil');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/profile_photos'), $filename);
            $profile->foto_profil_user = $filename;
        }

        $user->profile()->save($profile);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function showPublic($id)
    {
        $user = \App\Models\User::findOrFail($id);
        return view('user.show-public', compact('user'));
    }
}
