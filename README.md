# SIM-Tani – Revisi 6

Aplikasi PHP Native + MySQL untuk Sistem Informasi Manajemen Stok Gudang Pupuk & Hasil Panen Kelompok Tani.

## Persyaratan
- Laragon (Apache dan MySQL aktif)
- PHP 8.1 atau lebih baru dengan ekstensi mysqli
- MySQL 8.x
- Database kelompok dari backup `db_sim_tani_1.sql`

## Instalasi
1. **Backup database terlebih dahulu** melalui phpMyAdmin (Export SQL).
2. Ekstrak folder `sim_tani` ke `C:\laragon\www\sim_tani`.
3. Jalankan Laragon dengan **Start All**.
4. Pastikan database bernama `db_sim_tani_1` sudah dibuat dan dump `db_sim_tani_1.sql` sudah diimpor.
5. Di phpMyAdmin, pilih database `db_sim_tani_1`, lalu import `database/patch_login_register.sql` satu kali. Patch ini menambah tabel akun/pengaturan, mengubah tipe stok ke desimal, dan menambahkan indeks unik gudang-barang. Tidak menghapus 15 tabel operasional atau data yang sudah ada.
6. Pastikan `config/database.php` berisi host `localhost`, user `root`, password kosong, dan database `db_sim_tani_1` (sesuaikan jika konfigurasi Laragon berbeda).
7. Buka `http://localhost:81/sim_tani/`.

## Akun Administrator awal
- Username: `admin`
- Password: `Admin@12345`
- Email: `admin@sim-tani.local`

Segera ubah kata sandi setelah login pertama melalui **Pengaturan Akun**. Kredensial awal ini hanya untuk instalasi lokal/presentasi.

## Hak akses
- **Administrator:** mengelola seluruh data master dan transaksi (CRUD), melihat dashboard, mengelola akun (mengubah role dan mengaktifkan/menonaktifkan user), mengubah profil, dan mengatur preferensi sistem global.
- **User:** dapat register dan login, melihat dashboard dan data, mengubah profil/kata sandi, serta menyimpan preferensi pribadi. User tidak dapat menambah, mengubah, atau menghapus data operasional.
- Semua pendaftaran publik otomatis diberi role `user`. Role administrator hanya dapat diberikan oleh administrator yang sudah login.

## Fitur
- Login, register, logout, dan pembatasan akses berbasis role.
- Profil: nama lengkap, email, nomor HP, alamat, dan perubahan kata sandi.
- Preferensi operasional: gudang default (diterapkan pada pilihan gudang di formulir), format tanggal, dan batas peringatan stok minimum.
- Pengaturan sistem global untuk nama sistem dan batas peringatan stok.
- Dashboard dengan ringkasan data, peringatan stok minimum, dan efek partikel saat pointer bergerak di banner.
- Mode terang/gelap.
- CRUD dan pencarian untuk 15 tabel operasional (Administrator).
- Otomatisasi stok: penerimaan dan panen menambah stok; distribusi pupuk dan penjualan mengurangi stok. Perubahan stok pada detail transaksi/panen dibatalkan dan dihitung ulang ketika data diedit atau dihapus. Transaksi yang menyebabkan stok negatif ditolak.

## Catatan pengujian
- Data transaksi lama yang telah ada sebelum otomatisasi dipasang tidak dihitung ulang. Cocokkan saldo awal `stok_gudang` dengan transaksi historis sebelum melakukan demo perubahan transaksi.
- Jangan jalankan `database/patch_stok_otomatis.sql` terpisah setelah `patch_login_register.sql`, karena patch Revisi 6 sudah menangani tipe desimal dan indeks unik stok.
- Fitur ini ditujukan untuk lingkungan lokal/presentasi. Sebelum dipublikasikan ke internet, perlu HTTPS, backup berkala, pembatasan percobaan login, pemulihan kata sandi, audit keamanan, dan pengujian tambahan.

## Git
```bash
git add .
git commit -m "feat: add authentication roles and account settings"
git push origin main
```
