<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Mitra;
use App\Models\BidangUsaha;
use App\Models\ProfileMitra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules;

class MitraAuthController extends Controller
{
    public function login()
    {
        return view('mitralogin.login');
    }

    public function register()
    {
        $bidangUsaha = BidangUsaha::all();
        return view('mitralogin.register', compact('bidangUsaha'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . Mitra::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'bidang_usaha' => ['required', 'array', 'min:1'],
            'bidang_usaha.*' => ['exists:bidang_usaha,id'],
        ]);

        $mitra = Mitra::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password, // Mutator handles hashing
            'status' => 'pending',
        ]);

        $mitra->bidangUsaha()->attach($request->bidang_usaha);

        // Auto-create a ProfileMitra record so bidang usaha and other profile fields
        // are immediately available on the profile page after registration.
        ProfileMitra::create([
            'mitra_id' => $mitra->id,
            'nama_mitra' => $request->name,
        ]);

        return redirect()->route('mitra.login')->with('status', 'Registrasi berhasil! Silakan tunggu persetujuan admin.');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('mitra')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('mitra.dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        // Debugging
        \Illuminate\Support\Facades\Log::info('Mitra Logout called');

        Auth::guard('mitra')->logout();

        // This clears the entire session for all guards, which is safer for debugging "stuck" sessions
        $request->session()->flush();

        $request->session()->regenerateToken();

        return redirect()->route('beranda')
            ->withHeaders([
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0',
            ]);
    }
}
