<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginUserRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthUserController extends Controller
{
    public function showScreen(string $screen = 'welcome')
    {
        $allowed = ['welcome', 'signup', 'signin', 'reset', 'splash'];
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
        'phone' => null,
        'role' => 'customer',
        'is_active' => 1,
        'otp_code' => null,
    ]);

    return redirect()
        ->route('auth.screen', ['screen' => 'signin'])
        ->with('status', 'Pendaftaran berhasil! Silakan login menggunakan akun Anda.');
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

    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()
        ->route('auth.screen', ['screen' => 'signin'])
        ->with('status', 'Verifikasi berhasil. Silakan login menggunakan akun Anda.');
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
        return back()->withErrors([
            'email' => 'Email atau password salah.'
        ])->withInput();
    }

    $lockedPrefix = (string) config('moods_user.locked_password_prefix', 'LOCKED_');

    if ((int) $user->is_active !== 1 || str_starts_with((string) $user->password, $lockedPrefix)) {
        return back()->withErrors([
            'email' => 'Akun belum aktif atau tidak dapat digunakan untuk login.'
        ])->withInput();
    }

    $companyDomain = strtolower((string) config('moods_user.admin_company_domain', '@moodstation_cafe.com'));
    $internalRoles = (array) config('moods_user.internal_roles', ['admin', 'kasir']);

    if (in_array($user->role, $internalRoles, true) && !str_ends_with($email, $companyDomain)) {
        return back()->withErrors([
            'email' => "Login admin/kasir wajib memakai email company ({$companyDomain})."
        ])->withInput();
    }

    if (!Hash::check($credentials['password'], $user->password)) {
        return back()->withErrors([
            'password' => 'Email atau password salah.'
        ])->withInput();
    }

    Auth::login($user);

    $request->session()->regenerate();

    if (in_array($user->role, $internalRoles, true)) {
        return redirect()->route('admin.internal');
    }

    return redirect()->route('customer.home');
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
    $internalRoles = (array) config('moods_user.internal_roles', ['admin', 'kasir']);

    if (!$user || !in_array($user->role, $internalRoles, true) || (int) $user->is_active !== 1) {
        abort(403, 'Akses ditolak: akun Anda tidak diizinkan mengakses web internal admin.');
    }

    return view('admin.dashboard', compact('user'));
}

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.screen', ['screen' => 'welcome']);
    }
}