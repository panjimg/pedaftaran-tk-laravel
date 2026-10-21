# PPDB TK Taman Ceria

Portal PPDB TK berbasis Laravel 10, Blade, Tailwind CSS, Alpine.js, dan MySQL. UI menggunakan font Nunito, palet pastel, kartu membulat, dan alur formulir bertahap.

## Arsitektur

- `app/Http/Controllers/Auth`: registrasi akun, verifikasi email, masuk, dan keluar.
- `app/Http/Controllers/Parent`: dashboard, wizard empat langkah, upload privat, pembayaran.
- `app/Http/Controllers/Admin`: statistik, gelombang/kuota, verifikasi, akses dokumen privat, ekspor CSV.
- `app/Services`: integrasi Midtrans Snap dan WhatsApp Fonnte.
- `app/Http/Controllers/PublicPageController.php`: landing page serta halaman program, biaya, fasilitas, dan kontak; gelombang, biaya, dan kuota dibaca dari database.
- `config/school.php`: identitas sekolah, alamat, jam sekretariat, email, serta nomor WhatsApp yang dikonfigurasi melalui `.env`.
- `app/Models`: model dan relasi Eloquent tahun ajaran, gelombang, pendaftaran, profil, dokumen, dan pembayaran.
- `database/migrations`: skema dengan foreign key, indeks, dan constraint unik.
- `resources/views`: layout publik, halaman informasi, komponen UI, halaman pendaftar, dan halaman panitia.
- `routes/api.php`: webhook Midtrans. Route ini tidak menggunakan session/CSRF; signature Midtrans wajib valid.

Halaman publik tersedia di `/`, `/program`, `/biaya-ppdb`, `/fasilitas`, dan `/kontak`. Landing page memakai warna pastel, Nunito, komponen responsif, accordion FAQ, status gelombang, dan hitung mundur penutupan. Rincian biaya diatur dari menu admin gelombang. Galeri, testimoni, alamat, nomor kontak, dan jadwal pada instalasi awal adalah konten demo; ganti dengan informasi dan foto resmi sekolah sebelum situs dipublikasikan. Foto galeri contoh dimuat dari Unsplash.

## Menjalankan proyek

1. Salin `.env.example` menjadi `.env`, lalu atur koneksi MySQL dan `APP_URL`.
2. Pasang dependency PHP dan siapkan aplikasi:

   ```sh
   composer install
   php artisan key:generate
   php artisan migrate --seed
   ```

3. Pasang aset frontend dan jalankan Vite:

   ```sh
   npm install
   npm run dev
   ```

   Untuk build produksi, jalankan `npm run build`.

Seeder membuat tahun ajaran aktif dan satu gelombang contoh dengan biaya serta kuota awal. Ganti data contoh melalui menu **Kelola gelombang**.

### Membuat akun admin pertama

Jangan menyediakan pendaftaran admin publik. Buat admin melalui Tinker setelah migrasi:

```sh
php artisan tinker
```

```php
\App\Models\User::create([
    'name' => 'Admin PPDB',
    'email' => 'admin@example.test',
    'phone' => '081234567890',
    'password' => \Illuminate\Support\Facades\Hash::make('GantiPassword-Kuat!'),
    'role' => 'admin',
    'email_verified_at' => now(),
]);
```

Ganti email, nomor telepon, dan kata sandi contoh sebelum penggunaan; gunakan kata sandi unik dan rahasia.

## Konfigurasi layanan

Tambahkan nilai rahasia berikut ke `.env` (jangan commit kredensial):

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=
MAIL_FROM_NAME="${APP_NAME}"

MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
MIDTRANS_IS_PRODUCTION=false

FONNTE_TOKEN=
FONNTE_ENDPOINT=https://api.fonnte.com/send
```

Atur URL notifikasi/webhook Midtrans ke:

```text
https://<domain-aplikasi>/api/webhooks/midtrans
```

Atur identitas dan kontak publik sekolah melalui `SCHOOL_NAME`, `SCHOOL_TAGLINE`, `SCHOOL_PHONE` (format internasional untuk WhatsApp, tanpa tanda `+`), `SCHOOL_EMAIL`, `SCHOOL_ADDRESS`, `SCHOOL_MAPS_QUERY`, dan `SCHOOL_OFFICE_HOURS` di `.env`.

Webhook memverifikasi `signature_key`, nomor pesanan, dan nilai pembayaran sebelum mengubah status. Status `settlement` atau `capture` yang diterima mengaktifkan formulir atau mengesahkan siswa; callback duplikat tidak mengirim ulang notifikasi dan tidak menurunkan status pembayaran.

## Alur pendaftaran

1. Orang tua membuat akun. Sistem memilih gelombang aktif dan menerbitkan nomor `TK-TAHUN-...`; tautan verifikasi dikirim melalui email.
2. Setelah verifikasi email, orang tua membayar formulir melalui Snap.
3. Callback pembayaran mengubah status menjadi `PAID_FORM` dan mengarahkan orang tua langsung ke langkah pertama wizard. Wizard mengumpulkan data anak, data wali, dan tiga berkas.
4. Submit formulir mengubah status menjadi `SUBMITTED`. Panitia dapat memverifikasi, meminta perbaikan, menerima, atau menolak.
5. Penerimaan memeriksa usia pada awal tahun ajaran (1 Juli) dan kuota kelompok di dalam transaksi database; orang tua memilih ukuran seragam sebelum membayar daftar ulang. Tagihan daftar ulang merinci uang pangkal, seragam, buku/perlengkapan, dan SPP bulan pertama.
6. Pembayaran daftar ulang yang terkonfirmasi mengubah status menjadi `OFFICIAL_STUDENT` dan membuat NIS.

Status formulir utama: `PENDING_PAYMENT`, `PAID_FORM`, `SUBMITTED`, `VERIFIED`, `REVISION_REQUIRED`, `ACCEPTED`, `REJECTED`, dan `OFFICIAL_STUDENT`.

## Berkas dan laporan

Berkas disimpan di disk privat `local`, bukan direktori publik, dan hanya dapat diunduh panitia yang telah masuk. Atur backup terenkripsi dan kebijakan retensi berkas identitas sesuai kebijakan sekolah. Laporan pendaftar tersedia sebagai CSV yang kompatibel dengan Excel/spreadsheet; browser dapat mencetak halaman untuk menyimpan laporan layar sebagai PDF.

Migrasi `2026_10_20_000001_add_book_fee_to_registration_batches.php` menambahkan biaya buku/perlengkapan. Nilai tersebut ikut dijumlahkan ke total daftar ulang dan dapat diedit admin. Atur nilai biaya pada setiap gelombang agar informasi publik dan transaksi tetap konsisten.

## Pengujian

Jalankan `php artisan test`. Test suite menggunakan SQLite in-memory dan mencakup batas akses peran serta callback pembayaran.
//admin@tamanceria.test
Email: admin@tamanceria.test
Kata sandi: RRRJNkOISh4XkdrF9WIK!9aA
WhatsApp: 628740171759