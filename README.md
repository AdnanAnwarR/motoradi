# Panduan Setup Project Laravel dari Nol hingga Jalan

Panduan langkah demi langkah untuk membuat dan menjalankan project **Laravel 13** di komputer lokal (khususnya Windows dengan Laragon).

---

## 1. Prasyarat

Pastikan tools berikut sudah terpasang di komputer Anda:

- **PHP** `>= 8.3` (disarankan **8.4 / 8.5**) dengan ekstensi standar Laravel aktif (`mbstring`, `openssl`, `pdo_mysql` atau `pdo_sqlite`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `curl`, `tokenizer`)
- **Composer** (`>= 2.x`)
- **Node.js** LTS terbaru (`>= 20.19` atau `>= 22.12`) & **npm** (untuk Vite 8 & Tailwind CSS 4)
- **Database**: MySQL (bawaan Laragon) atau SQLite

Cek versi di terminal:

```powershell
php -v
composer -V
node -v
npm -v
```

---

## 2. Membuat Project Laravel Baru

Masuk ke folder tempat Anda ingin menyimpan project, lalu jalankan:

```powershell
# Membuat folder baru bernama "mpti"
composer create-project laravel/laravel mpti

# Atau jika folder sudah dibuat dan sedang berada di dalamnya (folder harus kosong)
composer create-project laravel/laravel .
```

Masuk ke folder project (jika membuat folder baru):

```powershell
cd mpti
```

> Saat perintah ini berjalan, Composer akan otomatis membuat file `.env` dan menjalankan `php artisan key:generate`.

---

## 3. Konfigurasi `.env` dan Application Key

Jika file `.env` belum ada, salin dari `.env.example`:

```powershell
Copy-Item .env.example .env
```

Generate application key (jika belum terisi di `APP_KEY=`):

```powershell
php artisan key:generate
```

---

## 4. Konfigurasi Database & Migrasi

Secara default Laravel menggunakan SQLite, sedangkan di Laragon biasanya lebih praktis memakai MySQL. Pilih salah satu opsi:

### Opsi A: Menggunakan MySQL (Rekomendasi di Laragon)

1. Buka **Laragon**, klik **Start All** untuk menyalakan MySQL.
2. Buat database baru (misalnya `mpti`) melalui **HeidiSQL** / **phpMyAdmin** / terminal MySQL.
3. Ubah bagian database di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mpti
DB_USERNAME=root
DB_PASSWORD=
```

### Opsi B: Menggunakan SQLite

1. Pastikan ekstensi `pdo_sqlite` sudah aktif di `php.ini` (di Laragon: klik kanan tray / Menu → **PHP** → **Extensions** → centang `pdo_sqlite`).
2. Pastikan file `database/database.sqlite` ada:

```powershell
New-Item -ItemType File -Path database/database.sqlite -Force
```

3. Di file `.env`, biarkan:

```env
DB_CONNECTION=sqlite
```

### Jalankan Migrasi Database

Setelah database siap, jalankan migrasi agar tabel bawaan (termasuk `sessions`, `cache`, dan `jobs`) terbentuk:

```powershell
php artisan migrate
```

---

## 5. Install Dependency Frontend (Vite & Tailwind CSS)

Jalankan perintah berikut untuk menginstal package JavaScript/CSS:

```powershell
npm install
```

- Untuk mode **development** (hot reload):
    ```powershell
    npm run dev
    ```
- Untuk **build** produksi:
    ```powershell
    npm run build
    ```

---

## 6. Menjalankan Server Lokal

Jalankan server development Laravel:

```powershell
php artisan serve
```

Lalu buka browser dan akses:

```text
http://127.0.0.1:8000
```

Jika Anda ingin menjalankan server Laravel dan Vite bersamaan dalam satu terminal (selama `npm install` sudah berhasil), gunakan:

```powershell
composer run dev
```

---

## 7. Ringkasan Perintah Cepat (Untuk Clone Project yang Sudah Ada)

Jika suatu saat Anda men-clone project ini ke komputer lain:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
# sesuaikan konfigurasi DB di .env
php artisan migrate
npm install
npm run build
php artisan serve
```

---

## 8. Troubleshooting Umum

- **Error `could not find driver (Connection: sqlite)`**
  Ekstensi `pdo_sqlite` belum aktif di `php.ini`. Aktifkan `pdo_sqlite`, atau ganti `DB_CONNECTION=mysql` di `.env`.
- **Error PHP mengarah ke versi yang salah / konflik `PATH` (misal Herd vs Laragon)**
  Cek lokasi PHP yang aktif dengan `where.exe php`. Pastikan path PHP Laragon berada di urutan paling atas pada Windows **Environment Variables → Path**, lalu restart terminal.
- **Error saat `npm install` / `npm run dev` pada Vite 8**
  Pastikan Node.js sudah versi LTS terbaru (20.19+ atau 22.12+).
- **Halaman error `Table 'sessions' doesn't exist`**
  Pastikan database sudah berjalan dan `php artisan migrate` sudah dijalankan tanpa error.
