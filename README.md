# Sistem Reservasi Ruang Rapat (Laravel 12)

Aplikasi ini menyajikan dashboard reservasi ruang rapat dengan antarmuka modern ala landing page. Pengguna dapat melihat daftar ruang lengkap dengan foto, jadwal per tanggal, membuat reservasi baru, serta memantau riwayat mereka sendiri.

## Fitur Utama
1. **Landing page bergaya marketing** – hero section dengan statistik dinamis, pencarian tanggal, kartu ruang, testimoni, dan proses reservasi.
2. **Detail ruang interaktif** – foto dari storage, fasilitas, tabel jadwal per hari, serta form reservasi dengan time-spinner 24 jam.
3. **Reservasi tanpa bentrok** – validasi backend memastikan tidak ada tumpang tindih jadwal pada ruang yang sama.
4. **Riwayat personal** – halaman timeline untuk melihat status, agenda, dan opsi pembatalan (hanya untuk pembuat reservasi).
5. **Autentikasi & seeder** – halaman login/registrasi yang sudah dipoles + akun demo `test@example.com / password`.

## Teknologi
- Laravel 12 (PHP 8.2)
- Blade + styling kustom di layout
- SQLite/MySQL/PostgreSQL (sesuaikan pada `.env`)

## Skema Database
| Tabel | Kolom penting | Keterangan |
| --- | --- | --- |
| `meeting_rooms` | `name`, `location`, `capacity`, `amenities` (JSON), `image_path` | Master ruang rapat. `image_path` menunjuk ke file di `storage/app/public/rooms`. |
| `reservations` | `meeting_room_id`, `user_id`, `title`, `description`, `start_time`, `end_time`, `status` | Status bernilai `confirmed/cancelled`. Constraint overlap dicek lewat query. |
| `users` | standar Laravel | Digunakan untuk autentikasi dan relasi ke reservasi. |

### Struktur Relasi (high-level)

```
users (1) ────────────┐
                       │
                       ├── reservations (banyak)
meeting_rooms (1) ─────┘

# Penjelasan
- Satu pengguna (`users.id`) bisa memiliki banyak reservasi (`reservations.user_id`).
- Satu ruang (`meeting_rooms.id`) juga bisa memiliki banyak reservasi (`reservations.meeting_room_id`).
- Saat ruang atau pengguna dihapus, reservasi terkait ikut terhapus (cascade delete dari migrasi).
```

## Instalasi & Setup
1. Salin env dan konfigurasi database:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
2. Pasang dependensi:
   ```bash
   composer install
   npm install && npm run build   # opsional bila butuh asset Vite
   ```
3. Jalankan migrasi dan seeder (menyertakan foto ruang):
   ```bash
   php artisan migrate --seed
   php artisan storage:link   # memastikan asset storage bisa diakses publik
   ```
4. Menyalakan server pengembangan:
   ```bash
   php artisan serve
   ```
5. Login dengan akun demo atau registrasi baru.

## Alur Penggunaan
1. Buka `/` untuk memilih tanggal dan melihat daftar ruang.
2. Tekan **Detail** pada ruang yang diinginkan untuk melihat jadwal dan membuat reservasi.
3. Setelah login, isi formulir: judul, catatan, jam mulai & selesai (spinner 24 jam).
4. Riwayat reservasi dapat dilihat di menu Riwayat (navbar menunjukkan nama pengguna).
5. Jika jadwal tidak jadi, gunakan tombol **Batalkan** pada kartu riwayat.

## Testing & Quality Gate
- Unit/feature test bawaan dapat dijalankan dengan `php artisan test`.
- Pastikan untuk menjalankan ulang migrasi setelah perubahan skema.

## Dokumentasi Prompt AI (WAJIB)
Seluruh pengembangan dilakukan berdasarkan arahan berikut (diringkas):
1. **Desain landing page** – pengguna meminta sistem polos Laravel dibuat menjadi halaman bergaya modern dengan hero, daftar ruang, testimoni, proses, dan footer.
2. **UI login/register/riwayat/detail** – beberapa iterasi diminta untuk mempercantik setiap halaman (navbar, riwayat card, form auth, detail ruang dengan spinner waktu).
3. **Penyesuaian interaksi** – instruksi lanjutan untuk mengubah posisi elemen (mis. jarak time-spinner, greeting di navbar, clickable logo, dsb.).
4. **Penambahan fitur gambar** – diminta menambahkan field gambar ruang, mengunduh contoh aset, menyimpannya di `storage`, serta menampilkan di daftar/detail.

Prompt di atas menjadi acuan perubahan kode yang tercermin pada commit ini.
