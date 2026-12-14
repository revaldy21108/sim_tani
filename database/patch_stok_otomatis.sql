-- Patch Revisi 5 SIM-Tani
-- Pilih database db_sim_tani terlebih dahulu di phpMyAdmin.

-- LANGKAH 1: Jalankan query ini dan pastikan hasilnya KOSONG (0 baris).
-- Jika ada baris duplikat, gabungkan saldo stok untuk pasangan gudang-barang
-- yang sama dan hapus baris duplikat sebelum melanjutkan.
SELECT id_Gudang, id_barang, COUNT(*) AS jumlah_baris
FROM stok_gudang
GROUP BY id_Gudang, id_barang
HAVING COUNT(*) > 1;

-- LANGKAH 2: Jalankan hanya jika query pemeriksaan di atas tidak menghasilkan baris.
-- DECIMAL mendukung hasil panen/penjualan dalam pecahan kg.
ALTER TABLE stok_gudang
  MODIFY jumlah_stok DECIMAL(14,2) NOT NULL;

-- Satu kombinasi gudang dan barang hanya boleh memiliki satu saldo stok.
ALTER TABLE stok_gudang
  ADD UNIQUE KEY uq_stok_gudang_barang (id_Gudang, id_barang);
