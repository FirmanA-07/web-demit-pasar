<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Validasi Input Form (Perbaikan: Memastikan tidak ada salah ketik tanda titik dua pada max)
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:warga,pedagang'],
            'pasar' => ['nullable', 'required_if:role,pedagang', 'string'],
        ]);

        // 2. Buat Data User Baru ke Database
        // Tambahkan query() agar VS Code Intelephense tidak memberikan garis merah palsu
        $user = User::query()->create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'pasar' => $request->pasar,
        ]);

        event(new Registered($user));

        Auth::login($user);

        // 3. Pengalihan Halaman Otomatis Berdasarkan Peran Baru
        if ($user->role === 'pedagang') {
            return redirect()->route('pedagang.input');
        }

        return redirect()->route('dashboard');
    }
}
