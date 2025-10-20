<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // Tampilkan halaman profil
    public function show()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    // Update identitas (nama, gender, birthdate, phone)
    public function updateIdentity(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'nullable|in:Pria,Wanita',
            'birthdate' => 'nullable|date',
            'phone' => 'nullable|string|max:20',
        ]);

        $user->name = $request->name;
        $user->gender = $request->gender;
        $user->birthdate = $request->birthdate;
        $user->phone = $request->phone;

        $user->save();

        return back()->with('success', 'Identitas berhasil diperbarui!');
    }

    // Upload foto profil (form sidebar terpisah)
    public function updatePhoto(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'profile_photo' => 'required|image|mimes:jpg,jpeg,png,jfif|max:2048',
        ]);

        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $filename = time() . '_' . $file->getClientOriginalName();

            // Hapus foto lama jika ada
            if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                Storage::disk('public')->delete($user->profile_photo);
            }

            // Simpan file di storage/app/public/profile
            $user->profile_photo = $file->storeAs('profile', $filename, 'public');
            $user->save();
        }

        return back()->with('success', 'Foto profil berhasil diperbarui!');
    }

    // Update alamat (address, city, postal_code)
    public function updateAddress(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
        ]);

        $user->address = $request->address;
        $user->city = $request->city;
        $user->postal_code = $request->postal_code;

        $user->save();

        return back()->with('success', 'Alamat berhasil diperbarui!');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('success', 'Berhasil logout!');
    }
}
