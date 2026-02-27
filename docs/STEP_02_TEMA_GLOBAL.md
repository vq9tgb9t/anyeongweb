# Step 2 - Setup Tema Global & Layout Navbar

Step ini fokus ke pondasi UI global sebelum detail tiap halaman.

## Yang diselesaikan

1. Menambahkan file style global `public/assets/css/style.css`:
   - palet warna hitam + gold,
   - style navbar,
   - style elemen reusable (`card-ag`, `btn-gold`, `text-gold`).
2. Menambahkan kerangka layout:
   - `app/views/layouts/header.php`
   - `app/views/layouts/footer.php`
3. Menambahkan template halaman placeholder `app/views/pages/placeholder.php` untuk menampilkan heading + deskripsi secara konsisten.
4. Memperbarui `public/index.php` agar route dasar bisa merender halaman placeholder dengan layout global.

## Catatan

- Halaman login saat ini belum berisi form final (akan dikerjakan di step berikutnya).
- Halaman modul (dashboard, produk, dst.) masih placeholder agar fokus Step 2 hanya pada tema + struktur layout.
