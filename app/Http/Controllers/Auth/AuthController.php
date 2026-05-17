<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\{User, SellerBalance};
use App\Services\EmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) return $this->redirectByRole();
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();
            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors(['email' => 'Akun Anda dinonaktifkan.']);
            }
            return $this->redirectByRole();
        }
        return back()->withErrors(['email' => 'Email atau password salah.'])->withInput($request->only('email'));
    }

    /**
     * Show register form.
     * Username dari ?username=xxx (kalau dari hero form di home)
     * akan diteruskan ke view sebagai prefill.
     */
    public function showRegister(Request $request)
    {
        if (Auth::check()) return $this->redirectByRole();

        $prefilledUsername = $request->query('username', '');
        // sanitize prefilled username (alphanumeric + dash + underscore only)
        $prefilledUsername = preg_replace('/[^a-z0-9._-]/i', '', strtolower($prefilledUsername));
        $prefilledUsername = substr($prefilledUsername, 0, 30);

        return view('auth.register', compact('prefilledUsername'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'username' => [
                'nullable','string','min:3','max:30',
                'regex:/^[a-z0-9._-]+$/i',
                'unique:users,username',
            ],
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'phone'    => 'nullable|string|max:20',
            'agree'    => 'accepted',
        ], [
            'username.regex'  => 'Username hanya boleh berisi huruf, angka, titik, garis bawah, atau strip.',
            'username.unique' => 'Username sudah dipakai. Silakan pilih yang lain.',
            'username.min'    => 'Username minimal 3 karakter.',
            'agree.accepted'  => 'Anda harus menyetujui syarat & ketentuan.',
        ]);

        // Username: pakai dari input kalau diisi, fallback ke auto-generate dari name
        $username = $request->filled('username')
            ? strtolower($request->username)
            : User::generateUsername($request->name);

        $user = User::create([
            'name'          => strip_tags($request->name),
            'username'      => $username,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'role'          => 'seller', // semua user defaultnya bisa buka lapak
            'phone'         => $request->phone,
            'store_name'    => strip_tags($request->name) . "'s Lapak",
            'is_active'     => true,
            'store_is_open' => true,
        ]);

        SellerBalance::firstOrCreate(['user_id' => $user->id]);

        try {
            app(EmailService::class)->sendWelcome($user->name, $user->email);
        } catch (\Throwable $e) {
            \Log::error('Welcome email error: '.$e->getMessage());
        }

        Auth::login($user);
        $request->session()->regenerate();
        return redirect($this->getRedirectUrl($user))->with('success', 'Registrasi berhasil! Selamat datang di LapakDigital.');
    }

    /**
     * AJAX endpoint: cek apakah username masih tersedia.
     * Dipanggil dari hero form (homepage) dan register page secara real-time.
     *
     * GET /api/check-username?username=xxx
     * Response: {"available":true|false, "suggested":"xxx2"}
     */
    public function checkUsername(Request $request)
    {
        $raw = strtolower(trim((string) $request->query('username', '')));
        $clean = preg_replace('/[^a-z0-9._-]/', '', $raw);

        if (strlen($clean) < 3) {
            return response()->json([
                'available' => false,
                'message'   => 'Username minimal 3 karakter.',
            ]);
        }
        if (strlen($clean) > 30) {
            return response()->json([
                'available' => false,
                'message'   => 'Username maksimal 30 karakter.',
            ]);
        }

        // Cek reserved usernames (yang udah dipakai sistem)
        $reserved = ['admin','administrator','api','dashboard','toko','login','daftar','masuk','keluar','checkout','payment','download','help','support','about','contact'];
        if (in_array($clean, $reserved)) {
            return response()->json([
                'available' => false,
                'message'   => 'Username ini direservasi sistem.',
            ]);
        }

        $exists = User::where('username', $clean)->exists();

        if (!$exists) {
            return response()->json(['available' => true, 'username' => $clean]);
        }

        // Cari suggestion
        $suggested = $clean;
        $i = 1;
        while (User::where('username', $suggested)->exists() && $i < 100) {
            $suggested = $clean . $i;
            $i++;
        }

        return response()->json([
            'available' => false,
            'message'   => 'Username sudah dipakai.',
            'suggested' => $suggested,
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Berhasil keluar.');
    }

    private function redirectByRole()
    {
        return redirect($this->getRedirectUrl(Auth::user()));
    }

    private function getRedirectUrl(User $user): string
    {
        return match ($user->role) {
            'admin' => route('admin.dashboard'),
            default => route('dashboard.index'),
        };
    }
}
