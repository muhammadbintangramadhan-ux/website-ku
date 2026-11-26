# RotiKita Bakery — Website UMKM Toko Roti

**Tagline:** *"Roti Hangat, Bahagia Setiap Hari"*

Website resmi **RotiKita Bakery**, UMKM toko roti artisan yang menyajikan roti lembut, pastry renyah, kue, dan camilan manis yang dipanggang fresh setiap pagi. Dibangun menggunakan **Laravel** dengan tampilan hangat, responsif, dan dilengkapi **Panel Admin** untuk mengelola produk dan kategori secara penuh.

---

## Teknologi yang Digunakan

- **Backend:** PHP 8.3 & Laravel 13
- **Templating:** Laravel Blade Templates
- **Database:** SQLite (default siap pakai) / MySQL via Eloquent ORM
- **Frontend:** Bootstrap 5.3, Bootstrap Icons, Custom CSS (`rotikita.css`), Vanilla JavaScript (`rotikita.js`)
- **Storage:** Laravel Storage (`storage/app/public/products` dengan `php artisan storage:link`)
- **Testing:** PHPUnit

---

## Fitur Utama

### Halaman Publik (Customer)
- **Beranda:** Hero section bertema artisan bakery, 4 keunggulan toko, katalog produk unggulan dari database, section Tentang Kami, dan CTA pemesanan.
- **Katalog Produk (`/produk`):** Filter berdasarkan kategori (`Roti`, `Pastry`, `Cake`), pencarian produk, dan pagination.
- **Detail Produk (`/produk/{slug}`):** Foto ukuran besar, harga format Rupiah, selector jumlah, tombol tambah ke keranjang, tombol pesan langsung WhatsApp, dan produk terkait.
- **Keranjang Belanja Interaktif:** Offcanvas drawer dengan fitur tambah/kurang jumlah, hitung total otomatis, dan checkout langsung ke WhatsApp.
- **Tentang Kami (`/tentang`) & Kontak (`/kontak`):** Profil usaha, nilai brand, alamat, jam operasional, dan kontak toko.

### Halaman Admin
- **Autentikasi Admin (`/admin/login`):** Login aman dengan password ter-hash (`Hash::make`) dan proteksi middleware `auth`.
- **Dashboard (`/admin/dashboard`):** Ringkasan total produk, produk aktif, total kategori, daftar produk terbaru, dan ringkasan kategori dari database.
- **CRUD Produk (`/admin/products`):** Tambah, lihat detail, edit, hapus dengan konfirmasi, pencarian, filter kategori, validasi sisi server, serta upload & penggantian foto produk via Laravel Storage.
- **CRUD Kategori (`/admin/categories`):** Tambah, edit, dan hapus kategori dengan proteksi agar kategori yang masih memiliki produk tidak terhapus secara tidak sengaja.

---

## Cara Instalasi & Menjalankan Project

1. **Clone repository atau masuk ke folder project:**
   ```bash
   cd rotikita-bakery
   ```

2. **Install dependency PHP:**
   ```bash
   composer install
   ```

3. **Salin file environment & generate application key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(Secara default project menggunakan SQLite di `database/database.sqlite`. Jika ingin menggunakan MySQL, sesuaikan `DB_CONNECTION`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`.)*

4. **Jalankan Migration & Seeder:**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

5. **Buat symbolic link untuk Laravel Storage:**
   ```bash
   php artisan storage:link
   ```

6. **Jalankan server lokal Laravel:**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses `http://127.0.0.1:8000`.

---

## Akun Admin Demo

Setelah menjalankan `php artisan db:seed`, gunakan akun berikut untuk masuk ke `/admin/login`:

- **Email:** `admin@rotikitabakery.id`
- **Password:** `rotikita123`

> **Catatan:** Segera ganti password default setelah deployment ke server produksi.

---

## Mengunggah & Memperbarui Project ke GitHub

Pastikan file `.env`, `vendor/`, dan `node_modules/` tidak ikut ter-commit (sudah diatur di `.gitignore`).

1. **Inisialisasi Git & commit pertama (jika belum ada):**
   ```bash
   git init
   git add .
   git commit -m "Initial commit: Website UMKM RotiKita Bakery"
   ```

2. **Buat repository baru di GitHub** melalui website GitHub (jangan centang *Initialize with README* agar tidak konflik).

3. **Hubungkan remote & push ke GitHub:**
   ```bash
   git branch -M main
   git remote add origin <URL_REPOSITORY_GITHUB_ANDA>
   git push -u origin main
   ```

4. **Memperbarui repository setelah ada perubahan:**
   ```bash
   git add .
   git commit -m "Deskripsi perubahan"
   git push
   ```
