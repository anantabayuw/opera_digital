/*
 Navicat Premium Data Transfer

 Source Server         : local
 Source Server Type    : MySQL
 Source Server Version : 100432 (10.4.32-MariaDB)
 Source Host           : localhost:3306
 Source Schema         : opera_digital

 Target Server Type    : MySQL
 Target Server Version : 100432 (10.4.32-MariaDB)
 File Encoding         : 65001

 Date: 11/10/2026 19:06:37
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for banks
-- ----------------------------
DROP TABLE IF EXISTS `banks`;
CREATE TABLE `banks`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_bank` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `nama_bank` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `banks_nama_bank_unique`(`nama_bank` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 13 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of banks
-- ----------------------------
INSERT INTO `banks` VALUES (1, '008', 'Bank Mandiri', 'PT Bank Mandiri (Persero) Tbk', '2026-09-08 01:20:03', '2026-09-08 01:20:03');
INSERT INTO `banks` VALUES (2, '014', 'Bank BCA', 'PT Bank Central Asia Tbk', '2026-09-08 01:20:03', '2026-09-08 01:20:03');
INSERT INTO `banks` VALUES (3, '002', 'Bank BRI', 'PT Bank Rakyat Indonesia (Persero) Tbk', '2026-09-08 01:20:03', '2026-09-08 01:20:03');
INSERT INTO `banks` VALUES (4, '009', 'Bank BNI', 'PT Bank Negara Indonesia (Persero) Tbk', '2026-09-08 01:20:03', '2026-09-08 01:20:03');
INSERT INTO `banks` VALUES (5, '451', 'Bank Syariah Indonesia (BSI)', 'PT Bank Syariah Indonesia Tbk', '2026-09-08 01:20:03', '2026-09-08 01:20:03');
INSERT INTO `banks` VALUES (6, '200', 'Bank BTN', 'PT Bank Tabungan Negara (Persero) Tbk', '2026-09-08 01:20:03', '2026-09-08 01:20:03');
INSERT INTO `banks` VALUES (7, '022', 'Bank CIMB Niaga', 'PT Bank CIMB Niaga Tbk', '2026-09-08 01:20:03', '2026-09-08 01:20:03');
INSERT INTO `banks` VALUES (8, '013', 'Bank Permata', 'PT Bank Permata Tbk', '2026-09-08 01:20:03', '2026-09-08 01:20:03');
INSERT INTO `banks` VALUES (9, '111', 'Bank DKI', 'PT Bank DKI - Bank Pembangunan Daerah', '2026-09-08 01:20:03', '2026-09-08 01:20:03');
INSERT INTO `banks` VALUES (10, '114', 'Bank Jatim', 'PT Bank Pembangunan Daerah Jawa Timur Tbk', '2026-09-08 01:20:03', '2026-09-08 01:20:03');
INSERT INTO `banks` VALUES (11, '110', 'Bank BJB', 'PT Bank Pembangunan Daerah Jawa Barat dan Banten Tbk', '2026-09-08 01:20:03', '2026-09-08 01:20:03');

-- ----------------------------
-- Table structure for cache
-- ----------------------------
DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache`  (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`) USING BTREE,
  INDEX `cache_expiration_index`(`expiration` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of cache
-- ----------------------------

-- ----------------------------
-- Table structure for cache_locks
-- ----------------------------
DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks`  (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`) USING BTREE,
  INDEX `cache_locks_expiration_index`(`expiration` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of cache_locks
-- ----------------------------

-- ----------------------------
-- Table structure for failed_jobs
-- ----------------------------
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `failed_jobs_uuid_unique`(`uuid` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of failed_jobs
-- ----------------------------

-- ----------------------------
-- Table structure for job_batches
-- ----------------------------
DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches`  (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `cancelled_at` int NULL DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of job_batches
-- ----------------------------

-- ----------------------------
-- Table structure for jobs
-- ----------------------------
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED NULL DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `jobs_queue_index`(`queue` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 1 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of jobs
-- ----------------------------

-- ----------------------------
-- Table structure for kategori_permasalahans
-- ----------------------------
DROP TABLE IF EXISTS `kategori_permasalahans`;
CREATE TABLE `kategori_permasalahans`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_permasalahan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `kategori_permasalahans_nama_permasalahan_unique`(`nama_permasalahan` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 7 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of kategori_permasalahans
-- ----------------------------
INSERT INTO `kategori_permasalahans` VALUES (1, 'Fisik', 'Kendala pada progress/kondisi fisik pekerjaan di lapangan', '2026-09-09 03:54:56', '2026-09-09 03:54:56');
INSERT INTO `kategori_permasalahans` VALUES (2, 'Dokumen', 'Kelengkapan administrasi, SP2D, BAST, LPJ atau persuratan', '2026-09-09 03:54:56', '2026-09-09 03:54:56');
INSERT INTO `kategori_permasalahans` VALUES (3, 'Lambat', 'Keterlambatan jadwal / deviasi minus dari time schedule', '2026-09-09 03:54:56', '2026-09-09 03:54:56');
INSERT INTO `kategori_permasalahans` VALUES (4, 'Anggaran', 'Kekurangan pagu, revisi pos anggaran, atau keterlambatan pencairan', '2026-09-09 03:54:56', '2026-09-09 03:54:56');
INSERT INTO `kategori_permasalahans` VALUES (5, 'Kontrak', 'Addendum, perubahan ruang lingkup, atau masa berlaku kontrak', '2026-09-09 03:54:56', '2026-09-09 03:54:56');
INSERT INTO `kategori_permasalahans` VALUES (6, 'Penyedia', 'Kinerja vendor/rekanan, komitmen tenaga ahli, atau material', '2026-09-09 03:54:56', '2026-09-09 03:54:56');

-- ----------------------------
-- Table structure for kategori_rekenings
-- ----------------------------
DROP TABLE IF EXISTS `kategori_rekenings`;
CREATE TABLE `kategori_rekenings`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_kategori` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `nama_kategori` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `kategori_rekenings_kode_kategori_unique`(`kode_kategori` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of kategori_rekenings
-- ----------------------------
INSERT INTO `kategori_rekenings` VALUES (1, '5.1.02', 'Belanja Barang dan Jasa', 'Pengadaan barang operasional, perlengkapan kantor, dan jasa pihak ketiga', '2026-09-08 01:20:03', '2026-09-08 01:20:03');
INSERT INTO `kategori_rekenings` VALUES (3, '5.1.01', 'Belanja Pegawai', 'Gaji, tunjangan, dan honorarium pegawai operasional', '2026-09-08 01:20:03', '2026-09-08 01:20:03');
INSERT INTO `kategori_rekenings` VALUES (4, '5.1.03', 'Belanja Modal', 'Pengadaan aset tetap, peralatan komputer, server, mesin, dan infrastruktur', '2026-09-08 01:20:03', '2026-09-09 07:21:40');

-- ----------------------------
-- Table structure for kontraks
-- ----------------------------
DROP TABLE IF EXISTS `kontraks`;
CREATE TABLE `kontraks`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nomor_kontrak` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_kontrak` date NOT NULL,
  `rekanan_id` bigint UNSIGNED NULL DEFAULT NULL,
  `rekanan_nama_manual` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `rekanan_pimpinan_manual` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `rekanan_npwp_manual` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `rekanan_alamat_manual` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `rekanan_telepon_manual` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `rekanan_email_manual` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `rekanan_bank_manual` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `rekanan_rekening_manual` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `pagu_anggaran_id` bigint UNSIGNED NOT NULL,
  `nama_pekerjaan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai_kontrak` decimal(18, 2) NOT NULL,
  `jangka_waktu_mulai` date NULL DEFAULT NULL,
  `jangka_waktu_selesai` date NULL DEFAULT NULL,
  `status` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'berjalan',
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `kontraks_nomor_kontrak_unique`(`nomor_kontrak` ASC) USING BTREE,
  INDEX `kontraks_rekanan_id_foreign`(`rekanan_id` ASC) USING BTREE,
  INDEX `kontraks_pagu_anggaran_id_foreign`(`pagu_anggaran_id` ASC) USING BTREE,
  CONSTRAINT `kontraks_pagu_anggaran_id_foreign` FOREIGN KEY (`pagu_anggaran_id`) REFERENCES `pagu_anggarans` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `kontraks_rekanan_id_foreign` FOREIGN KEY (`rekanan_id`) REFERENCES `rekanans` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of kontraks
-- ----------------------------
INSERT INTO `kontraks` VALUES (3, 'xx', '2026-09-23', 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 71, 'Beli Keramik', 15000000.00, '2026-09-23', '2026-09-23', 'berjalan', NULL, '2026-09-23 06:54:42', '2026-09-23 06:54:42');
INSERT INTO `kontraks` VALUES (4, '002/SPK/OPERA/X/2026', '2026-10-03', 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 70, 'Pengadaan Barang', 150000000.00, '2026-10-03', '2026-10-03', 'berjalan', NULL, '2026-10-03 02:52:35', '2026-10-03 02:52:35');

-- ----------------------------
-- Table structure for mapping_histories
-- ----------------------------
DROP TABLE IF EXISTS `mapping_histories`;
CREATE TABLE `mapping_histories`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `type` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NULL DEFAULT NULL,
  `target_id` bigint UNSIGNED NOT NULL,
  `target_name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `action` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'update_mapping',
  `assigned_count` int NOT NULL DEFAULT 0,
  `assigned_rekenings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NULL,
  `catatan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `mapping_histories_user_id_foreign`(`user_id` ASC) USING BTREE,
  INDEX `mapping_histories_type_target_id_index`(`type` ASC, `target_id` ASC) USING BTREE,
  CONSTRAINT `mapping_histories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 10 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of mapping_histories
-- ----------------------------
INSERT INTO `mapping_histories` VALUES (1, 'pptk', 1, 6, 'dr. NURBAITI, Sp.THT-KL', 'update_mapping', 1, '[{\"id\":17,\"kode_rekening\":\"5.1.02.01.01.0037\",\"nama_rekening\":\"Belanja Obat-Obatan - Obat\",\"kategori\":\"Belanja Barang dan Jasa\"}]', 'Pembaruan mapping rekening belanja PPTK (1 rekening dipilih)', '127.0.0.1', '2026-09-24 05:33:49', '2026-09-24 05:33:49');
INSERT INTO `mapping_histories` VALUES (2, 'operator', 1, 12, 'EGGY INAIDI S.Kom', 'update_mapping', 1, '[{\"id\":30,\"kode_rekening\":\"5.1.02.02.01.0030\",\"nama_rekening\":\"Belanja Jasa Tenaga Kebersihan\",\"kategori\":null}]', 'Pembaruan mapping rekening belanja Operator (1 rekening dipilih)', '127.0.0.1', '2026-09-24 05:35:11', '2026-09-24 05:35:11');
INSERT INTO `mapping_histories` VALUES (3, 'operator', 1, 12, 'EGGY INAIDI S.Kom', 'update_mapping', 2, '[{\"id\":30,\"kode_rekening\":\"5.1.02.02.01.0030\",\"nama_rekening\":\"Belanja Jasa Tenaga Kebersihan\",\"kategori\":null},{\"id\":56,\"kode_rekening\":\"5.1.02.03.02.0405\",\"nama_rekening\":\"Belanja Pemeliharaan Komputer-Komputer Unit-Personal Computer\",\"kategori\":null}]', 'Pembaruan mapping rekening belanja Operator (2 rekening dipilih)', '127.0.0.1', '2026-09-24 05:35:41', '2026-09-24 05:35:41');
INSERT INTO `mapping_histories` VALUES (4, 'operator', 1, 12, 'EGGY INAIDI S.Kom', 'update_mapping', 3, '[{\"id\":30,\"kode_rekening\":\"5.1.02.02.01.0030\",\"nama_rekening\":\"Belanja Jasa Tenaga Kebersihan\",\"kategori\":null},{\"id\":56,\"kode_rekening\":\"5.1.02.03.02.0405\",\"nama_rekening\":\"Belanja Pemeliharaan Komputer-Komputer Unit-Personal Computer\",\"kategori\":null},{\"id\":66,\"kode_rekening\":\"5.2.02.10.01.0002\",\"nama_rekening\":\"Belanja Modal Personal Computer\",\"kategori\":null}]', 'Pembaruan mapping rekening belanja Operator (3 rekening dipilih)', '127.0.0.1', '2026-09-24 05:35:48', '2026-09-24 05:35:48');
INSERT INTO `mapping_histories` VALUES (5, 'operator', 1, 12, 'EGGY INAIDI S.Kom', 'update_mapping', 4, '[{\"id\":30,\"kode_rekening\":\"5.1.02.02.01.0030\",\"nama_rekening\":\"Belanja Jasa Tenaga Kebersihan\",\"kategori\":null},{\"id\":56,\"kode_rekening\":\"5.1.02.03.02.0405\",\"nama_rekening\":\"Belanja Pemeliharaan Komputer-Komputer Unit-Personal Computer\",\"kategori\":null},{\"id\":66,\"kode_rekening\":\"5.2.02.10.01.0002\",\"nama_rekening\":\"Belanja Modal Personal Computer\",\"kategori\":null},{\"id\":67,\"kode_rekening\":\"5.2.02.10.02.0003\",\"nama_rekening\":\"Belanja Modal Peralatan Personal Computer\",\"kategori\":null}]', 'Pembaruan mapping rekening belanja Operator (4 rekening dipilih)', '127.0.0.1', '2026-09-24 05:35:55', '2026-09-24 05:35:55');
INSERT INTO `mapping_histories` VALUES (6, 'operator', 1, 12, 'EGGY INAIDI S.Kom', 'update_mapping', 5, '[{\"id\":30,\"kode_rekening\":\"5.1.02.02.01.0030\",\"nama_rekening\":\"Belanja Jasa Tenaga Kebersihan\",\"kategori\":null},{\"id\":56,\"kode_rekening\":\"5.1.02.03.02.0405\",\"nama_rekening\":\"Belanja Pemeliharaan Komputer-Komputer Unit-Personal Computer\",\"kategori\":null},{\"id\":66,\"kode_rekening\":\"5.2.02.10.01.0002\",\"nama_rekening\":\"Belanja Modal Personal Computer\",\"kategori\":null},{\"id\":67,\"kode_rekening\":\"5.2.02.10.02.0003\",\"nama_rekening\":\"Belanja Modal Peralatan Personal Computer\",\"kategori\":null},{\"id\":69,\"kode_rekening\":\"5.2.02.10.02.0005\",\"nama_rekening\":\"Belanja Modal Komputer Server\",\"kategori\":null}]', 'Pembaruan mapping rekening belanja Operator (5 rekening dipilih)', '127.0.0.1', '2026-09-24 05:36:03', '2026-09-24 05:36:03');
INSERT INTO `mapping_histories` VALUES (7, 'operator', 1, 12, 'EGGY INAIDI S.Kom', 'update_mapping', 5, '[{\"id\":30,\"kode_rekening\":\"5.1.02.02.01.0030\",\"nama_rekening\":\"Belanja Jasa Tenaga Kebersihan\",\"kategori\":null},{\"id\":56,\"kode_rekening\":\"5.1.02.03.02.0405\",\"nama_rekening\":\"Belanja Pemeliharaan Komputer-Komputer Unit-Personal Computer\",\"kategori\":null},{\"id\":66,\"kode_rekening\":\"5.2.02.10.01.0002\",\"nama_rekening\":\"Belanja Modal Personal Computer\",\"kategori\":null},{\"id\":67,\"kode_rekening\":\"5.2.02.10.02.0003\",\"nama_rekening\":\"Belanja Modal Peralatan Personal Computer\",\"kategori\":null},{\"id\":69,\"kode_rekening\":\"5.2.02.10.02.0005\",\"nama_rekening\":\"Belanja Modal Komputer Server\",\"kategori\":null}]', 'Pembaruan mapping rekening belanja Operator (5 rekening dipilih)', '127.0.0.1', '2026-09-24 05:36:06', '2026-09-24 05:36:06');
INSERT INTO `mapping_histories` VALUES (8, 'operator', 1, 4, 'BAHTIAR MULYA N, S.Kom', 'update_mapping', 1, '[{\"id\":11,\"kode_rekening\":\"5.1.02.01.01.0012\",\"nama_rekening\":\"Belanja Bahan-Bahan Lainnya\",\"kategori\":\"Belanja Barang dan Jasa\"}]', 'Pembaruan mapping rekening belanja Operator (1 rekening dipilih)', '127.0.0.1', '2026-09-25 01:32:01', '2026-09-25 01:32:01');
INSERT INTO `mapping_histories` VALUES (9, 'operator', 1, 4, 'BAHTIAR MULYA N, S.Kom', 'update_mapping', 2, '[{\"id\":11,\"kode_rekening\":\"5.1.02.01.01.0012\",\"nama_rekening\":\"Belanja Bahan-Bahan Lainnya\",\"kategori\":\"Belanja Barang dan Jasa\"},{\"id\":42,\"kode_rekening\":\"5.1.02.02.01.0069\",\"nama_rekening\":\"Belanja Pengolahan Air Limbah\",\"kategori\":null}]', 'Pembaruan mapping rekening belanja Operator (2 rekening dipilih)', '127.0.0.1', '2026-09-25 01:32:10', '2026-09-25 01:32:10');

-- ----------------------------
-- Table structure for migrations
-- ----------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 19 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of migrations
-- ----------------------------
INSERT INTO `migrations` VALUES (1, '0001_01_01_000000_create_users_table', 1);
INSERT INTO `migrations` VALUES (2, '0001_01_01_000001_create_cache_table', 1);
INSERT INTO `migrations` VALUES (3, '0001_01_01_000002_create_jobs_table', 1);
INSERT INTO `migrations` VALUES (4, '2026_09_04_000000_create_kategori_rekenings_table', 1);
INSERT INTO `migrations` VALUES (5, '2026_09_04_000001_create_rekening_belanjas_table', 1);
INSERT INTO `migrations` VALUES (6, '2026_09_04_000002_create_pagu_anggarans_table', 1);
INSERT INTO `migrations` VALUES (7, '2026_09_04_000003_create_rekanans_table', 1);
INSERT INTO `migrations` VALUES (8, '2026_09_04_000004_create_kontraks_table', 1);
INSERT INTO `migrations` VALUES (9, '2026_09_04_000005_create_realisasi_anggarans_table', 1);
INSERT INTO `migrations` VALUES (10, '2026_09_04_000006_create_banks_table', 1);
INSERT INTO `migrations` VALUES (11, '2026_09_04_000007_add_bank_id_to_rekanans_table', 1);
INSERT INTO `migrations` VALUES (12, '2026_09_06_000001_create_profil_perusahaans_table', 1);
INSERT INTO `migrations` VALUES (13, '2026_09_06_000002_add_realisasi_fisik_to_realisasi_anggarans_table', 1);
INSERT INTO `migrations` VALUES (14, '2026_09_08_000001_create_pergeseran_pagus_table', 1);
INSERT INTO `migrations` VALUES (15, '2026_09_09_000001_make_rekanan_id_nullable_and_add_manual_rekanan_to_kontraks_table', 2);
INSERT INTO `migrations` VALUES (16, '2026_09_09_000002_create_kategori_permasalahans_and_add_to_realisasi_anggarans_table', 3);
INSERT INTO `migrations` VALUES (17, '2026_09_23_000001_create_pptks_table', 4);
INSERT INTO `migrations` VALUES (18, '2026_09_24_000001_create_mapping_rekening_belanjas_tables', 5);

-- ----------------------------
-- Table structure for operator_rekening_belanjas
-- ----------------------------
DROP TABLE IF EXISTS `operator_rekening_belanjas`;
CREATE TABLE `operator_rekening_belanjas`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `rekening_belanja_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `user_rek_unique`(`user_id` ASC, `rekening_belanja_id` ASC) USING BTREE,
  INDEX `operator_rekening_belanjas_rekening_belanja_id_foreign`(`rekening_belanja_id` ASC) USING BTREE,
  CONSTRAINT `operator_rekening_belanjas_rekening_belanja_id_foreign` FOREIGN KEY (`rekening_belanja_id`) REFERENCES `rekening_belanjas` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `operator_rekening_belanjas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 8 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of operator_rekening_belanjas
-- ----------------------------
INSERT INTO `operator_rekening_belanjas` VALUES (1, 12, 30, '2026-09-24 05:35:11', '2026-09-24 05:35:11');
INSERT INTO `operator_rekening_belanjas` VALUES (2, 12, 56, '2026-09-24 05:35:41', '2026-09-24 05:35:41');
INSERT INTO `operator_rekening_belanjas` VALUES (3, 12, 66, '2026-09-24 05:35:48', '2026-09-24 05:35:48');
INSERT INTO `operator_rekening_belanjas` VALUES (4, 12, 67, '2026-09-24 05:35:55', '2026-09-24 05:35:55');
INSERT INTO `operator_rekening_belanjas` VALUES (5, 12, 69, '2026-09-24 05:36:03', '2026-09-24 05:36:03');
INSERT INTO `operator_rekening_belanjas` VALUES (6, 4, 11, '2026-09-25 01:32:01', '2026-09-25 01:32:01');
INSERT INTO `operator_rekening_belanjas` VALUES (7, 4, 42, '2026-09-25 01:32:10', '2026-09-25 01:32:10');

-- ----------------------------
-- Table structure for pagu_anggarans
-- ----------------------------
DROP TABLE IF EXISTS `pagu_anggarans`;
CREATE TABLE `pagu_anggarans`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tahun_anggaran` varchar(4) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `rekening_belanja_id` bigint UNSIGNED NOT NULL,
  `jumlah_pagu` decimal(18, 2) NOT NULL DEFAULT 0.00,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `pagu_anggarans_rekening_belanja_id_foreign`(`rekening_belanja_id` ASC) USING BTREE,
  CONSTRAINT `pagu_anggarans_rekening_belanja_id_foreign` FOREIGN KEY (`rekening_belanja_id`) REFERENCES `rekening_belanjas` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 72 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of pagu_anggarans
-- ----------------------------
INSERT INTO `pagu_anggarans` VALUES (5, '2026', 5, 49500000000.00, NULL, '2026-09-09 07:32:23', '2026-09-09 07:32:23');
INSERT INTO `pagu_anggarans` VALUES (6, '2026', 6, 500000000.00, NULL, '2026-09-09 07:32:41', '2026-09-09 07:32:41');
INSERT INTO `pagu_anggarans` VALUES (7, '2026', 7, 110000000.00, NULL, '2026-09-09 07:33:43', '2026-09-09 07:33:43');
INSERT INTO `pagu_anggarans` VALUES (8, '2026', 8, 225000000.00, NULL, '2026-09-09 07:34:39', '2026-09-09 07:34:39');
INSERT INTO `pagu_anggarans` VALUES (9, '2026', 9, 20000000.00, NULL, '2026-09-09 07:36:01', '2026-09-09 07:36:01');
INSERT INTO `pagu_anggarans` VALUES (10, '2026', 10, 120000000.00, NULL, '2026-09-09 07:37:02', '2026-09-09 07:37:02');
INSERT INTO `pagu_anggarans` VALUES (11, '2026', 11, 1000000000.00, NULL, '2026-09-09 07:39:21', '2026-09-09 07:39:21');
INSERT INTO `pagu_anggarans` VALUES (12, '2026', 12, 500000000.00, NULL, '2026-09-09 07:40:11', '2026-09-09 07:40:11');
INSERT INTO `pagu_anggarans` VALUES (13, '2026', 13, 500000000.00, NULL, '2026-09-09 07:43:39', '2026-09-09 07:43:39');
INSERT INTO `pagu_anggarans` VALUES (14, '2026', 14, 10000000.00, NULL, '2026-09-09 07:44:33', '2026-09-09 07:44:33');
INSERT INTO `pagu_anggarans` VALUES (15, '2026', 15, 200000000.00, NULL, '2026-09-09 07:46:17', '2026-09-09 07:46:17');
INSERT INTO `pagu_anggarans` VALUES (16, '2026', 16, 50000000.00, NULL, '2026-09-09 07:49:01', '2026-09-09 07:49:01');
INSERT INTO `pagu_anggarans` VALUES (17, '2026', 16, 750000000.00, NULL, '2026-09-09 07:52:38', '2026-09-09 07:52:38');
INSERT INTO `pagu_anggarans` VALUES (18, '2026', 17, 53550000000.00, NULL, '2026-09-09 07:57:43', '2026-09-09 07:57:43');
INSERT INTO `pagu_anggarans` VALUES (19, '2026', 18, 13260000000.00, NULL, '2026-09-09 07:58:49', '2026-09-09 07:58:49');
INSERT INTO `pagu_anggarans` VALUES (20, '2026', 19, 75000000.00, NULL, '2026-09-09 08:00:14', '2026-09-09 08:00:14');
INSERT INTO `pagu_anggarans` VALUES (21, '2026', 20, 15000000.00, NULL, '2026-09-09 08:01:11', '2026-09-09 08:01:11');
INSERT INTO `pagu_anggarans` VALUES (22, '2026', 21, 200000000.00, NULL, '2026-09-09 08:46:19', '2026-09-09 08:46:19');
INSERT INTO `pagu_anggarans` VALUES (23, '2026', 22, 3250000000.00, NULL, '2026-09-09 08:47:04', '2026-09-09 08:47:04');
INSERT INTO `pagu_anggarans` VALUES (24, '2026', 23, 100000000.00, NULL, '2026-09-09 08:47:56', '2026-09-09 08:47:56');
INSERT INTO `pagu_anggarans` VALUES (25, '2026', 24, 260000000.00, NULL, '2026-09-09 08:48:31', '2026-09-09 08:48:31');
INSERT INTO `pagu_anggarans` VALUES (26, '2026', 25, 1000000000.00, NULL, '2026-09-09 08:50:19', '2026-09-09 08:50:19');
INSERT INTO `pagu_anggarans` VALUES (27, '2026', 26, 1440000000.00, NULL, '2026-09-09 08:50:47', '2026-09-09 08:50:47');
INSERT INTO `pagu_anggarans` VALUES (28, '2026', 27, 360000000.00, NULL, '2026-09-09 08:51:35', '2026-09-09 08:51:35');
INSERT INTO `pagu_anggarans` VALUES (29, '2026', 28, 1025000000.00, NULL, '2026-09-09 08:52:27', '2026-09-09 08:52:27');
INSERT INTO `pagu_anggarans` VALUES (30, '2026', 29, 200000000.00, NULL, '2026-09-09 08:53:23', '2026-09-09 08:53:23');
INSERT INTO `pagu_anggarans` VALUES (31, '2026', 30, 3330000000.00, NULL, '2026-09-09 08:54:06', '2026-09-09 08:54:06');
INSERT INTO `pagu_anggarans` VALUES (32, '2026', 31, 60000000.00, NULL, '2026-09-09 08:54:42', '2026-09-09 08:54:42');
INSERT INTO `pagu_anggarans` VALUES (33, '2026', 32, 5000000.00, NULL, '2026-09-09 08:55:11', '2026-09-09 08:55:11');
INSERT INTO `pagu_anggarans` VALUES (34, '2026', 33, 300000000.00, NULL, '2026-09-09 08:55:56', '2026-09-09 08:55:56');
INSERT INTO `pagu_anggarans` VALUES (35, '2026', 34, 15000000.00, NULL, '2026-09-09 08:56:19', '2026-09-09 08:56:19');
INSERT INTO `pagu_anggarans` VALUES (36, '2026', 35, 275000000.00, NULL, '2026-09-09 08:56:49', '2026-09-09 08:56:49');
INSERT INTO `pagu_anggarans` VALUES (37, '2026', 36, 40000000.00, NULL, '2026-09-09 08:57:18', '2026-09-09 08:57:18');
INSERT INTO `pagu_anggarans` VALUES (38, '2026', 37, 170000000.00, NULL, '2026-09-09 08:57:53', '2026-09-09 08:57:53');
INSERT INTO `pagu_anggarans` VALUES (39, '2026', 38, 3300000000.00, NULL, '2026-09-09 08:58:18', '2026-09-09 08:58:18');
INSERT INTO `pagu_anggarans` VALUES (40, '2026', 39, 765000000.00, NULL, '2026-09-09 08:59:08', '2026-09-09 08:59:08');
INSERT INTO `pagu_anggarans` VALUES (41, '2026', 40, 10000000.00, NULL, '2026-09-09 09:00:01', '2026-09-09 09:00:01');
INSERT INTO `pagu_anggarans` VALUES (42, '2026', 41, 400000000.00, NULL, '2026-09-09 09:00:46', '2026-09-09 09:00:46');
INSERT INTO `pagu_anggarans` VALUES (43, '2026', 42, 650000000.00, NULL, '2026-09-09 09:02:22', '2026-09-09 09:02:22');
INSERT INTO `pagu_anggarans` VALUES (44, '2026', 43, 10700000000.00, NULL, '2026-09-09 09:02:56', '2026-09-09 09:02:56');
INSERT INTO `pagu_anggarans` VALUES (45, '2026', 44, 100000000.00, NULL, '2026-09-09 09:03:36', '2026-09-09 09:03:36');
INSERT INTO `pagu_anggarans` VALUES (46, '2026', 45, 100000000.00, NULL, '2026-09-09 09:04:18', '2026-09-09 09:04:18');
INSERT INTO `pagu_anggarans` VALUES (47, '2026', 46, 1200000000.00, NULL, '2026-09-09 09:04:49', '2026-09-09 09:04:49');
INSERT INTO `pagu_anggarans` VALUES (48, '2026', 47, 10200000000.00, NULL, '2026-09-09 09:05:40', '2026-09-09 09:05:40');
INSERT INTO `pagu_anggarans` VALUES (49, '2026', 48, 6800000000.00, NULL, '2026-09-09 09:06:12', '2026-09-09 09:06:12');
INSERT INTO `pagu_anggarans` VALUES (50, '2026', 49, 1800000000.00, NULL, '2026-09-09 09:06:41', '2026-09-09 09:06:41');
INSERT INTO `pagu_anggarans` VALUES (51, '2026', 50, 100000000.00, NULL, '2026-09-09 09:07:11', '2026-09-09 09:07:11');
INSERT INTO `pagu_anggarans` VALUES (52, '2026', 51, 180000000.00, NULL, '2026-09-09 09:07:43', '2026-09-09 09:07:43');
INSERT INTO `pagu_anggarans` VALUES (53, '2026', 52, 80000000.00, NULL, '2026-09-09 09:08:22', '2026-09-09 09:08:22');
INSERT INTO `pagu_anggarans` VALUES (54, '2026', 53, 310000000.00, NULL, '2026-09-09 09:09:28', '2026-09-09 09:09:28');
INSERT INTO `pagu_anggarans` VALUES (55, '2026', 54, 2700000000.00, NULL, '2026-09-09 09:10:02', '2026-09-09 09:10:02');
INSERT INTO `pagu_anggarans` VALUES (56, '2026', 55, 240000000.00, NULL, '2026-09-09 09:10:35', '2026-09-09 09:10:35');
INSERT INTO `pagu_anggarans` VALUES (57, '2026', 56, 180000000.00, NULL, '2026-09-09 09:11:15', '2026-09-09 09:11:15');
INSERT INTO `pagu_anggarans` VALUES (58, '2026', 57, 1700000000.00, NULL, '2026-09-09 09:11:42', '2026-09-09 09:11:42');
INSERT INTO `pagu_anggarans` VALUES (59, '2026', 58, 100000000.00, NULL, '2026-09-09 09:12:57', '2026-09-09 09:12:57');
INSERT INTO `pagu_anggarans` VALUES (60, '2026', 59, 270000000.00, NULL, '2026-09-09 09:13:46', '2026-09-09 09:13:46');
INSERT INTO `pagu_anggarans` VALUES (61, '2026', 60, 200000000.00, NULL, '2026-09-09 09:14:20', '2026-09-09 09:14:20');
INSERT INTO `pagu_anggarans` VALUES (63, '2026', 62, 50000000.00, NULL, '2026-09-09 09:16:54', '2026-09-09 09:16:54');
INSERT INTO `pagu_anggarans` VALUES (64, '2026', 63, 50000000.00, NULL, '2026-09-09 09:17:24', '2026-09-09 09:17:24');
INSERT INTO `pagu_anggarans` VALUES (65, '2026', 64, 200000000.00, NULL, '2026-09-09 09:17:55', '2026-09-09 09:17:55');
INSERT INTO `pagu_anggarans` VALUES (66, '2026', 65, 1050000000.00, NULL, '2026-09-09 09:18:28', '2026-09-09 09:18:28');
INSERT INTO `pagu_anggarans` VALUES (67, '2026', 66, 200000000.00, NULL, '2026-09-09 09:18:51', '2026-09-09 09:18:51');
INSERT INTO `pagu_anggarans` VALUES (68, '2026', 67, 200000000.00, NULL, '2026-09-09 09:19:18', '2026-09-09 09:19:18');
INSERT INTO `pagu_anggarans` VALUES (69, '2026', 68, 0.00, NULL, '2026-09-09 09:19:38', '2026-09-09 09:19:38');
INSERT INTO `pagu_anggarans` VALUES (70, '2026', 69, 700000000.00, NULL, '2026-09-09 09:20:04', '2026-09-09 09:20:04');
INSERT INTO `pagu_anggarans` VALUES (71, '2026', 70, 50000000.00, NULL, '2026-09-09 09:23:05', '2026-09-09 09:23:05');

-- ----------------------------
-- Table structure for password_reset_tokens
-- ----------------------------
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens`  (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of password_reset_tokens
-- ----------------------------

-- ----------------------------
-- Table structure for pergeseran_pagus
-- ----------------------------
DROP TABLE IF EXISTS `pergeseran_pagus`;
CREATE TABLE `pergeseran_pagus`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nomor_pergeseran` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_pergeseran` date NOT NULL,
  `realisasi_anggaran_id` bigint UNSIGNED NULL DEFAULT NULL,
  `pagu_anggaran_asal_id` bigint UNSIGNED NOT NULL,
  `pagu_anggaran_tujuan_id` bigint UNSIGNED NOT NULL,
  `nominal_pergeseran` decimal(18, 2) NOT NULL,
  `dasar_pergeseran` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `bukti_dokumen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `pergeseran_pagus_nomor_pergeseran_unique`(`nomor_pergeseran` ASC) USING BTREE,
  INDEX `pergeseran_pagus_realisasi_anggaran_id_foreign`(`realisasi_anggaran_id` ASC) USING BTREE,
  INDEX `pergeseran_pagus_pagu_anggaran_asal_id_foreign`(`pagu_anggaran_asal_id` ASC) USING BTREE,
  INDEX `pergeseran_pagus_pagu_anggaran_tujuan_id_foreign`(`pagu_anggaran_tujuan_id` ASC) USING BTREE,
  CONSTRAINT `pergeseran_pagus_pagu_anggaran_asal_id_foreign` FOREIGN KEY (`pagu_anggaran_asal_id`) REFERENCES `pagu_anggarans` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `pergeseran_pagus_pagu_anggaran_tujuan_id_foreign` FOREIGN KEY (`pagu_anggaran_tujuan_id`) REFERENCES `pagu_anggarans` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `pergeseran_pagus_realisasi_anggaran_id_foreign` FOREIGN KEY (`realisasi_anggaran_id`) REFERENCES `realisasi_anggarans` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 3 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of pergeseran_pagus
-- ----------------------------

-- ----------------------------
-- Table structure for pptk_rekening_belanjas
-- ----------------------------
DROP TABLE IF EXISTS `pptk_rekening_belanjas`;
CREATE TABLE `pptk_rekening_belanjas`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `pptk_id` bigint UNSIGNED NOT NULL,
  `rekening_belanja_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `pptk_rek_unique`(`pptk_id` ASC, `rekening_belanja_id` ASC) USING BTREE,
  INDEX `pptk_rekening_belanjas_rekening_belanja_id_foreign`(`rekening_belanja_id` ASC) USING BTREE,
  CONSTRAINT `pptk_rekening_belanjas_pptk_id_foreign` FOREIGN KEY (`pptk_id`) REFERENCES `pptks` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `pptk_rekening_belanjas_rekening_belanja_id_foreign` FOREIGN KEY (`rekening_belanja_id`) REFERENCES `rekening_belanjas` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of pptk_rekening_belanjas
-- ----------------------------
INSERT INTO `pptk_rekening_belanjas` VALUES (1, 6, 17, '2026-09-24 05:33:49', '2026-09-24 05:33:49');

-- ----------------------------
-- Table structure for pptks
-- ----------------------------
DROP TABLE IF EXISTS `pptks`;
CREATE TABLE `pptks`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nip` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 7 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of pptks
-- ----------------------------
INSERT INTO `pptks` VALUES (1, 'EKO SISTYAWAN, S.Kep., Ns, MM', '', NULL, NULL, NULL);
INSERT INTO `pptks` VALUES (2, 'IMAM SAFII, S.Kep., Ns., MH.', '', NULL, NULL, NULL);
INSERT INTO `pptks` VALUES (3, 'NUR HANIFAH, ST., Msi', '', NULL, NULL, NULL);
INSERT INTO `pptks` VALUES (4, 'SRI HADIYANTO, SH.', '', NULL, NULL, NULL);
INSERT INTO `pptks` VALUES (5, 'WASITO KRISTANTO, ST, M.Si', '', NULL, NULL, NULL);
INSERT INTO `pptks` VALUES (6, 'dr. NURBAITI, Sp.THT-KL', '', NULL, NULL, NULL);

-- ----------------------------
-- Table structure for profil_perusahaans
-- ----------------------------
DROP TABLE IF EXISTS `profil_perusahaans`;
CREATE TABLE `profil_perusahaans`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_instansi_atas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PEMERINTAH REPUBLIK INDONESIA',
  `nama_perusahaan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'SISTEM INFORMASI MONITORING REALISASI ANGGARAN (OPERA DIGITAL)',
  `nama_aplikasi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'OPERA DIGITAL',
  `alamat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `no_telepon` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `fax` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `website` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `nama_ppk` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Ir. H. AHMAD FAUZI, M.M., M.Kom.',
  `nip_ppk` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '19850612 201001 1 008',
  `jabatan_ppk` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pejabat Pembuat Komitmen (PPK)',
  `kota_surat` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Jakarta',
  `logo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of profil_perusahaans
-- ----------------------------
INSERT INTO `profil_perusahaans` VALUES (1, 'PEMERINTAH KOTA TEGAL', 'Rumah Sakit Umum Daerah Kardinah', 'RSUD Kardinah', 'Gedung Perkantoran Pemerintah, Jl. Protokol No. 12, Jakarta Pusat 10110', '(021) 555-0199', '(021) 555-0198', 'info@opera.digital', 'www.opera.digital', 'Ir. H. Ananta Bayu Wahyuadi,S.Kom., M.M., M.Kom.', '19850612 201001 1 008', 'Pejabat Pembuat Komitmen (PPK)', 'Kota Tegal', 'logos/Z7EkU3ZGbscx4KnpubvEiTgkR98QXh8rRbM7psU5.png', '2026-09-08 01:20:03', '2026-09-24 06:49:25');

-- ----------------------------
-- Table structure for realisasi_anggarans
-- ----------------------------
DROP TABLE IF EXISTS `realisasi_anggarans`;
CREATE TABLE `realisasi_anggarans`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nomor_realisasi` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_realisasi` date NOT NULL,
  `pagu_anggaran_id` bigint UNSIGNED NOT NULL,
  `kontrak_id` bigint UNSIGNED NULL DEFAULT NULL,
  `rekanan_id` bigint UNSIGNED NULL DEFAULT NULL,
  `jumlah_realisasi` decimal(18, 2) NOT NULL,
  `realisasi_fisik_persen` decimal(5, 2) NULL DEFAULT 0.00,
  `realisasi_fisik_uraian` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `kategori_permasalahan_id` bigint UNSIGNED NULL DEFAULT NULL,
  `permasalahan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `uraian_permasalahan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `jenis_pembayaran` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `bukti_dokumen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `realisasi_anggarans_nomor_realisasi_unique`(`nomor_realisasi` ASC) USING BTREE,
  INDEX `realisasi_anggarans_pagu_anggaran_id_foreign`(`pagu_anggaran_id` ASC) USING BTREE,
  INDEX `realisasi_anggarans_kontrak_id_foreign`(`kontrak_id` ASC) USING BTREE,
  INDEX `realisasi_anggarans_rekanan_id_foreign`(`rekanan_id` ASC) USING BTREE,
  INDEX `realisasi_anggarans_kategori_permasalahan_id_foreign`(`kategori_permasalahan_id` ASC) USING BTREE,
  CONSTRAINT `realisasi_anggarans_kategori_permasalahan_id_foreign` FOREIGN KEY (`kategori_permasalahan_id`) REFERENCES `kategori_permasalahans` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT,
  CONSTRAINT `realisasi_anggarans_kontrak_id_foreign` FOREIGN KEY (`kontrak_id`) REFERENCES `kontraks` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT,
  CONSTRAINT `realisasi_anggarans_pagu_anggaran_id_foreign` FOREIGN KEY (`pagu_anggaran_id`) REFERENCES `pagu_anggarans` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `realisasi_anggarans_rekanan_id_foreign` FOREIGN KEY (`rekanan_id`) REFERENCES `rekanans` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 6 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of realisasi_anggarans
-- ----------------------------
INSERT INTO `realisasi_anggarans` VALUES (5, 'xccxcxc', '2026-10-03', 70, 4, 3, 25000000.00, 100.00, '100', 1, 'Fisik', NULL, 'Sudah Membayar', NULL, 'bukti_realisasi/b9FtfmB9Yv9W0BWoJS8Kqq7heR0A9Pkd8AjK0fsn.png', '2026-10-03 02:53:20', '2026-10-03 02:53:20');

-- ----------------------------
-- Table structure for rekanans
-- ----------------------------
DROP TABLE IF EXISTS `rekanans`;
CREATE TABLE `rekanans`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_perusahaan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_pimpinan` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `npwp` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `alamat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `no_telepon` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `bank_id` bigint UNSIGNED NULL DEFAULT NULL,
  `bank` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `nomor_rekening` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `rekanans_bank_id_foreign`(`bank_id` ASC) USING BTREE,
  CONSTRAINT `rekanans_bank_id_foreign` FOREIGN KEY (`bank_id`) REFERENCES `banks` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of rekanans
-- ----------------------------
INSERT INTO `rekanans` VALUES (1, 'PT. Sinergi Media Digital', 'Budi Santoso, S.Kom', '01.234.567.8-123.000', 'Jl. Sudirman No. 45, Jakarta Pusat', '021-5551234', 'contact@sinergimedia.co.id', 1, 'Bank Mandiri', '123-00-9876543-2', '2026-09-08 01:20:03', '2026-09-08 01:20:03');
INSERT INTO `rekanans` VALUES (2, 'CV. Prima Karya Mandiri', 'Ir. Hendra Wijaya', '02.345.678.9-234.000', 'Jl. Gatot Subroto Kav. 12, Jakarta Selatan', '021-7774567', 'sales@primakarya.id', 2, 'Bank BCA', '882-019-2311', '2026-09-08 01:20:03', '2026-09-08 01:20:03');
INSERT INTO `rekanans` VALUES (3, 'PT. Global Solusi Informatika', 'Rina Marlina, M.T.', '03.456.789.0-345.000', 'Jl. HR Rasuna Said Blok X, Jakarta Selatan', '021-8889900', 'info@globalsolusi.com', 3, 'Bank BRI', '0341-01-002345-50-8', '2026-09-08 01:20:03', '2026-09-08 01:20:03');

-- ----------------------------
-- Table structure for rekening_belanjas
-- ----------------------------
DROP TABLE IF EXISTS `rekening_belanjas`;
CREATE TABLE `rekening_belanjas`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_rekening` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_rekening` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori_rekening_id` bigint UNSIGNED NULL DEFAULT NULL,
  `kategori` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `rekening_belanjas_kode_rekening_unique`(`kode_rekening` ASC) USING BTREE,
  INDEX `rekening_belanjas_kategori_rekening_id_foreign`(`kategori_rekening_id` ASC) USING BTREE,
  CONSTRAINT `rekening_belanjas_kategori_rekening_id_foreign` FOREIGN KEY (`kategori_rekening_id`) REFERENCES `kategori_rekenings` (`id`) ON DELETE SET NULL ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 71 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of rekening_belanjas
-- ----------------------------
INSERT INTO `rekening_belanjas` VALUES (5, '5.1.01.03.06.0001', 'Belanja Insentif Jasa Pelayanan Kesehatan bagi ASN', 3, 'Belanja Pegawai', NULL, '2026-09-09 07:28:02', '2026-09-09 07:28:02');
INSERT INTO `rekening_belanjas` VALUES (6, '5.1.01.03.07.0001', 'Belanja Insentif Non Jasa Pelayanan Penanggungjawaban Pengelola Keuangan', 3, 'Belanja Pegawai', NULL, '2026-09-09 07:28:38', '2026-09-09 07:28:38');
INSERT INTO `rekening_belanjas` VALUES (7, '5.1.02.01.01.0001', 'Belanja Bahan-Bahan Bangunan dan Konstruksi', 1, 'Belanja Barang dan Jasa', NULL, '2026-09-09 07:33:25', '2026-09-09 07:33:25');
INSERT INTO `rekening_belanjas` VALUES (8, '5.1.02.01.01.0004', 'Belanja Bahan-Bahan Bakar dan Pelumas', 1, 'Belanja Barang dan Jasa', NULL, '2026-09-09 07:34:22', '2026-09-09 07:34:22');
INSERT INTO `rekening_belanjas` VALUES (9, '5.1.02.01.01.0009', 'Belanja Bahan-Isi Tabung Pemadam Kebakaran', 1, 'Belanja Barang dan Jasa', NULL, '2026-09-09 07:35:42', '2026-09-09 07:35:42');
INSERT INTO `rekening_belanjas` VALUES (10, '5.1.02.01.01.0010', 'Belanja Bahan-Isi Tabung Gas', 1, 'Belanja Barang dan Jasa', NULL, '2026-09-09 07:36:50', '2026-09-09 07:36:50');
INSERT INTO `rekening_belanjas` VALUES (11, '5.1.02.01.01.0012', 'Belanja Bahan-Bahan Lainnya', 1, 'Belanja Barang dan Jasa', NULL, '2026-09-09 07:39:09', '2026-09-09 07:39:09');
INSERT INTO `rekening_belanjas` VALUES (12, '5.1.02.01.01.0024', 'Belanja Alat/Bahan untuk Kegiatan Kantor- Alat Tulis Kantor', 1, 'Belanja Barang dan Jasa', NULL, '2026-09-09 07:39:56', '2026-09-09 07:39:56');
INSERT INTO `rekening_belanjas` VALUES (13, '5.1.02.01.01.0026', 'Belanja Alat/Bahan untuk Kegiatan Kantor-Bahan Cetak', 1, 'Belanja Barang dan Jasa', NULL, '2026-09-09 07:42:58', '2026-09-09 07:42:58');
INSERT INTO `rekening_belanjas` VALUES (14, '5.1.02.01.01.0027', 'Belanja Alat/Bahan untuk Kegiatan Kantor- Benda Pos', 1, 'Belanja Barang dan Jasa', NULL, '2026-09-09 07:44:06', '2026-09-09 07:44:06');
INSERT INTO `rekening_belanjas` VALUES (15, '5.1.02.01.01.0031', 'Belanja Alat/Bahan untuk Kegiatan Kantor- Alat Listrik', 1, 'Belanja Barang dan Jasa', NULL, '2026-09-09 07:45:24', '2026-09-09 07:45:24');
INSERT INTO `rekening_belanjas` VALUES (16, '5.1.02.01.01.0035', 'Belanja Alat/Bahan untuk Kegiatan Kantor-Suvenir/Cinderamata', 1, 'Belanja Barang dan Jasa', NULL, '2026-09-09 07:48:46', '2026-09-09 07:48:46');
INSERT INTO `rekening_belanjas` VALUES (17, '5.1.02.01.01.0037', 'Belanja Obat-Obatan - Obat', 1, 'Belanja Barang dan Jasa', NULL, '2026-09-09 07:57:30', '2026-09-09 07:58:33');
INSERT INTO `rekening_belanjas` VALUES (18, '5.1.02.01.01.0038', 'Belanja Obat-Obatan - Obat-Obatan Lainnya', 1, 'Belanja Barang dan Jasa', NULL, '2026-09-09 07:58:20', '2026-09-09 07:58:20');
INSERT INTO `rekening_belanjas` VALUES (19, '5.1.02.01.01.0052', 'Belanja Makanan dan Minuman Rapat', 1, 'Belanja Barang dan Jasa', NULL, '2026-09-09 07:59:57', '2026-09-09 07:59:57');
INSERT INTO `rekening_belanjas` VALUES (20, '5.1.02.01.01.0053', 'Belanja Makanan dan Minuman Jamuan Tamu', 1, 'Belanja Barang dan Jasa', NULL, '2026-09-09 08:00:56', '2026-09-09 08:00:56');
INSERT INTO `rekening_belanjas` VALUES (21, '5.1.02.01.01.0054', 'Belanja Penambah Daya Tahan Tubuh', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (22, '5.1.02.01.01.0056', 'Belanja Makanan dan Minuman pada Fasilitas Pelayanan Urusan Kesehatan', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (23, '5.1.02.02.01.0003', 'Belanja Insentif Narasumber atau Pembahas, Moderator, Pembawa Acara, dan Panitia', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (24, '5.1.02.02.01.0004', 'Belanja Insentif Tim Pelaksana Kegiatan dan Sekretariat Tim Pelaksana Kegiatan', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (25, '5.1.02.02.01.0011', 'Belanja Insentif Penyelenggara Kegiatan Pendidikan dan Pelatihan', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (26, '5.1.02.02.01.0014', 'Belanja Insentif Jasa Tenaga Kesehatan', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (27, '5.1.02.02.01.0026', 'Belanja Jasa Tenaga Administrasi', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (28, '5.1.02.02.01.0017', 'Belanja Jasa Tenaga Ketenteraman, Ketertiban Umum, dan Perlindungan Masyarakat', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (29, '5.1.02.02.01.0029', 'Belanja Jasa Tenaga Ahli', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (30, '5.1.02.02.01.0030', 'Belanja Jasa Tenaga Kebersihan', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (31, '5.1.02.02.01.0036', 'Belanja Jasa Audit/Surveillance ISO', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (32, '5.1.02.02.01.0042', 'Belanja Jasa Pelaksanaan Transaksi Keuangan', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (33, '5.1.02.02.01.0046', 'Belanja Jasa Konservasi Aplikasi / Sistem Informasi', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (34, '5.1.02.02.01.0048', 'Belanja Jasa Kontribusi Asosiasi', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (35, '5.1.02.02.01.0055', 'Belanja Jasa Iklan/Reklame, Film, dan Pemotretan', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (36, '5.1.02.02.01.0059', 'Belanja Tagihan Telepon', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (37, '5.1.02.02.01.0060', 'Belanja Tagihan Air', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (38, '5.1.02.02.01.0061', 'Belanja Tagihan Listrik', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (39, '5.1.02.02.01.0063', 'Belanja Kawat/Faksimili/Internet/TV Berlangganan', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (40, '5.1.02.02.01.0064', 'Belanja Paket/Pengiriman', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (41, '5.1.02.02.01.0067', 'Belanja Pembayaran Pajak, Bea, dan Perizinan', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (42, '5.1.02.02.01.0069', 'Belanja Pengolahan Air Limbah', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (43, '5.1.02.02.01.0077', 'Belanja Jasa Pelayanan Kesehatan bagi Non ASN', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (44, '5.1.02.02.02.0005', 'Belanja Iuran Jaminan Kesehatan bagi Non ASN', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (45, '5.1.02.02.02.0006', 'Belanja Iuran Jaminan Kecelakaan Kerja bagi Non ASN', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (46, '5.1.02.02.04.0204', 'Belanja Sewa Alat Kedokteran Umum', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (47, '5.1.02.02.04.0207', 'Belanja Sewa Alat Kedokteran Bedah', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (48, '5.1.02.02.04.0218', 'Belanja Sewa Alat Kedokteran Radiodiagnostic', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (49, '5.1.02.02.04.0404', 'Belanja Sewa Peralatan Jaringan', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (50, '5.1.02.02.08.0002', 'Belanja Jasa Konsultansi Perencanaan Arsitektur-Jasa Desain Arsitektural', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (51, '5.1.02.02.12.0001', 'Belanja Kursus Singkat/Pelatihan', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (52, '5.1.02.03.02.0035', 'Belanja Pemeliharaan Alat Angkutan-Alat Angkutan Darat Bermotor-Kendaraan Dinas Bermotor Perorangan', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (53, '5.1.02.03.02.0117', 'Belanja Pemeliharaan Alat Kantor dan Rumah Tangga-Alat Kantor-Alat Kantor Lainnya', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (54, '5.1.02.03.02.0204', 'Belanja Pemeliharaan Alat Kedokteran dan Kesehatan-Alat Kedokteran-Alat Kedokteran Umum', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (55, '5.1.02.03.02.0404', 'Belanja Pemeliharaan Komputer-Komputer Unit-Computer Jaringan', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (56, '5.1.02.03.02.0405', 'Belanja Pemeliharaan Komputer-Komputer Unit-Personal Computer', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (57, '5.1.02.03.03.0006', 'Belanja Pemeliharaan Bangunan Gedung- Bangunan Gedung Tempat Kerja-Bangunan Kesehatan', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (58, '5.1.02.03.03.0036', 'Belanja Pemeliharaan Bangunan Gedung- Bangunan Gedung Tempat Kerja-Taman', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (59, '5.1.02.03.04.0126', 'Belanja Pemeliharaan Jaringan-Jaringan Listrik-Jaringan Listrik Lainnya', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (60, '5.1.02.04.01.0001', 'Belanja Perjalanan Dinas Biasa', 1, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (62, '5.2.02.05.02.0004', 'Belanja Modal Alat Pendingin', 4, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (63, '5.2.02.05.02.0006', 'Belanja Modal Alat Rumah Tangga Lainnya (Home Use)', 4, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (64, '5.2.02.05.02.0007', 'Belanja Modal Vidio dan Audio', 4, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (65, '5.2.02.07.01.0001', 'Belanja Modal Alat Kedokteran Umum', 4, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (66, '5.2.02.10.01.0002', 'Belanja Modal Personal Computer', 4, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (67, '5.2.02.10.02.0003', 'Belanja Modal Peralatan Personal Computer', 4, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (68, '5.2.02.10.02.0004', 'Belanja Modal Peralatan Jaringan', 4, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (69, '5.2.02.10.02.0005', 'Belanja Modal Komputer Server', 4, NULL, NULL, NULL, NULL);
INSERT INTO `rekening_belanjas` VALUES (70, '5.2.02.05.02.0001', 'Belanja Modal Mebel', 4, 'Belanja Modal', NULL, '2026-09-09 09:22:43', '2026-09-09 09:22:43');

-- ----------------------------
-- Table structure for sessions
-- ----------------------------
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions`  (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NULL DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `sessions_user_id_index`(`user_id` ASC) USING BTREE,
  INDEX `sessions_last_activity_index`(`last_activity` ASC) USING BTREE
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of sessions
-- ----------------------------
INSERT INTO `sessions` VALUES ('3y0TllHhZHfoJlYXUhaPavs1z06Y0K8NiICh76l3', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:157.0) Gecko/20100101 Firefox/157.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTXdHVFl6bVBZbW9xTExXenUzcTB1a0lvenhFVmRaODUxWkhOdkJBTSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1791042862);
INSERT INTO `sessions` VALUES ('GGKdLAdXrVWmBXKKVS5LaOJGuO5bU9SgYutylrlH', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:156.0) Gecko/20100101 Firefox/156.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoib0VIMmNsMjBRZ2ljeEhLTTBRbnNFRm5mTVlCM1dQOVZpU1g0WnIxVSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1790568391);
INSERT INTO `sessions` VALUES ('m33H2I8qUPQbAu59fqc1xeXIB5Wdz5yoUWaUaZV7', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:157.0) Gecko/20100101 Firefox/157.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiVldqeExqeTc4WWw0TzhIVmF2dzdZQTJmckJNTW5TSTVBc2N6OG1COSI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMxOiJodHRwOi8vbG9jYWxob3N0OjgwMDAvZGFzaGJvYXJkIjtzOjU6InJvdXRlIjtzOjk6ImRhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1791118230);
INSERT INTO `sessions` VALUES ('mvaUBSuD3SIYS6mMYM8d8RGXovgijJY2lamDyo24', 12, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:156.0) Gecko/20100101 Firefox/156.0', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiaXlTZmVVOFZHRFpTbDlxWW5IcmpsSUJaSFBramJCODJXUUtCUTVUWSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1790315223);
INSERT INTO `sessions` VALUES ('PwioOmnzzCeqSVKmFABVOXxySjAYoPAYVDkc96ej', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/153.0.8010.12 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiMVpVSzVTMTQ3RWRqdDZkaXZ0OUdhWm1WQ3dmTlhhS1pGMEpxQWg2diI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sYXBvcmFuL3Blcmdlc2VyYW4tcGFndSI7czo1OiJyb3V0ZSI7czoyMzoibGFwb3Jhbi5wZXJnZXNlcmFuLXBhZ3UiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1791042456);
INSERT INTO `sessions` VALUES ('QLqR8iP3AWP8YpoiSJDzqS3JdWUs0sS11ZQgSDZN', 12, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:156.0) Gecko/20100101 Firefox/156.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiOGFhbDVQa1Z1VDFmMjQ0eVNJR1drd0xENEZJZzRSVTlIN3BieHdSVSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDg6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC90cmFuc2Frc2kvcmVhbGlzYXNpL2NyZWF0ZSI7czo1OiJyb3V0ZSI7czoyNjoidHJhbnNha3NpLnJlYWxpc2FzaS5jcmVhdGUiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxMjt9', 1790304047);
INSERT INTO `sessions` VALUES ('UZgtGd4S2r9lN4wTr5PBckxn45AyLrAV9qsOddBW', 12, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:157.0) Gecko/20100101 Firefox/157.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiOG95dm82dm03SXdOczM1V0F2Ymo1Y3Npc1JVNTJsWmlrNWZCckdlcSI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjQxOiJodHRwOi8vbG9jYWxob3N0OjgwMDAvdHJhbnNha3NpL3JlYWxpc2FzaSI7czo1OiJyb3V0ZSI7czoyNToidHJhbnNha3NpLnJlYWxpc2FzaS5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjEyO30=', 1790996000);

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `users_email_unique`(`email` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 13 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES (1, 'Administrator Opera Digital', 'admin@opera.digital', NULL, '$2y$12$GMJ6o0nprKn5HKLRNHUAr.nfr15q3Lk9aSzRc9B4TNV3jrkGa7AVK', 'admin', 'iCnxm8KTQjLS9EzH9McOKrm68EzkO8XZxVDVg87OfglbMUhPSzrNpzZamQkY', '2026-09-08 01:20:03', '2026-09-15 03:02:51');
INSERT INTO `users` VALUES (2, 'Operator Opera Digital', 'operator@opera.digital', NULL, '$2y$12$iUyP7N1tkXqlxme1N9IHTeXujshHClnn5iwoFc8P2bJfVX3BzUwLG', 'operator', '6humOGPDhUHQlMzj5qKw01heASJB5wlUQazSm8wrUiLdA5a5bVJLaznIFSNr', '2026-09-15 03:02:52', '2026-09-22 04:58:04');
INSERT INTO `users` VALUES (3, 'EMILDA YON SOFIYANTI', 'emilda@opera.digital\n', NULL, '$2y$12$iUyP7N1tkXqlxme1N9IHTeXujshHClnn5iwoFc8P2bJfVX3BzUwLG', 'operator', NULL, NULL, NULL);
INSERT INTO `users` VALUES (4, 'BAHTIAR MULYA N, S.Kom', 'bahtiar@opera.digital', NULL, '$2y$12$iUyP7N1tkXqlxme1N9IHTeXujshHClnn5iwoFc8P2bJfVX3BzUwLG', 'operator', 'JDfdLxpxIEJZRfwn9jBpobq79L5lxi8vnaY0vRHWtbY9lB82bvYHpCJHgzx8', NULL, NULL);
INSERT INTO `users` VALUES (5, 'NUR AISYAH SRI W', 'nuraisyah@opera.digital\n', NULL, '$2y$12$iUyP7N1tkXqlxme1N9IHTeXujshHClnn5iwoFc8P2bJfVX3BzUwLG', 'operator', NULL, NULL, NULL);
INSERT INTO `users` VALUES (6, 'DARNAWI, Amd', 'darnawi@opera.digital\n', NULL, '$2y$12$iUyP7N1tkXqlxme1N9IHTeXujshHClnn5iwoFc8P2bJfVX3BzUwLG', 'operator', NULL, NULL, NULL);
INSERT INTO `users` VALUES (7, 'RIZQA AULIA FANANI, S.Kom', 'rizqa@opera.digital\n', NULL, '$2y$12$iUyP7N1tkXqlxme1N9IHTeXujshHClnn5iwoFc8P2bJfVX3BzUwLG', 'operator', NULL, NULL, NULL);
INSERT INTO `users` VALUES (8, 'IRFAN KARYONO', 'irfan@opera.digital\n', NULL, '$2y$12$iUyP7N1tkXqlxme1N9IHTeXujshHClnn5iwoFc8P2bJfVX3BzUwLG', 'operator', NULL, NULL, NULL);
INSERT INTO `users` VALUES (9, 'TAUFAN TEGUH AFIANTO,S.H', 'taufan@opera.digital\n', NULL, '$2y$12$iUyP7N1tkXqlxme1N9IHTeXujshHClnn5iwoFc8P2bJfVX3BzUwLG', 'operator', NULL, NULL, NULL);
INSERT INTO `users` VALUES (10, 'AMLIK REZA P.N. A.Md', 'amlik@opera.digital\n', NULL, '$2y$12$iUyP7N1tkXqlxme1N9IHTeXujshHClnn5iwoFc8P2bJfVX3BzUwLG', 'operator', NULL, NULL, NULL);
INSERT INTO `users` VALUES (11, 'ADEK PRASETYANI W.,S.Pd', 'adek@opera.digital\n', NULL, '$2y$12$iUyP7N1tkXqlxme1N9IHTeXujshHClnn5iwoFc8P2bJfVX3BzUwLG', 'operator', NULL, NULL, NULL);
INSERT INTO `users` VALUES (12, 'EGGY INAIDI S.Kom', 'eggy@opera.digital', NULL, '$2y$12$iUyP7N1tkXqlxme1N9IHTeXujshHClnn5iwoFc8P2bJfVX3BzUwLG', 'operator', '3pwIZ0lfWAg4ZXUg36zJj8QcXWIMJdzeCWnglgqqLyDyXcykuWyDZAbnfx80', NULL, NULL);

SET FOREIGN_KEY_CHECKS = 1;
