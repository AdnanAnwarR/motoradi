<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = [
            'showroom_name' => Setting::getValue('showroom_name', 'Adi Motor'),
            'showroom_address' => Setting::getValue('showroom_address', 'Lamper Tengah, Semarang Selatan, Kota Semarang'),
            'showroom_phone' => Setting::getValue('showroom_phone', '0812-2800-4455'),
            'min_stock_threshold' => Setting::minStockThreshold(),
        ];

        $users = User::orderByRaw("CASE role WHEN 'pemilik' THEN 1 WHEN 'admin' THEN 2 ELSE 3 END")
            ->orderBy('name')
            ->get();

        return view('settings.index', compact('settings', 'users'));
    }

    public function updateGeneral(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'showroom_name' => ['required', 'string', 'max:100'],
            'showroom_address' => ['required', 'string', 'max:255'],
            'showroom_phone' => ['required', 'string', 'max:30'],
            'min_stock_threshold' => ['required', 'integer', 'min:0', 'max:100'],
        ], [
            'showroom_name.required' => 'Nama showroom wajib diisi.',
            'min_stock_threshold.required' => 'Batas stok minimum wajib diisi.',
            'min_stock_threshold.integer' => 'Batas stok minimum harus berupa angka.',
        ]);

        Setting::setValue('showroom_name', $validated['showroom_name'], 'Nama Showroom');
        Setting::setValue('showroom_address', $validated['showroom_address'], 'Alamat Showroom');
        Setting::setValue('showroom_phone', $validated['showroom_phone'], 'No. Telepon Showroom');
        Setting::setValue('min_stock_threshold', (string) $validated['min_stock_threshold'], 'Batas Stok Minimum');

        ActivityLog::record(
            'ubah_pengaturan',
            "Memperbarui pengaturan showroom (batas stok minimum: {$validated['min_stock_threshold']} unit)."
        );

        return back()->with('success', 'Pengaturan showroom berhasil disimpan.');
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')],
            'phone' => ['nullable', 'string', 'max:25'],
            'role' => ['required', Rule::in(['pemilik', 'admin', 'sales'])],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, garis bawah, atau strip.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'username' => strtolower($validated['username']),
            'email' => strtolower($validated['username']).'@adimotor.id',
            'phone' => $validated['phone'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        ActivityLog::record(
            'tambah_pengguna',
            "Menambahkan pengguna baru {$user->name} ({$user->role_label}).",
            $user
        );

        return back()->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function toggleUser(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $user->update(['is_active' => ! $user->is_active]);
        $statusText = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        ActivityLog::record(
            'ubah_pengguna',
            "Akun {$user->name} {$statusText}.",
            $user
        );

        return back()->with('success', "Akun {$user->name} berhasil {$statusText}.");
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'new_password' => ['required', 'string', 'min:6'],
        ], [
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.min' => 'Password minimal 6 karakter.',
        ]);

        $user->update(['password' => Hash::make($validated['new_password'])]);

        ActivityLog::record(
            'ubah_pengguna',
            "Mengatur ulang password untuk {$user->name}.",
            $user
        );

        return back()->with('success', "Password {$user->name} berhasil diperbarui.");
    }
}
