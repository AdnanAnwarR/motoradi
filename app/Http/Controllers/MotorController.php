<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Motor;
use App\Models\Setting;
use App\Models\User;
use App\Support\Format;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MotorController extends Controller
{
    public function index(Request $request): View
    {
        $query = Motor::query()->with('bookedBy:id,name');

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('plate_number', 'like', "%{$search}%")
                    ->orWhere('chassis_number', 'like', "%{$search}%")
                    ->orWhere('engine_number', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            if (in_array($status, ['ready', 'booked', 'terjual'], true)) {
                $query->where('status', $status);
            }
        }

        if ($brand = $request->input('brand')) {
            $query->where('brand', $brand);
        }

        if ($year = $request->input('year')) {
            $query->where('year', (int) $year);
        }

        if ($maxPrice = $request->input('max_price')) {
            $numeric = (int) preg_replace('/\D/', '', (string) $maxPrice);
            if ($numeric > 0) {
                $query->where('sale_price', '<=', $numeric);
            }
        }

        // Urutkan: Ready di atas, lalu Booked, lalu Terjual
        $sort = $request->input('sort', 'status');
        match ($sort) {
            'price_asc' => $query->orderBy('sale_price', 'asc'),
            'price_desc' => $query->orderBy('sale_price', 'desc'),
            'newest' => $query->latest(),
            'year_desc' => $query->orderBy('year', 'desc'),
            default => $query->orderByRaw("CASE status WHEN 'ready' THEN 1 WHEN 'booked' THEN 2 WHEN 'terjual' THEN 3 ELSE 4 END")
                ->latest(),
        };

        $motors = $query->paginate(12)->withQueryString();

        $brands = Motor::select('brand')->distinct()->orderBy('brand')->pluck('brand');
        $years = Motor::select('year')->distinct()->orderByDesc('year')->pluck('year');

        $counts = [
            'all' => Motor::count(),
            'ready' => Motor::where('status', 'ready')->count(),
            'booked' => Motor::where('status', 'booked')->count(),
            'terjual' => Motor::where('status', 'terjual')->count(),
        ];

        $minStock = Setting::minStockThreshold();
        $isLowStock = $counts['ready'] <= $minStock;

        return view('motors.index', compact(
            'motors',
            'brands',
            'years',
            'counts',
            'minStock',
            'isLowStock'
        ));
    }

    public function show(Motor $motor): View
    {
        $motor->load([
            'bookedBy:id,name,phone',
            'createdBy:id,name',
            'transaction.sales:id,name',
            'activityLogs.user:id,name,role',
        ]);

        $user = Auth::user();
        $canManage = $user instanceof User && $user->canManage();

        return view('motors.show', compact('motor', 'canManage'));
    }

    public function create(): View
    {
        return view('motors.form', [
            'motor' => new Motor([
                'status' => 'ready',
                'has_stnk' => true,
                'has_bpkb' => true,
                'year' => (int) date('Y'),
            ]),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateMotor($request);

        $validated['plate_number'] = Format::normalizePlate($validated['plate_number']);
        $validated['chassis_number'] = strtoupper(trim($validated['chassis_number']));
        $validated['engine_number'] = strtoupper(trim($validated['engine_number']));
        $validated['has_stnk'] = $request->boolean('has_stnk');
        $validated['has_bpkb'] = $request->boolean('has_bpkb');
        $validated['has_faktur'] = $request->boolean('has_faktur');
        $validated['has_spare_key'] = $request->boolean('has_spare_key');
        $validated['created_by'] = Auth::id();
        $validated['status'] = $validated['status'] ?? 'ready';

        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')->store('motors', 'public');
        }

        $motor = Motor::create($validated);

        ActivityLog::record(
            'tambah_unit',
            "Menambahkan unit {$motor->full_name} ({$motor->plate_number}) dengan harga ".Format::rupiah($motor->sale_price).'.',
            $motor
        );

        return redirect()->route('motors.show', $motor)->with('success', 'Unit berhasil ditambahkan.');
    }

    public function edit(Motor $motor): View
    {
        return view('motors.form', [
            'motor' => $motor,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Motor $motor): RedirectResponse
    {
        $validated = $this->validateMotor($request, $motor);

        $validated['plate_number'] = Format::normalizePlate($validated['plate_number']);
        $validated['chassis_number'] = strtoupper(trim($validated['chassis_number']));
        $validated['engine_number'] = strtoupper(trim($validated['engine_number']));
        $validated['has_stnk'] = $request->boolean('has_stnk');
        $validated['has_bpkb'] = $request->boolean('has_bpkb');
        $validated['has_faktur'] = $request->boolean('has_faktur');
        $validated['has_spare_key'] = $request->boolean('has_spare_key');

        if ($request->hasFile('photo')) {
            if ($motor->photo_path && ! str_starts_with($motor->photo_path, 'http')) {
                Storage::disk('public')->delete($motor->photo_path);
            }
            $validated['photo_path'] = $request->file('photo')->store('motors', 'public');
        }

        // Jangan ubah status terjual kembali lewat edit biasa jika sudah ada transaksi
        if ($motor->transaction()->exists()) {
            $validated['status'] = 'terjual';
        } elseif (($validated['status'] ?? $motor->status) === 'ready') {
            $validated['booked_by'] = null;
            $validated['booked_at'] = null;
            $validated['booking_notes'] = null;
        }

        $oldStatus = $motor->status;
        $oldPrice = $motor->sale_price;

        $motor->update($validated);

        $details = [];
        if ($oldStatus !== $motor->status) {
            $details[] = "status {$oldStatus} → {$motor->status}";
        }
        if ($oldPrice !== $motor->sale_price) {
            $details[] = 'harga '.Format::rupiah($oldPrice).' → '.Format::rupiah($motor->sale_price);
        }
        $suffix = $details ? ' ('.implode(', ', $details).')' : '';

        ActivityLog::record(
            'ubah_unit',
            "Memperbarui data unit {$motor->full_name} ({$motor->plate_number}){$suffix}.",
            $motor
        );

        return redirect()->route('motors.show', $motor)->with('success', 'Data unit berhasil diperbarui.');
    }

    public function destroy(Motor $motor): RedirectResponse
    {
        if ($motor->transaction()->exists()) {
            return back()->with('error', 'Unit yang sudah memiliki transaksi tidak dapat dihapus.');
        }

        $name = "{$motor->full_name} ({$motor->plate_number})";
        $photoPath = $motor->photo_path;

        $motor->delete();

        if ($photoPath && ! str_starts_with($photoPath, 'http')) {
            Storage::disk('public')->delete($photoPath);
        }

        ActivityLog::record('hapus_unit', "Menghapus unit {$name} dari stok.");

        return redirect()->route('motors.index')->with('success', 'Unit berhasil dihapus.');
    }

    public function book(Request $request, Motor $motor): RedirectResponse
    {
        $request->validate([
            'booking_notes' => ['nullable', 'string', 'max:255'],
        ]);

        $user = Auth::user();

        $booked = DB::transaction(function () use ($motor, $user, $request): bool {
            $updated = Motor::where('id', $motor->id)
                ->where('status', 'ready')
                ->update([
                    'status' => 'booked',
                    'booked_by' => $user->id,
                    'booked_at' => now(),
                    'booking_notes' => $request->input('booking_notes'),
                    'updated_at' => now(),
                ]);

            return $updated === 1;
        });

        if (! $booked) {
            $fresh = $motor->fresh();
            if ($fresh && $fresh->status === 'terjual') {
                return back()->with('error', 'Unit ini sudah terjual dan tidak dapat dibooking.');
            }

            return back()->with('error', 'Unit ini baru saja dibooking sales lain.');
        }

        ActivityLog::record(
            'booking_unit',
            "Memboking unit {$motor->full_name} ({$motor->plate_number}).",
            $motor
        );

        return back()->with('success', 'Unit berhasil dibooking.');
    }

    public function cancelBooking(Motor $motor): RedirectResponse
    {
        if ($motor->status !== 'booked') {
            return back()->with('error', 'Hanya unit berstatus Booked yang bisa dibatalkan bookingnya.');
        }

        $motor->update([
            'status' => 'ready',
            'booked_by' => null,
            'booked_at' => null,
            'booking_notes' => null,
        ]);

        ActivityLog::record(
            'batal_booking',
            "Membatalkan booking unit {$motor->full_name} ({$motor->plate_number}). Status kembali Ready.",
            $motor
        );

        return back()->with('success', 'Booking dibatalkan. Status unit kembali Ready.');
    }

    private function validateMotor(Request $request, ?Motor $motor = null): array
    {
        // Normalisasi nopol sebelum validasi unique
        if ($request->filled('plate_number')) {
            $request->merge([
                'plate_number' => Format::normalizePlate((string) $request->input('plate_number')),
                'chassis_number' => strtoupper(trim((string) $request->input('chassis_number'))),
                'engine_number' => strtoupper(trim((string) $request->input('engine_number'))),
            ]);
        }

        $rules = [
            'brand' => ['required', 'string', 'max:60'],
            'model' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer', 'min:1990', 'max:'.((int) date('Y') + 1)],
            'color' => ['required', 'string', 'max:40'],
            'plate_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('motors', 'plate_number')->ignore($motor?->id),
            ],
            'chassis_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('motors', 'chassis_number')->ignore($motor?->id),
            ],
            'engine_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('motors', 'engine_number')->ignore($motor?->id),
            ],
            'mileage' => ['nullable', 'integer', 'min:0'],
            'tax_expiry_date' => ['nullable', 'date'],
            'condition_notes' => ['nullable', 'string', 'max:2000'],
            'purchase_price' => ['required', 'integer', 'min:0'],
            'repair_cost' => ['nullable', 'integer', 'min:0'],
            'sale_price' => ['required', 'integer', 'min:1'],
            'status' => ['nullable', Rule::in(['ready', 'booked', 'terjual'])],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ];

        $messages = [
            'brand.required' => 'Merek wajib diisi.',
            'model.required' => 'Tipe / model wajib diisi.',
            'year.required' => 'Tahun wajib diisi.',
            'year.min' => 'Tahun minimal 1990.',
            'color.required' => 'Warna wajib diisi.',
            'plate_number.required' => 'Nomor polisi wajib diisi.',
            'plate_number.unique' => 'Nomor polisi sudah terdaftar.',
            'chassis_number.required' => 'Nomor rangka wajib diisi.',
            'chassis_number.unique' => 'Nomor rangka sudah terdaftar.',
            'engine_number.required' => 'Nomor mesin wajib diisi.',
            'engine_number.unique' => 'Nomor mesin sudah terdaftar.',
            'purchase_price.required' => 'Harga beli wajib diisi.',
            'sale_price.required' => 'Harga jual wajib diisi.',
            'sale_price.min' => 'Harga jual harus lebih dari 0.',
            'photo.image' => 'File foto harus berupa gambar.',
            'photo.mimes' => 'Format foto yang didukung: JPG, JPEG, PNG, WebP.',
            'photo.max' => 'Ukuran foto maksimal 3 MB.',
        ];

        $data = $request->validate($rules, $messages);
        $data['repair_cost'] = (int) ($data['repair_cost'] ?? 0);

        return $data;
    }
}
