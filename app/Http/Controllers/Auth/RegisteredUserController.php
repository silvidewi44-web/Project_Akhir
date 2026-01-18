<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Tampilkan halaman formulir register.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Proses data pendaftaran.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi Input
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', 'min:8'], // password_confirmation wajib ada di form
            'phone' => ['required', 'numeric', 'min_digits:10'], // Tambahan biar lengkap
            'address' => ['required', 'string', 'max:500'],      // Tambahan biar lengkap
        ]);

        // 2. Simpan User Baru ke Database
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'role' => 'customer', // Pastikan role-nya 'customer' bukan admin
        ]);

        // 3. Trigger Event (Opsional, bawaan Laravel)
        event(new Registered($user));

        // 4. Langsung Login otomatis setelah daftar
        Auth::login($user);

        // 5. Redirect ke Home
        return redirect(route('home'))->with('success', 'Selamat datang! Akun berhasil dibuat.');
    }
}