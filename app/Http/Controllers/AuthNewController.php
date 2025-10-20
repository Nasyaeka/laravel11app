<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserNew;
use Illuminate\Support\Facades\Hash;

class AuthNewController extends Controller
{
    // Tampilkan halaman register
    public function showRegister() {
        return view('auth.register');
    }

    // Proses register
    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'nullable|string|max:10',
            'birthdate' => 'required|date',
            'email' => 'required|email|unique:users_new,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Buat user baru
        $user = UserNew::create([
            'name' => $request->name,
            'gender' => $request->gender,
            'birthdate' => $request->birthdate,
            'email' => trim($request->email),
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'cart' => json_encode([]), // inisialisasi cart kosong
        ]);

        // Login otomatis setelah register
        Auth::guard('web')->login($user);

        return redirect('/')->with('success', 'Berhasil daftar dan login!');
    }

    // Tampilkan halaman login
    public function showLogin() {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = [
            'email' => trim($request->email),
            'password' => $request->password,
        ];

        if (Auth::guard('web')->attempt($credentials)) {
            $request->session()->regenerate();

            // Ambil user yang login
            $user = Auth::guard('web')->user();

            // Restore keranjang dari database ke session
            if ($user->cart) {
                $cart = json_decode($user->cart, true);
                session(['cart' => $cart]);
            }

            return redirect('/')->with('success', 'Berhasil login!');
        }

        return back()->withErrors(['email' => 'Email atau password salah']);
    }

    // Update profil
    // Update profil
    public function updateProfile(Request $request)
    {
        $user = Auth::guard('web')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'nullable|string|max:10',
            'birthdate' => 'nullable|date',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user->name = $request->name;
        $user->gender = $request->gender;
        $user->birthdate = $request->birthdate;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->city = $request->city;
        $user->postal_code = $request->postal_code;

        if ($request->hasFile('profile_photo')) {
            // hapus file lama
            if ($user->profile_photo && \Storage::disk('public')->exists($user->profile_photo)) {
                \Storage::disk('public')->delete($user->profile_photo);
            }

            $user->profile_photo = $request->file('profile_photo')->store('profile','public');
        }

        // **Simpan perubahan**
        $user->save();

        return back()->with('success', 'Profile berhasil diperbarui!');
    }


    // Logout
    public function logout(Request $request) {
        $user = Auth::guard('web')->user();

        // Simpan cart session ke database sebelum logout
        if(session()->has('cart')) {
            $user->cart = json_encode(session('cart'));
            $user->save();
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Berhasil logout!');
    }
}
