<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Display the login view.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     *
     * @throws ValidationException
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $this->ensureIsNotRateLimited($request);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            RateLimiter::hit($this->throttleKey($request), 60);

            throw ValidationException::withMessages([
                'email' => 'Kombinasi email dan password yang Anda masukkan tidak sesuai.',
            ]);
        }

        RateLimiter::clear($this->throttleKey($request));

        $request->session()->regenerate();

        /** @var User $user */
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang kembali, Administrator '.$user->name.'!');
        }

        return redirect()->intended(route('mahasiswa.dashboard'))
            ->with('success', 'Selamat datang kembali, '.$user->name.'!');
    }

    /**
     * Display the registration view.
     */
    public function showRegisterForm(): View
    {
        $activePeriod = AcademicPeriod::active()->first();

        return view('auth.register', compact('activePeriod'));
    }

    /**
     * Handle an incoming registration request.
     */
    public function register(Request $request): RedirectResponse
    {
        $activePeriod = AcademicPeriod::active()->first();
        if (AcademicPeriod::exists() && (! $activePeriod || ! $activePeriod->isRegistrationOpen())) {
            $msg = ($activePeriod && $activePeriod->registration_status === 'upcoming')
                ? 'Pendaftaran mahasiswa internasional belum dibuka. Pendaftaran dibuka pada '.($activePeriod->start_date ? $activePeriod->start_date->translatedFormat('d F Y') : '-').'.'
                : 'Mohon maaf, pendaftaran mahasiswa internasional untuk periode ini telah resmi ditutup.';

            return back()->withInput()->with('error', $msg);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Password::defaults()],
            'terms' => ['accepted'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain atau login.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'terms.accepted' => 'Anda harus menyetujui syarat dan ketentuan pendaftaran.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'mahasiswa',
        ]);

        Auth::login($user);

        // If scholarship was specified during registration, associate it with the draft application
        $scholarshipId = $request->input('scholarship_id');
        $scholarshipSlug = $request->input('scholarship');
        $scholarship = null;

        if ($scholarshipId) {
            $scholarship = \App\Models\Scholarship::where('id', $scholarshipId)->where('is_active', true)->first();
        } elseif ($scholarshipSlug) {
            $scholarship = \App\Models\Scholarship::where('slug', $scholarshipSlug)->where('is_active', true)->first();
        }

        if ($scholarship) {
            \App\Models\Application::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'application_number' => 'UINSSC-'.date('Y').'-'.str_pad((string) $user->id, 4, '0', STR_PAD_LEFT),
                    'full_name' => $user->name,
                    'status' => 'draft',
                    'academic_period_id' => $activePeriod?->id,
                    'scholarship_id' => $scholarship->id,
                    'scholarship_status' => 'proposed',
                ]
            );
        }

        $request->session()->regenerate();

        return redirect()->route('mahasiswa.dashboard')
            ->with('success', 'Akun pendaftaran berhasil dibuat! Selamat datang di Sistem Pendaftaran Mahasiswa Internasional.');
    }

    /**
     * Destroy an authenticated session.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil keluar dari akun.');
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    protected function ensureIsNotRateLimited(Request $request): void
    {
        $key = $this->throttleKey($request);

        if (! RateLimiter::tooManyAttempts($key, 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($key);

        throw ValidationException::withMessages([
            'email' => 'Terlalu banyak percobaan masuk yang gagal. Silakan coba lagi dalam '.$seconds.' detik.',
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    protected function throttleKey(Request $request): string
    {
        return Str::transliterate(Str::lower($request->input('email')).'|'.$request->ip());
    }
}
