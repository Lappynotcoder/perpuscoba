<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash, Log};
use App\Models\User;

class AuthController extends Controller {
    public function showLogin() { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }

    public function login(Request $request) {
        try {
            $credentials = $request->validate([
                'name'     => ['required', 'string'],
                'password' => ['required'],
            ]);

            if (Auth::attempt($credentials)) {
                $request->session()->regenerate();
                // Pastikan baris di bawah ini diakhiri ; bukan :
                return redirect()->intended(route('dashboard')); 
            }

            // Gunakan pesan sesuai panduan UI (Danger untuk Gagal) 
            return back()->withErrors(['error' => 'Gagal: Nama atau Password Salah']);

        } catch (\Exception $e) {
            // Tangkap error tak terduga dengan jaring pengaman try-catch
            return back()->withErrors(['error' => 'Sistem sedang sibuk.']);
        }
    }

    public function register(Request $request) {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users',
                'password' => 'required|confirmed|min:6'
            ]);

            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            return redirect()->route('login')->with('success', 'Berhasil: Admin didaftarkan!');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Gagal pendaftaran.']);
        }
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}