# Praktikum Laravel - CRUD Toko Online

**Nama:** Daffa Revaldi Setiawan  
**NIM:** 125103058  
**Program Studi:** Teknik Informatika - Universitas Paramadina  

Project ini dibuat untuk memenuhi tugas praktikum pemrograman web menggunakan framework Laravel. Fiturnya mencakup tampilan katalog produk untuk pengunjung umum, filter/pencarian barang, login admin memakai Laravel Breeze, serta pengelolaan data produk (tambah, edit, hapus) yang sudah dilengkapi validasi form dan optimasi query relasi kategori.

## Fitur Utama
- Lihat daftar produk & detail produk (akses publik)
- Pencarian produk berdasarkan nama & filter kategori
- Autentikasi login/logout khusus admin (Laravel Breeze)
- Proteksi route CRUD (`create`, `store`, `edit`, `update`, `destroy`) pakai middleware `auth`
- Validasi input berbahasa Indonesia lewat Form Request
- Optimasi N+1 Query menggunakan Eager Loading (`with('category')`)

## Cara Menjalankan di Lokal
1. Clone atau download repositori ini ke folder web server (misal `C:\laragon\www\`).
2. Buka terminal di folder project, lalu install dependency:
   ```bash
   composer install
   npm install