-- ============================================
-- JALANKAN SQL INI DI phpMyAdmin atau MySQL
-- ============================================

-- Hapus tabel lama jika ada (HATI-HATI: data akan hilang!)
-- DROP TABLE IF EXISTS works;

-- Buat tabel works yang lengkap
CREATE TABLE IF NOT EXISTS `works` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `category` VARCHAR(100) NOT NULL,
  `subcategory` VARCHAR(100) DEFAULT NULL,
  `genre` VARCHAR(100) DEFAULT NULL,
  `synopsis` TEXT DEFAULT NULL,
  `content` LONGTEXT DEFAULT NULL,
  `cover_image` VARCHAR(255) DEFAULT NULL,
  `file_path` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('published', 'draft') DEFAULT 'published',
  `views` INT DEFAULT 0,
  `rating_total` DECIMAL(3,1) DEFAULT 0,
  `rating_count` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX(`user_id`),
  INDEX(`category`),
  INDEX(`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Jika tabel works sudah ada, tambah kolom yang kurang:
-- ALTER TABLE `works` ADD COLUMN `subcategory` VARCHAR(100) DEFAULT NULL;
-- ALTER TABLE `works` ADD COLUMN `genre` VARCHAR(100) DEFAULT NULL;
-- ALTER TABLE `works` ADD COLUMN `synopsis` TEXT DEFAULT NULL;
-- ALTER TABLE `works` ADD COLUMN `cover_image` VARCHAR(255) DEFAULT NULL;
-- ALTER TABLE `works` ADD COLUMN `file_path` VARCHAR(255) DEFAULT NULL;
-- ALTER TABLE `works` ADD COLUMN `status` ENUM('published', 'draft') DEFAULT 'published';
-- ALTER TABLE `works` ADD COLUMN `views` INT DEFAULT 0;
-- ALTER TABLE `works` ADD COLUMN `rating_total` DECIMAL(3,1) DEFAULT 0;
-- ALTER TABLE `works` ADD COLUMN `rating_count` INT DEFAULT 0;
-- ALTER TABLE `works` MODIFY COLUMN `content` LONGTEXT DEFAULT NULL;
