-- =====================================================
-- TABEL E-COMMERCE UNTUK CODEIGNITER 4 COMPANY PROFILE
-- =====================================================

-- -----------------------------------------------------
-- Table `products`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `products`;

CREATE TABLE `products` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(200) NOT NULL,
  `deskripsi` TEXT NULL,
  `harga` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  `stok` INT UNSIGNED NOT NULL DEFAULT 0,
  `kategori` VARCHAR(50) NULL,
  `status` ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE = InnoDB DEFAULT CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Insert dummy data products
INSERT INTO `products` (`nama`, `deskripsi`, `harga`, `stok`, `kategori`, `status`) VALUES
('Laptop ASUS VivoBook', 'Laptop ringan dengan prosesor Intel Core i5, RAM 8GB, SSD 512GB', 7500000.00, 15, 'Elektronik', 'aktif'),
('Mouse Logitech MX Master', 'Mouse wireless ergonomis untuk produktivitas tinggi', 1250000.00, 30, 'Aksesoris', 'aktif'),
('Keyboard Mechanical Keychron', 'Keyboard mechanical dengan switch brown, wireless', 1450000.00, 20, 'Aksesoris', 'aktif'),
('Monitor Samsung 24 inch', 'Monitor IPS Full HD 24 inch dengan fitur eye care', 1850000.00, 10, 'Elektronik', 'aktif'),
('Webcam Logitech C920', 'Webcam HD 1080p dengan autofocus', 950000.00, 25, 'Aksesoris', 'aktif'),
('USB Hub 7 Port', 'USB hub dengan 7 port dan power adapter', 250000.00, 50, 'Aksesoris', 'aktif'),
('Headset HyperX Cloud', 'Headset gaming dengan suara surround', 850000.00, 18, 'Audio', 'aktif'),
('SSD External 1TB', 'SSD portable 1TB dengan kecepatan tinggi', 1650000.00, 12, 'Storage', 'aktif'),
('Laptop Stand Aluminium', 'Stand laptop aluminium dengan adjustable height', 350000.00, 40, 'Aksesoris', 'aktif'),
('Cable Management Kit', 'Kit manajemen kabel lengkap', 125000.00, 100, 'Aksesoris', 'aktif');


-- -----------------------------------------------------
-- Table `orders`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `orders`;

CREATE TABLE `orders` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_order` VARCHAR(20) NOT NULL,
  `nama_customer` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `telepon` VARCHAR(20) NOT NULL,
  `alamat` TEXT NOT NULL,
  `total_harga` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  `status` ENUM('pending', 'diproses', 'dikirim', 'selesai', 'dibatalkan') NOT NULL DEFAULT 'pending',
  `catatan` TEXT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `kode_order_UNIQUE` (`kode_order` ASC)
) ENGINE = InnoDB DEFAULT CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci;


-- -----------------------------------------------------
-- Table `order_details`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `order_details`;

CREATE TABLE `order_details` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `nama_produk` VARCHAR(200) NOT NULL,
  `harga` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  `jumlah` INT UNSIGNED NOT NULL DEFAULT 1,
  `subtotal` DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `fk_order_details_order_idx` (`order_id` ASC),
  INDEX `fk_order_details_product_idx` (`product_id` ASC),
  CONSTRAINT `fk_order_details_order`
    FOREIGN KEY (`order_id`)
    REFERENCES `orders` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT `fk_order_details_product`
    FOREIGN KEY (`product_id`)
    REFERENCES `products` (`id`)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE = InnoDB DEFAULT CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci;
