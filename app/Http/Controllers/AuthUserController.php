<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginUserRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;

class AuthUserController extends Controller
{
    public function showScreen(string $screen = 'welcome')
    {
        $allowed = ['welcome', 'signup', 'signin', 'phone', 'otp', 'reset', 'splash'];
        $viewName = in_array($screen, $allowed, true) ? $screen : 'welcome';

        return view("auth.{$viewName}");
    }

    public function register(RegisterUserRequest $request)
    {
        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'password' => Hash::make($data['password']),
            'phone' => $data['phone'] ?? null,
            'role' => $data['role'],
            'is_active' => 0,
            'otp_code' => null,
        ]);

        Auth::login($user);

        return redirect()->route('auth.screen', ['screen' => 'phone']);
    }

    public function sendWhatsAppLink(Request $request)
    {
        $request->validate([
            'phone' => ['required', 'string', 'max:25'],
        ]);

        $phone = preg_replace('/\D+/', '', (string) $request->input('phone'));
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        } elseif (!str_starts_with($phone, '62')) {
            $phone = '62' . $phone;
        }

        $user = $request->user();
        if ($user) {
            $user->update(['phone' => $phone]);
            $link = URL::temporarySignedRoute(
                'auth.whatsapp.verify',
                now()->addMinutes(30),
                ['user' => $user->id]
            );
        } else {
            $link = route('auth.screen', ['screen' => 'splash']);
        }

        $text = urlencode("Halo Moods Station, berikut link verifikasi Anda:\n{$link}");

        return redirect()->away("https://wa.me/{$phone}?text={$text}");
    }

    public function verifyWhatsAppLink(Request $request, User $user)
    {
        $user->update(['is_active' => 1]);
        Auth::login($user);

        return redirect()
            ->route('auth.screen', ['screen' => 'splash'])
            ->with('status', 'Verifikasi melalui link WhatsApp berhasil.');
    }

    public function sendResetCode(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        return back()->with('status', 'Link/kode atur ulang kata sandi telah dikirim ke email Anda.');
    }

    public function login(LoginUserRequest $request)
    {
        $credentials = $request->validated();
        $email = strtolower($credentials['email']);
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
        }

        $lockedPrefix = (string) config('moods_user.locked_password_prefix', 'LOCKED_');
        if ((int) $user->is_active !== 1 || str_starts_with((string) $user->password, $lockedPrefix)) {
            return back()->withErrors([
                'email' => 'Email company dikunci dan tidak dapat digunakan untuk login.',
            ]);
        }

        $companyDomain = strtolower((string) config('moods_user.admin_company_domain', '@moodstation_cafe.com'));
        if ($user->role === 'admin' && !str_ends_with($email, $companyDomain)) {
            return back()->withErrors([
                'email' => "Login admin wajib memakai email company ({$companyDomain}).",
            ]);
        }

        if (!Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors(['password' => 'Email atau password salah.'])->withInput();
        }

        Auth::login($user);

        return redirect()->route('auth.screen', ['screen' => 'splash']);
    }

    public function customerArea(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return redirect()->route('auth.screen', ['screen' => 'signin']);
        }

        return view('users.customer_external', compact('user'));
    }

    public function internalAdminArea(Request $request)
    {
        $user = $request->user();
        if (!$user || $user->role !== 'admin' || (int) $user->is_active !== 1) {
            abort(403, 'Akses ditolak: customer tidak diizinkan mengakses web internal admin.');
        }

        $users = User::select('id', 'name', 'email', 'phone', 'role', 'is_active', 'created_at')
            ->orderByDesc('id')
            ->get();

        $selectedUser = $request->query('user_id')
            ? User::select('id', 'name', 'email', 'phone', 'role', 'is_active', 'created_at')
                ->find((int) $request->query('user_id'))
            : null;

        return view('users.admin_internal', compact('user', 'users', 'selectedUser'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.screen', ['screen' => 'welcome']);
    }
}