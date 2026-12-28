<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::where('username', trim($credentials['username']))->first();

        if ($user && ! $user->is_active) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Akun Anda sedang dinonaktifkan. Hubungi pemilik showroom.']);
        }

        $remember = $request->boolean('remember');

        if (! Auth::attempt([
            'username' => trim($credentials['username']),
            'password' => $credentials['password'],
            'is_active' => true,
        ], $remember)) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Username atau password salah.']);
        }

        $request->session()->regenerate();

        $user = Auth::user();
        if (! $user instanceof User) {
            return redirect()->route('login');
        }

        ActivityLog::record(
            'login',
            $user->name.' ('.$user->role_label.') masuk ke sistem.',
            $user
        );

        return $this->redirectByRole($user);
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if ($user) {
            ActivityLog::record('logout', $user->name.' keluar dari sistem.', $user);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem.');
    }

    private function redirectByRole(User $user): RedirectResponse
    {
        if ($user->canManage()) {
            return redirect()->intended(route('dashboard'));
        }

        return redirect()->intended(route('motors.index'));
    }
}
