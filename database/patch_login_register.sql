-- Jalankan pada database db_sim_tani_1 setelah memilih database yang benar di phpMyAdmin.
-- Tidak menghapus atau mengubah 15 tabel operasional SIM-Tani.
CREATE TABLE IF NOT EXISTS users (
  id INT NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  username VARCHAR(30) NOT NULL,
  email VARCHAR(150) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','user') NOT NULL DEFAULT 'user',
  phone VARCHAR(30) DEFAULT NULL,
  address TEXT DEFAULT NULL,
  avatar VARCHAR(255) DEFAULT NULL,
  preferences JSON DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id), UNIQUE KEY uq_users_username (username), UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS system_settings (
  setting_key VARCHAR(100) NOT NULL,
  setting_value TEXT DEFAULT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Akun awal administrator. Segera ganti kata sandi setelah login pertama.
INSERT INTO users (name,username,email,password_hash,role)
SELECT 'Administrator SIM-Tani','admin','admin@sim-tani.local',
'$2y$12$Vop5CQdeRtGrbFsymZY1E.HVdyM.9rAIF8Txuv3JLNnRHOmRyvABG','admin'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username='admin');

INSERT INTO system_settings(setting_key,setting_value) VALUES
('app_name','SIM-Tani'),('currency','IDR'),('low_stock_threshold','10')
ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value);

-- Mendukung nilai stok pecahan dan mencegah pasangan gudang-barang ganda.
ALTER TABLE stok_gudang MODIFY jumlah_stok DECIMAL(15,2) NOT NULL;
SET @has_unique := (SELECT COUNT(*) FROM information_schema.statistics WHERE table_schema=DATABASE() AND table_name='stok_gudang' AND index_name='uq_stok_gudang_barang');
SET @sql := IF(@has_unique=0,'ALTER TABLE stok_gudang ADD UNIQUE KEY uq_stok_gudang_barang (id_Gudang,id_barang)','SELECT 1');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;
