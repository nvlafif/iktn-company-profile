-- SQL for users table
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL
);

-- SQL for galeri table
CREATE TABLE `galeri` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(100) NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `lokasi` ENUM('Kantor','Lapangan') NOT NULL,
  `foto` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- SQL for berita table
CREATE TABLE `berita` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(100) NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `foto` VARCHAR(255) NOT NULL,
  `youtube` VARCHAR(255),
  `instagram` VARCHAR(255),
  `facebook` VARCHAR(255),
  `tiktok` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);