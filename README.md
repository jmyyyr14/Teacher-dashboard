# Admin Pizza (Teacher Dashboard)

Panel admin berbasis web untuk mengelola kelas, materi pembelajaran, dan leaderboard siswa. Dibangun menggunakan Laravel 12 dan Tailwind CSS v4 dengan antarmuka 3-kolom yang bersih dan responsif.

## Fitur Utama

- **Dashboard 3-Kolom**: Ringkasan jumlah materi, kelas, dan siswa, kartu kelas terbaru, tabel materi terbaru, serta panel samping berisi profil admin, mini kalender interaktif, dan 4 peringkat teratas.
- **Kelola Kelas**: Tambah, edit, cari, dan hapus data kelas beserta jumlah materi pada masing-masing kelas.
- **Kelola Materi**: Tambah, edit, cari, dan hapus materi pembelajaran lengkap dengan unggah berkas (PDF, MP4, dokumen, gambar) serta tautan lihat dan unduh.
- **Leaderboard Siswa**: Pantau skor game dan kuis per level (Level 1 sampai 3), waktu pengerjaan, filter berdasarkan kelas, semester, dan tahun ajaran, toggle tampilan tabel atau kartu, modal detail skor, serta ekspor ke Excel.
- **Autentikasi Admin**: Halaman masuk dan pendaftaran akun admin dengan validasi dan toggle visibilitas kata sandi.

## Teknologi

- **Backend**: PHP 8.2+, Laravel 12, Maatwebsite Excel (`maatwebsite/excel`)
- **Frontend**: Tailwind CSS v4 (`@tailwindcss/vite`), Vite 6, Vanilla JavaScript
- **Database**: SQLite / MySQL (sesuai konfigurasi `.env`)

## Instalasi

1. **Clone repositori**

   ```bash
   git clone https://github.com/jmyyyr14/Teacher-dashboard.git
   cd Teacher-dashboard
   ```

2. **Instal dependensi PHP dan JavaScript**

   ```bash
   composer install
   npm install
   ```

3. **Salin dan atur file environment**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Buka `.env` lalu sesuaikan konfigurasi database (`DB_*`) serta akun admin awal untuk seeder:

   ```env
   ADMIN_NAME="Administrator"
   ADMIN_EMAIL="admin@example.com"
   ADMIN_PASSWORD="ganti-dengan-password-yang-kuat"
   ```

4. **Jalankan migrasi dan seeder**

   ```bash
   php artisan migrate --seed
   ```

5. **Tautkan storage publik (untuk berkas materi)**

   ```bash
   php artisan storage:link
   ```

6. **Build aset frontend dan jalankan server**

   ```bash
   npm run build
   php artisan serve
   ```

   Untuk mode pengembangan dengan hot reload Vite:

   ```bash
   npm run dev
   ```

## Keamanan

- **Jangan pernah melakukan commit file `.env`** ke repositori Git. Gunakan `.env.example` sebagai templat.
- Di lingkungan produksi (`APP_ENV=production`), `DatabaseSeeder` akan menolak berjalan apabila `ADMIN_PASSWORD` di `.env` masih kosong.
- Gunakan kata sandi yang kuat untuk `ADMIN_PASSWORD` sebelum menjalankan `php artisan db:seed`.

## Lisensi

Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
