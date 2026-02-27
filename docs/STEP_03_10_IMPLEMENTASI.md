# Step 3-10 - Implementasi Halaman Lengkap

Implementasi akhir sesuai urutan desain yang diberikan:

1. **Login** (`/login`)
   - Form username + password.
   - Validasi sederhana via hardcoded credential (`admin` / `admin123`).
2. **Dashboard** (`/dashboard`)
   - Halaman placeholder final sesuai gaya tema.
3. **Produk** (`/produk`)
   - Judul dan deskripsi halaman produk.
4. **Pesanan** (`/pesanan`)
   - Tabel data pesanan + tombol "Lihat Detail".
5. **Pelanggan** (`/pelanggan`)
   - Tabel pelanggan sesuai contoh data.
6. **Laporan** (`/laporan`)
   - Tabel ringkasan laporan + tombol aksi.
7. **Pengaturan** (`/pengaturan`)
   - Halaman pengaturan sesuai contoh.
8. **Logout** (`/logout`)
   - Session dihapus dan menampilkan halaman konfirmasi logout.

## Routing & Session

- Routing ditangani langsung di `public/index.php`.
- Path yang diproteksi: `/dashboard`, `/produk`, `/pesanan`, `/pelanggan`, `/laporan`, `/pengaturan`.
- User yang belum login akan diarahkan ke `/login`.
