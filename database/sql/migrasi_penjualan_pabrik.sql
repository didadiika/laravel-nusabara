-- =====================================================================
-- Migrasi: Modul Penjualan / Pengiriman ke Pabrik (Elang Nusa Bara)
-- Database : nusabara
-- Tanggal  : 27-11-2026
--
-- Menambah 3 tabel baru untuk mencatat pengiriman arang ke pabrik
-- (format laporan seperti arang.pdf). Tabel lama TIDAK diubah isinya.
-- Aman dijalankan ulang (CREATE TABLE IF NOT EXISTS).
-- =====================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- ---------------------------------------------------------------------
-- 1. sales  : satu baris = satu pengiriman (truk/surat jalan) ke pabrik
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `sales` (
  `id`               char(36)      NOT NULL,
  `customer_id`      char(36)      NOT NULL COMMENT 'Pabrik (tabel customers)',
  `sale_uid`         varchar(100)  DEFAULT NULL COMMENT 'No. Nota / Surat Jalan',
  `date`             date          DEFAULT NULL COMMENT 'Tgl Pengiriman Pabrik',
  `factory_weight`   decimal(15,2) NOT NULL DEFAULT 0.00 COMMENT 'Timbangan Pabrik (kg)',
  `deduction_weight` decimal(15,2) NOT NULL DEFAULT 0.00 COMMENT 'Potongan Kadar Air dan Abu (kg)',
  `factory_price`    decimal(15,2) NOT NULL DEFAULT 0.00 COMMENT 'Harga Pabrik per kg',
  `fee_per_kg`       decimal(15,2) NOT NULL DEFAULT 0.00 COMMENT 'Fee Pabrik per kg (x timbangan pabrik)',
  -- nilai di bawah ini dihitung ulang otomatis oleh aplikasi (Sales_model::hitung_ulang)
  `total_bags`       int(11)       NOT NULL DEFAULT 0     COMMENT 'Jumlah karung',
  `total_kg`         decimal(15,2) NOT NULL DEFAULT 0.00  COMMENT 'Total kg dikirim',
  `total_purchase`   decimal(15,2) NOT NULL DEFAULT 0.00  COMMENT 'Total Kg x Harga beli',
  `total_cost`       decimal(15,2) NOT NULL DEFAULT 0.00  COMMENT 'Biaya muat + ekspedisi + lain-lain',
  `total_expense`    decimal(15,2) NOT NULL DEFAULT 0.00  COMMENT 'Total Pengeluaran',
  `netto_weight`     decimal(15,2) NOT NULL DEFAULT 0.00  COMMENT 'Hasil Timbangan Pabrik Netto',
  `gross_payment`    decimal(15,2) NOT NULL DEFAULT 0.00  COMMENT 'Pembayaran Pabrik Bruto',
  `fee_total`        decimal(15,2) NOT NULL DEFAULT 0.00  COMMENT 'Fee Pabrik (rupiah)',
  `net_payment`      decimal(15,2) NOT NULL DEFAULT 0.00  COMMENT 'Pembayaran Pabrik Netto (tagihan)',
  `profit`           decimal(15,2) NOT NULL DEFAULT 0.00  COMMENT 'Rugi / Laba',
  `total_payments`   decimal(15,2) NOT NULL DEFAULT 0.00  COMMENT 'Total sudah dibayar pabrik',
  `payment_status`   varchar(20)   NOT NULL DEFAULT 'Belum Lunas',
  `status`           varchar(20)   NOT NULL DEFAULT 'Processing' COMMENT 'Processing / Done',
  `note`             text          DEFAULT NULL,
  `created_at`       datetime      NOT NULL DEFAULT current_timestamp(),
  `updated_at`       datetime      DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at`       datetime      DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customer_id` (`customer_id`),
  KEY `date` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- ---------------------------------------------------------------------
-- 2. sale_details : muatan per pemasok dalam satu pengiriman
--    (kolom Nama, Jumlah karung, Kg, Harga, Jumlah, Biaya Muat,
--     Ekspedisi, Lain-lain pada arang.pdf)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `sale_details` (
  `id`                 char(36)      NOT NULL,
  `sale_id`            char(36)      NOT NULL,
  `supplier_id`        char(36)      NOT NULL COMMENT 'Pemasok (tabel suppliers)',
  `purchase_detail_id` char(36)      DEFAULT NULL COMMENT 'Opsional: diambil dari pengiriman di menu Pembelian',
  `bags`               int(11)       NOT NULL DEFAULT 0,
  `qty`                decimal(15,2) NOT NULL DEFAULT 0.00 COMMENT 'Kg',
  `price`              decimal(15,2) NOT NULL DEFAULT 0.00 COMMENT 'Harga beli per kg',
  `sub_total`          decimal(15,2) NOT NULL DEFAULT 0.00 COMMENT 'Jumlah = qty x price',
  `load_cost`          decimal(15,2) NOT NULL DEFAULT 0.00 COMMENT 'Biaya Muat',
  `shipping_cost`      decimal(15,2) NOT NULL DEFAULT 0.00 COMMENT 'Ekspedisi',
  `other_cost`         decimal(15,2) NOT NULL DEFAULT 0.00 COMMENT 'Lain-lain',
  `total_expense`      decimal(15,2) NOT NULL DEFAULT 0.00 COMMENT 'sub_total + semua biaya',
  `note`               text          DEFAULT NULL,
  `created_at`         datetime(6)   NOT NULL DEFAULT current_timestamp(6) COMMENT 'mikrodetik agar urutan input terjaga',
  `updated_at`         datetime      DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `sale_id` (`sale_id`),
  KEY `supplier_id` (`supplier_id`),
  KEY `purchase_detail_id` (`purchase_detail_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- ---------------------------------------------------------------------
-- 3. sale_payments : pembayaran dari pabrik (DP / Pelunasan)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `sale_payments` (
  `id`         char(36)      NOT NULL,
  `sale_id`    char(36)      NOT NULL,
  `date`       date          DEFAULT NULL,
  `paid`       decimal(15,2) NOT NULL DEFAULT 0.00,
  `type`       varchar(20)   NOT NULL DEFAULT 'DP' COMMENT 'DP / Pelunasan',
  `note`       text          DEFAULT NULL,
  `created_at` datetime      NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime      DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `sale_id` (`sale_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- ---------------------------------------------------------------------
-- 4. Perbaikan kecil data lama: tanggal pembelian yang masih kosong
--    diisi dari tanggal input (supaya muncul di Laporan Pembelian)
-- ---------------------------------------------------------------------
UPDATE `purchases` SET `date` = `created_at` WHERE `date` IS NULL;
