# SIM-Tani — Sistem Informasi Manajemen Stok Gudang Pupuk & Hasil Panen Kelompok Tani

Aplikasi PHP Native + MySQL untuk proyek Sistem Basis Data Kelompok 10.

## Persyaratan
- Laragon (Apache dan MySQL aktif)
- PHP 8.1 atau lebih baru
- MySQL 8.x
- Database `db_sim_tani` dari dump SQL kelompok

## Instalasi lokal
1. Ekstrak folder `sim_tani` ke `C:\laragon\www\sim_tani`.
2. Jalankan Laragon dengan **Start All**.
3. Buka phpMyAdmin, buat database `db_sim_tani` jika belum ada.
4. Pilih database tersebut, buka **Import**, lalu impor file `db_sim_tani.sql` milik kelompok.
5. Periksa pengaturan `config/database.php` (default Laragon: user `root`, password kosong).
6. Buka `http://localhost:81/sim_tani/` jika Apache menggunakan port 81. Jika port Apache berbeda, sesuaikan URL.

## Modul
- Dashboard ringkasan.
- Pilihan mode terang dan gelap; pilihan tema disimpan di browser dan tetap digunakan saat halaman dibuka kembali.
- Data master: Petani, Lahan, Supplier, Pembeli, Kategori Barang, Barang, Gudang, Stok Gudang.
- Transaksi: Penerimaan, Detail Penerimaan, Distribusi Pupuk, Detail Distribusi, Panen, Penjualan, Detail Penjualan.
- Tambah, lihat, edit, hapus (CRUD) dan pencarian pada setiap modul.

## Catatan database
- Struktur mengikuti 15 tabel pada `db_sim_tani.sql`.
- Database yang dikirim berisi definisi tabel/relasi, bukan data contoh. Masukkan data master terlebih dahulu agar dropdown relasi terisi.
- Tabel `admin` tidak ada pada dump database, jadi login admin belum diaktifkan dan label Administrator di header hanya identitas tampilan.
- CRUD detail transaksi tersedia sebagai modul terpisah. Pembaruan stok otomatis dari penerimaan/distribusi/penjualan belum diaktifkan; lakukan pencatatan stok melalui modul Stok Gudang. Fitur otomatisasi stok perlu disepakati dan diuji sebagai pengembangan berikutnya.
- Penghapusan data yang masih direferensikan diblokir oleh aplikasi untuk menghindari efek `ON DELETE CASCADE` pada tabel relasi.

## Git
Setelah diuji:
```bash
git add .
git commit -m "feat: build SIM-Tani management modules"
git push origin main
```
