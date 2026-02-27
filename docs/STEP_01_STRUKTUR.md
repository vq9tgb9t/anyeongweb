# Step 1 - Struktur File & Manajemen Proyek

## 1) Struktur Folder

```text
anyeongweb/
├── app/
│   ├── config/            # konfigurasi aplikasi (db, app)
│   ├── controllers/       # logika request/response
│   ├── models/            # akses data
│   └── views/             # template halaman
│       ├── layouts/       # layout utama (navbar/footer)
│       ├── auth/          # login/logout
│       ├── dashboard/
│       ├── produk/
│       ├── pesanan/
│       ├── pelanggan/
│       ├── laporan/
│       └── pengaturan/
├── public/
│   ├── index.php          # front controller
│   └── assets/
│       ├── css/
│       ├── js/
│       └── img/
├── routes/
│   └── web.php            # daftar route halaman
├── database/
│   ├── migrations/
│   └── seeds/
├── storage/
│   └── logs/
├── docs/
│   └── STEP_01_STRUKTUR.md
├── .env.example
└── README.md
```

## 2) Metode Pengerjaan

1. **Bikin layout global dulu** (warna hitam + gold, navbar, container).
2. **Implement halaman satu per satu** sesuai urutan screenshot:
   - login
   - dashboard
   - produk
   - pesanan
   - pelanggan
   - laporan
   - pengaturan
   - logout
3. **Pecah komponen berulang** (navbar, table card, tombol gold) ke `views/layouts`.
4. **Integrasi backend PHP**:
   - route -> controller -> view
   - session untuk login/logout
5. **Tahap akhir**:
   - validasi form,
   - data dummy,
   - rapikan responsive Bootstrap.

## 3) Konvensi Dasar

- Nama file halaman pakai huruf kecil, contoh: `index.php`, `login.php`, `produk_list.php`.
- CSS custom ditempatkan di `public/assets/css/style.css`.
- JS custom ditempatkan di `public/assets/js/app.js`.
- Satu halaman = satu controller method agar gampang maintain.
