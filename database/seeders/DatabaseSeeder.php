<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Motor;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Pengaturan default showroom
        Setting::setValue('showroom_name', 'Adi Motor', 'Nama Showroom');
        Setting::setValue('showroom_address', 'Lamper Tengah, Semarang Selatan, Kota Semarang', 'Alamat Showroom');
        Setting::setValue('showroom_phone', '0812-2800-4455', 'No. Telepon Showroom');
        Setting::setValue('min_stock_threshold', '3', 'Batas Stok Minimum');

        // Pengguna
        $admin = User::create([
            'name' => 'Adi Wijaya',
            'username' => 'admin',
            'email' => 'admin@adimotor.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '081228004455',
            'is_active' => true,
        ]);

        $pemilik = $admin;

        $budi = User::create([
            'name' => 'Budi Prasetyo',
            'username' => 'budi',
            'email' => 'budi@adimotor.id',
            'password' => Hash::make('sales123'),
            'role' => 'sales',
            'phone' => '085640223344',
            'is_active' => true,
        ]);

        $dina = User::create([
            'name' => 'Dina Marlina',
            'username' => 'dina',
            'email' => 'dina@adimotor.id',
            'password' => Hash::make('sales123'),
            'role' => 'sales',
            'phone' => '087731556677',
            'is_active' => true,
        ]);

        $now = Carbon::now();

        // Data Motor (Ready, Booked, Terjual)
        $motorsData = [
            // READY (6 unit)
            [
                'brand' => 'Honda',
                'model' => 'Vario 125 CBS-ISS',
                'year' => 2022,
                'color' => 'Hitam Doff',
                'plate_number' => 'H 4321 XX',
                'chassis_number' => 'MH1JM5118NK102341',
                'engine_number' => 'JM51E1102341',
                'mileage' => 14200,
                'has_stnk' => true,
                'has_bpkb' => true,
                'has_faktur' => true,
                'has_spare_key' => true,
                'tax_expiry_date' => $now->copy()->addMonths(7)->toDateString(),
                'condition_notes' => 'Body mulus terawat, ban depan belakang tebal, servis rutin bengkel resmi.',
                'purchase_price' => 13200000,
                'repair_cost' => 450000,
                'sale_price' => 15500000,
                'status' => 'ready',
                'created_by' => $admin->id,
            ],
            [
                'brand' => 'Yamaha',
                'model' => 'NMAX 155 Connected',
                'year' => 2023,
                'color' => 'Abu-abu Metallic',
                'plate_number' => 'H 2890 AB',
                'chassis_number' => 'MH3SG5620PK208811',
                'engine_number' => 'G3M7E0208811',
                'mileage' => 9800,
                'has_stnk' => true,
                'has_bpkb' => true,
                'has_faktur' => true,
                'has_spare_key' => true,
                'tax_expiry_date' => $now->copy()->addMonths(9)->toDateString(),
                'condition_notes' => 'Tangan pertama dari baru, mesin halus, kelistrikan normal semua.',
                'purchase_price' => 25500000,
                'repair_cost' => 600000,
                'sale_price' => 28900000,
                'status' => 'ready',
                'created_by' => $admin->id,
            ],
            [
                'brand' => 'Honda',
                'model' => 'BeAT Deluxe',
                'year' => 2021,
                'color' => 'Biru Doff',
                'plate_number' => 'H 6112 CD',
                'chassis_number' => 'MH1JM9112MK441022',
                'engine_number' => 'JM91E2441022',
                'mileage' => 18500,
                'has_stnk' => true,
                'has_bpkb' => true,
                'has_faktur' => true,
                'has_spare_key' => false,
                'tax_expiry_date' => $now->copy()->addMonths(4)->toDateString(),
                'condition_notes' => 'Irit bahan bakar, cocok untuk harian. Ganti oli dan CVT baru dibersihkan.',
                'purchase_price' => 11800000,
                'repair_cost' => 350000,
                'sale_price' => 13900000,
                'status' => 'ready',
                'created_by' => $admin->id,
            ],
            [
                'brand' => 'Honda',
                'model' => 'PCX 160 ABS',
                'year' => 2022,
                'color' => 'Putih Pearl',
                'plate_number' => 'H 3745 EF',
                'chassis_number' => 'MH1KF5115NK305988',
                'engine_number' => 'KF51E1305988',
                'mileage' => 16000,
                'has_stnk' => true,
                'has_bpkb' => true,
                'has_faktur' => true,
                'has_spare_key' => true,
                'tax_expiry_date' => $now->copy()->addMonths(5)->toDateString(),
                'condition_notes' => 'Siap pakai jarak jauh, rem ABS normal, jok mulus tanpa sobek.',
                'purchase_price' => 24200000,
                'repair_cost' => 500000,
                'sale_price' => 27500000,
                'status' => 'ready',
                'created_by' => $pemilik->id,
            ],
            [
                'brand' => 'Yamaha',
                'model' => 'Aerox 155 Cybercity',
                'year' => 2023,
                'color' => 'Hitam Merah',
                'plate_number' => 'H 5509 GH',
                'chassis_number' => 'MH3SG6410PK119402',
                'engine_number' => 'G3P1E0119402',
                'mileage' => 7600,
                'has_stnk' => true,
                'has_bpkb' => true,
                'has_faktur' => true,
                'has_spare_key' => true,
                'tax_expiry_date' => $now->copy()->addMonths(10)->toDateString(),
                'condition_notes' => 'Kondisi seperti baru, kilometer rendah, pajak panjang.',
                'purchase_price' => 22800000,
                'repair_cost' => 300000,
                'sale_price' => 25900000,
                'status' => 'ready',
                'created_by' => $admin->id,
            ],
            [
                'brand' => 'Honda',
                'model' => 'Scoopy Prestige',
                'year' => 2022,
                'color' => 'Krem',
                'plate_number' => 'H 4981 JK',
                'chassis_number' => 'MH1JM0117NK512099',
                'engine_number' => 'JM01E1512099',
                'mileage' => 11900,
                'has_stnk' => true,
                'has_bpkb' => true,
                'has_faktur' => false,
                'has_spare_key' => true,
                'tax_expiry_date' => $now->copy()->addMonths(3)->toDateString(),
                'condition_notes' => 'Smart key berfungsi baik, cat orisinal, velg mulus.',
                'purchase_price' => 16500000,
                'repair_cost' => 350000,
                'sale_price' => 18800000,
                'status' => 'ready',
                'created_by' => $admin->id,
            ],
            // BOOKED (2 unit)
            [
                'brand' => 'Yamaha',
                'model' => 'Fazzio Neo Hybrid',
                'year' => 2023,
                'color' => 'Tosca',
                'plate_number' => 'H 6240 LM',
                'chassis_number' => 'MH3SG7510PK009812',
                'engine_number' => 'G3R2E0009812',
                'mileage' => 6400,
                'has_stnk' => true,
                'has_bpkb' => true,
                'has_faktur' => true,
                'has_spare_key' => true,
                'tax_expiry_date' => $now->copy()->addMonths(8)->toDateString(),
                'condition_notes' => 'Unit mulus, sudah dicek pembeli dari Banyumanik.',
                'purchase_price' => 16800000,
                'repair_cost' => 250000,
                'sale_price' => 19200000,
                'status' => 'booked',
                'booked_by' => $budi->id,
                'booked_at' => $now->copy()->subHours(5),
                'booking_notes' => 'Pembeli ambil besok pagi, rencana tunai.',
                'created_by' => $admin->id,
            ],
            [
                'brand' => 'Suzuki',
                'model' => 'Satria F150 FI',
                'year' => 2020,
                'color' => 'Hitam Biru',
                'plate_number' => 'H 3188 NP',
                'chassis_number' => 'MH8DL11AZLJ402190',
                'engine_number' => 'CGA1ID402190',
                'mileage' => 22400,
                'has_stnk' => true,
                'has_bpkb' => true,
                'has_faktur' => true,
                'has_spare_key' => false,
                'tax_expiry_date' => $now->copy()->addMonths(2)->toDateString(),
                'condition_notes' => 'Mesin standar, suara halus, rantai dan gir baru.',
                'purchase_price' => 14200000,
                'repair_cost' => 650000,
                'sale_price' => 16900000,
                'status' => 'booked',
                'booked_by' => $dina->id,
                'booked_at' => $now->copy()->subDay(),
                'booking_notes' => 'Menunggu kelengkapan berkas KTP/KK untuk pengajuan kredit.',
                'created_by' => $admin->id,
            ],
        ];

        foreach ($motorsData as $data) {
            Motor::create($data);
        }

        // TERJUAL (5 unit) beserta transaksi across months
        $soldData = [
            [
                'motor' => [
                    'brand' => 'Honda',
                    'model' => 'Vario 160 CBS',
                    'year' => 2022,
                    'color' => 'Merah Doff',
                    'plate_number' => 'H 4410 QR',
                    'chassis_number' => 'MH1KF0119NK220144',
                    'engine_number' => 'KF01E1220144',
                    'mileage' => 12100,
                    'has_stnk' => true,
                    'has_bpkb' => true,
                    'has_faktur' => true,
                    'has_spare_key' => true,
                    'tax_expiry_date' => $now->copy()->addMonths(6)->toDateString(),
                    'condition_notes' => 'Kondisi terawat.',
                    'purchase_price' => 19500000,
                    'repair_cost' => 400000,
                    'sale_price' => 22500000,
                    'status' => 'terjual',
                    'created_by' => $admin->id,
                ],
                'tx' => [
                    'sales_id' => $budi->id,
                    'buyer_name' => 'Agus Setiawan',
                    'buyer_ktp' => '3374011205890001',
                    'buyer_kk' => '3374010401150002',
                    'buyer_phone' => '081234567890',
                    'buyer_address' => 'Jl. Majapahit No. 112, Pedurungan, Semarang',
                    'payment_method' => 'tunai',
                    'dp_amount' => 0,
                    'date' => $now->copy()->subDays(3),
                    'notes' => 'Lunas transfer BCA.',
                ],
            ],
            [
                'motor' => [
                    'brand' => 'Yamaha',
                    'model' => 'Lexi 125 S',
                    'year' => 2021,
                    'color' => 'Hitam Matte',
                    'plate_number' => 'H 5120 ST',
                    'chassis_number' => 'MH3SEF510MK113405',
                    'engine_number' => 'E31XE0113405',
                    'mileage' => 19500,
                    'has_stnk' => true,
                    'has_bpkb' => true,
                    'has_faktur' => true,
                    'has_spare_key' => true,
                    'tax_expiry_date' => $now->copy()->addMonths(5)->toDateString(),
                    'condition_notes' => 'Ban belakang baru diganti.',
                    'purchase_price' => 14000000,
                    'repair_cost' => 500000,
                    'sale_price' => 16800000,
                    'status' => 'terjual',
                    'created_by' => $admin->id,
                ],
                'tx' => [
                    'sales_id' => $budi->id,
                    'buyer_name' => 'Sri Rahayu',
                    'buyer_ktp' => '3374025507920003',
                    'buyer_kk' => '3374021108180004',
                    'buyer_phone' => '085712349876',
                    'buyer_address' => 'Jl. Lamper Tengah Raya No. 45, Semarang Selatan',
                    'payment_method' => 'kredit',
                    'dp_amount' => 4500000,
                    'date' => $now->copy()->subDays(9),
                    'notes' => 'Tenor 24 bulan.',
                ],
            ],
            [
                'motor' => [
                    'brand' => 'Honda',
                    'model' => 'BeAT Street',
                    'year' => 2022,
                    'color' => 'Silver',
                    'plate_number' => 'H 2731 UV',
                    'chassis_number' => 'MH1JM9212NK310887',
                    'engine_number' => 'JM92E1310887',
                    'mileage' => 13400,
                    'has_stnk' => true,
                    'has_bpkb' => true,
                    'has_faktur' => true,
                    'has_spare_key' => false,
                    'tax_expiry_date' => $now->copy()->addMonths(8)->toDateString(),
                    'condition_notes' => 'Normal siap pakai.',
                    'purchase_price' => 12600000,
                    'repair_cost' => 300000,
                    'sale_price' => 14900000,
                    'status' => 'terjual',
                    'created_by' => $admin->id,
                ],
                'tx' => [
                    'sales_id' => $dina->id,
                    'buyer_name' => 'Hendro Saputra',
                    'buyer_ktp' => '3374051908950005',
                    'buyer_kk' => '3374050202200001',
                    'buyer_phone' => '082133445566',
                    'buyer_address' => 'Jl. Tentara Pelajar No. 18, Candisari, Semarang',
                    'payment_method' => 'tunai',
                    'dp_amount' => 0,
                    'date' => $now->copy()->subDays(14),
                    'notes' => 'Pembayaran tunai di showroom.',
                ],
            ],
            [
                'motor' => [
                    'brand' => 'Yamaha',
                    'model' => 'Mio M3 125',
                    'year' => 2020,
                    'color' => 'Merah',
                    'plate_number' => 'H 6891 WX',
                    'chassis_number' => 'MH3SE88G0LJ551290',
                    'engine_number' => 'E3R2E1551290',
                    'mileage' => 26000,
                    'has_stnk' => true,
                    'has_bpkb' => true,
                    'has_faktur' => false,
                    'has_spare_key' => false,
                    'tax_expiry_date' => $now->copy()->addMonths(4)->toDateString(),
                    'condition_notes' => 'Mesin sehat, bodi lecet pemakaian wajar.',
                    'purchase_price' => 8800000,
                    'repair_cost' => 450000,
                    'sale_price' => 11200000,
                    'status' => 'terjual',
                    'created_by' => $admin->id,
                ],
                'tx' => [
                    'sales_id' => $budi->id,
                    'buyer_name' => 'Wahyu Hidayat',
                    'buyer_ktp' => '3374082203900002',
                    'buyer_kk' => null,
                    'buyer_phone' => '089655443322',
                    'buyer_address' => 'Jl. Kaligawe KM 4, Genuk, Semarang',
                    'payment_method' => 'tunai',
                    'dp_amount' => 0,
                    'date' => $now->copy()->subMonth()->startOfMonth()->addDays(12),
                    'notes' => null,
                ],
            ],
            [
                'motor' => [
                    'brand' => 'Kawasaki',
                    'model' => 'KLX 150 BF',
                    'year' => 2021,
                    'color' => 'Hijau',
                    'plate_number' => 'H 3920 YZ',
                    'chassis_number' => 'MH4LX150LMKP00412',
                    'engine_number' => 'LX150CE00412',
                    'mileage' => 15200,
                    'has_stnk' => true,
                    'has_bpkb' => true,
                    'has_faktur' => true,
                    'has_spare_key' => true,
                    'tax_expiry_date' => $now->copy()->addMonths(11)->toDateString(),
                    'condition_notes' => 'Siap trabas dan jalan raya.',
                    'purchase_price' => 25000000,
                    'repair_cost' => 800000,
                    'sale_price' => 29000000,
                    'status' => 'terjual',
                    'created_by' => $pemilik->id,
                ],
                'tx' => [
                    'sales_id' => $dina->id,
                    'buyer_name' => 'Rizky Pratama',
                    'buyer_ktp' => '3374061411930007',
                    'buyer_kk' => '3374060506190003',
                    'buyer_phone' => '081388776655',
                    'buyer_address' => 'Jl. Setiabudi No. 77, Banyumanik, Semarang',
                    'payment_method' => 'kredit',
                    'dp_amount' => 8000000,
                    'date' => $now->copy()->subMonths(2)->startOfMonth()->addDays(18),
                    'notes' => 'DP diterima lunas via transfer.',
                ],
            ],
        ];

        $counter = 1;
        foreach ($soldData as $item) {
            $motor = Motor::create($item['motor']);
            $txInfo = $item['tx'];
            $txDate = $txInfo['date'];
            $total = $motor->sale_price;
            $dp = $txInfo['payment_method'] === 'kredit' ? $txInfo['dp_amount'] : $total;
            $remaining = $txInfo['payment_method'] === 'kredit' ? max(0, $total - $dp) : 0;
            $grossProfit = $total - ($motor->purchase_price + $motor->repair_cost);

            Transaction::create([
                'invoice_number' => 'INV-'.$txDate->format('Ym').'-'.str_pad((string) $counter, 3, '0', STR_PAD_LEFT),
                'motor_id' => $motor->id,
                'sales_id' => $txInfo['sales_id'],
                'processed_by' => $admin->id,
                'buyer_name' => $txInfo['buyer_name'],
                'buyer_ktp' => $txInfo['buyer_ktp'],
                'buyer_kk' => $txInfo['buyer_kk'],
                'buyer_phone' => $txInfo['buyer_phone'],
                'buyer_address' => $txInfo['buyer_address'],
                'payment_method' => $txInfo['payment_method'],
                'total_price' => $total,
                'dp_amount' => $dp,
                'remaining_amount' => $remaining,
                'purchase_price_snapshot' => $motor->purchase_price,
                'repair_cost_snapshot' => $motor->repair_cost,
                'gross_profit' => $grossProfit,
                'transaction_date' => $txDate->toDateString(),
                'notes' => $txInfo['notes'],
            ]);
            $counter++;
        }

        // Log aktivitas awal
        ActivityLog::create([
            'user_id' => $admin->id,
            'action' => 'tambah_unit',
            'subject_type' => Motor::class,
            'subject_id' => 1,
            'description' => 'Menambahkan unit Honda Vario 125 CBS-ISS (H 4321 XX) dengan status Ready.',
            'created_at' => $now->copy()->subDays(5),
        ]);
        ActivityLog::create([
            'user_id' => $budi->id,
            'action' => 'booking_unit',
            'subject_type' => Motor::class,
            'subject_id' => 7,
            'description' => 'Memboking unit Yamaha Fazzio Neo Hybrid (H 6240 LM).',
            'created_at' => $now->copy()->subHours(5),
        ]);
        ActivityLog::create([
            'user_id' => $dina->id,
            'action' => 'booking_unit',
            'subject_type' => Motor::class,
            'subject_id' => 8,
            'description' => 'Memboking unit Suzuki Satria F150 FI (H 3188 NP).',
            'created_at' => $now->copy()->subDay(),
        ]);
        ActivityLog::create([
            'user_id' => $admin->id,
            'action' => 'transaksi_baru',
            'subject_type' => Transaction::class,
            'subject_id' => 1,
            'description' => 'Mencatat penjualan Honda Vario 160 CBS (H 4410 QR) kepada Agus Setiawan (Tunai).',
            'created_at' => $now->copy()->subDays(3),
        ]);
    }
}
