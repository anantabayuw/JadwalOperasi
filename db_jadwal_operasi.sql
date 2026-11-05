/*
 Navicat Premium Data Transfer

 Source Server         : localhost
 Source Server Type    : MySQL
 Source Server Version : 100432 (10.4.32-MariaDB)
 Source Host           : localhost:3306
 Source Schema         : db_jadwal_operasi

 Target Server Type    : MySQL
 Target Server Version : 100432 (10.4.32-MariaDB)
 File Encoding         : 65001

 Date: 05/11/2026 09:27:13
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for jadwal_operasi
-- ----------------------------
DROP TABLE IF EXISTS `jadwal_operasi`;
CREATE TABLE `jadwal_operasi`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_booking` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `jam_pemesanan` datetime NOT NULL,
  `id_program` int UNSIGNED NOT NULL,
  `tanggal_operasi` date NOT NULL,
  `jam_operasi` time NULL DEFAULT NULL,
  `nama_pasien` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_rm` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `umur` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` enum('LAKI - LAKI','PEREMPUAN') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'LAKI - LAKI',
  `id_ruang` int UNSIGNED NOT NULL,
  `id_pembayaran` int UNSIGNED NOT NULL,
  `diagnosa` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tindakan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_kasus` int UNSIGNED NOT NULL,
  `id_divisi` int UNSIGNED NOT NULL,
  `id_dokter` int UNSIGNED NOT NULL,
  `id_anastesi` int UNSIGNED NOT NULL,
  `no_wa` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `status` enum('TERJADWAL','SELESAI','BATAL') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'TERJADWAL',
  `keterangan_pembatalan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `tanggal_pembatalan` datetime NULL DEFAULT NULL,
  `created_by` int UNSIGNED NULL DEFAULT NULL,
  `created_at` datetime NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `kode_booking`(`kode_booking` ASC) USING BTREE,
  INDEX `tanggal_operasi`(`tanggal_operasi` ASC) USING BTREE,
  INDEX `id_program`(`id_program` ASC) USING BTREE,
  INDEX `id_ruang`(`id_ruang` ASC) USING BTREE,
  INDEX `id_pembayaran`(`id_pembayaran` ASC) USING BTREE,
  INDEX `id_kasus`(`id_kasus` ASC) USING BTREE,
  INDEX `id_divisi`(`id_divisi` ASC) USING BTREE,
  INDEX `id_dokter`(`id_dokter` ASC) USING BTREE,
  INDEX `id_anastesi`(`id_anastesi` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 18 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of jadwal_operasi
-- ----------------------------

-- ----------------------------
-- Table structure for migrations
-- ----------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations`  (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `version` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `class` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `group` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `namespace` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `time` int NOT NULL,
  `batch` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of migrations
-- ----------------------------
INSERT INTO `migrations` VALUES (1, '2026-11-03-133343', 'App\\Database\\Migrations\\CreateOperasiTables', 'default', 'App', 1793712883, 1);

-- ----------------------------
-- Table structure for mst_anastesi
-- ----------------------------
DROP TABLE IF EXISTS `mst_anastesi`;
CREATE TABLE `mst_anastesi`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_dokter` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_anastesi` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `no_hp` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `status` enum('aktif','nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` datetime NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of mst_anastesi
-- ----------------------------
INSERT INTO `mst_anastesi` VALUES (1, 'dr. RIA Veni S., Sp.An', 'Dokter Spesialis Anestesiologi', '085640741382', 'aktif', NULL, NULL);
INSERT INTO `mst_anastesi` VALUES (2, 'dr. TRISANTO NUGROHO, Sp.An', 'Dokter Spesialis Anestesiologi', '085640741383', 'aktif', NULL, NULL);
INSERT INTO `mst_anastesi` VALUES (3, 'LOKAL ANESTESI', 'Anestesi Lokal', '-', 'aktif', NULL, NULL);

-- ----------------------------
-- Table structure for mst_divisibedah
-- ----------------------------
DROP TABLE IF EXISTS `mst_divisibedah`;
CREATE TABLE `mst_divisibedah`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_divisi` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `status` enum('aktif','nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` datetime NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 12 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of mst_divisibedah
-- ----------------------------
INSERT INTO `mst_divisibedah` VALUES (1, 'THT', 'Telinga Hidung Tenggorokan', 'aktif', NULL, NULL);
INSERT INTO `mst_divisibedah` VALUES (2, 'UROLOGI', 'Bedah Saluran Kemih', 'aktif', NULL, NULL);
INSERT INTO `mst_divisibedah` VALUES (3, 'MATA', 'Spesialis Mata', 'aktif', NULL, NULL);
INSERT INTO `mst_divisibedah` VALUES (4, 'BEDAH MULUT', 'Spesialis Bedah Mulut & Maksilofasial', 'aktif', NULL, NULL);
INSERT INTO `mst_divisibedah` VALUES (5, 'BEDAH UMUM', 'Spesialis Bedah Umum', 'aktif', NULL, NULL);
INSERT INTO `mst_divisibedah` VALUES (6, 'ORTHOPEDI', 'Bedah Tulang & Traumatologi', 'aktif', NULL, NULL);
INSERT INTO `mst_divisibedah` VALUES (7, 'DIGESTIF', 'Bedah Saluran Cerna', 'aktif', NULL, NULL);
INSERT INTO `mst_divisibedah` VALUES (8, 'OBSGYN', 'Obstetri & Ginekologi', 'aktif', NULL, NULL);
INSERT INTO `mst_divisibedah` VALUES (9, 'BEDAH ANAK', 'Spesialis Bedah Anak', 'aktif', NULL, NULL);
INSERT INTO `mst_divisibedah` VALUES (10, 'BEDAH SARAF', 'Spesialis Bedah Saraf', 'aktif', NULL, NULL);
INSERT INTO `mst_divisibedah` VALUES (11, 'ONKOLOGI', 'Spesialis Bedah Onkologi', 'aktif', NULL, NULL);

-- ----------------------------
-- Table structure for mst_dokter
-- ----------------------------
DROP TABLE IF EXISTS `mst_dokter`;
CREATE TABLE `mst_dokter`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_dokter` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `spesialisasi` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `id_divisi` int UNSIGNED NULL DEFAULT NULL,
  `no_hp` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `status` enum('aktif','nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` datetime NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `id_divisi`(`id_divisi` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 21 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of mst_dokter
-- ----------------------------
INSERT INTO `mst_dokter` VALUES (1, 'dr. FAHMI NOVIEL, Sp.THT, M.Kes', 'Spesialis THT-KL', 1, '081234567801', 'aktif', NULL, NULL);
INSERT INTO `mst_dokter` VALUES (2, 'dr. Moch. Fairuz Zahran, Sp.U', 'Spesialis Urologi', 2, '087780011300', 'aktif', NULL, '2026-11-05 00:51:01');
INSERT INTO `mst_dokter` VALUES (3, 'dr. Rima Oktaviani, Sp.M', 'Spesialis Mata', 3, '081234567803', 'aktif', NULL, NULL);
INSERT INTO `mst_dokter` VALUES (4, 'drg. Sukamto, Sp.BM', 'Spesialis Bedah Mulut', 4, '081234567804', 'aktif', NULL, NULL);
INSERT INTO `mst_dokter` VALUES (5, 'dr. Irawan Eko Boedjo Margono, Sp.B', 'Spesialis Bedah Umum', 5, '081234567805', 'aktif', NULL, '2026-11-05 00:50:39');
INSERT INTO `mst_dokter` VALUES (6, 'dr. WAHYUDIN, Sp.B', 'Spesialis Bedah Umum', 5, '081234567806', 'aktif', NULL, NULL);
INSERT INTO `mst_dokter` VALUES (7, 'dr. Alaminudin, Sp.OT', 'Spesialis Orthopedi', 6, '081234567807', 'aktif', NULL, '2026-11-05 00:48:24');
INSERT INTO `mst_dokter` VALUES (8, 'dr. HIDAYATI SAMSIARAH,Sp.B K-BD,FINACS', 'Spesialis Bedah Digestif/Umum', 7, '081234567808', 'aktif', NULL, '2026-11-05 00:50:11');
INSERT INTO `mst_dokter` VALUES (9, 'dr. PARJITO, SpOG', 'Spesialis Kebidanan & Kandungan', 8, '081234567809', 'aktif', NULL, '2026-11-05 00:49:50');
INSERT INTO `mst_dokter` VALUES (10, 'dr. M. Wildan Zain, Sp.BA', 'Spesialis Bedah Anak', 9, '081234567810', 'aktif', NULL, '2026-11-05 00:49:10');
INSERT INTO `mst_dokter` VALUES (11, 'dr. HENDRIAN WIDJAJA, SpOG', 'Spesialis Kebidanan & Kandungan', 8, '', 'aktif', NULL, '2026-11-05 01:00:08');
INSERT INTO `mst_dokter` VALUES (12, 'dr. Abu Azhar, Sp.B', 'Spesialis Bedah Umum', 5, '', 'aktif', NULL, '2026-11-05 01:02:43');
INSERT INTO `mst_dokter` VALUES (13, 'dr. Herry Santosa, Sp.OT (K), M.Kes', 'Spesialis Orthopedi', 6, '', 'aktif', NULL, '2026-11-05 01:00:36');
INSERT INTO `mst_dokter` VALUES (14, 'dr. Heri Puryanto, MSC, Sp.THT', 'Spesialis THT', 1, '', 'aktif', NULL, '2026-11-05 01:00:21');
INSERT INTO `mst_dokter` VALUES (15, 'dr. Zulfikar Ali, Sp.U(K)', 'Spesialis Bedah Urologi', 2, '', 'aktif', NULL, '2026-11-05 01:03:26');
INSERT INTO `mst_dokter` VALUES (16, 'dr. IMAMATUL IBAROH, Sp.M,M.Msc', 'Spesial Mata', 3, '', 'aktif', NULL, '2026-11-05 01:00:50');
INSERT INTO `mst_dokter` VALUES (17, 'dr. RIZAL HAKIM, Sp.BS', 'Spesialis Bedah Saraf', 10, '', 'aktif', NULL, '2026-11-05 01:03:08');
INSERT INTO `mst_dokter` VALUES (18, 'dr. M. Reza Febrian, Sp. B., Susp. Onk (K)', 'Spesialis Bedah Onkologi', 11, '', 'aktif', NULL, '2026-11-05 01:02:35');
INSERT INTO `mst_dokter` VALUES (19, 'dr. Dita Mintardi, Sp.M', 'Spesialis Mata', 3, '', 'aktif', NULL, '2026-11-05 00:59:57');
INSERT INTO `mst_dokter` VALUES (20, 'dr. Nurbaiti, SP.T.H.T.K.L', 'Spesialis THT', 1, '', 'aktif', NULL, '2026-11-05 01:01:02');

-- ----------------------------
-- Table structure for mst_jenispasien
-- ----------------------------
DROP TABLE IF EXISTS `mst_jenispasien`;
CREATE TABLE `mst_jenispasien`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_jenis` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `status` enum('aktif','nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` datetime NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of mst_jenispasien
-- ----------------------------
INSERT INTO `mst_jenispasien` VALUES (1, 'BPJS', 'Pasien BPJS Kesehatan', 'aktif', NULL, NULL);
INSERT INTO `mst_jenispasien` VALUES (2, 'UMUM', 'Pasien Bayar Mandiri / Umum', 'aktif', NULL, NULL);
INSERT INTO `mst_jenispasien` VALUES (3, 'ASURANSI SWASTA', 'Asuransi Perusahaan / Swasta', 'aktif', NULL, NULL);
INSERT INTO `mst_jenispasien` VALUES (4, 'JAMPERSAL', 'Jaminan Persalinan', 'aktif', NULL, NULL);

-- ----------------------------
-- Table structure for mst_kasus
-- ----------------------------
DROP TABLE IF EXISTS `mst_kasus`;
CREATE TABLE `mst_kasus`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_kasus` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `status` enum('aktif','nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` datetime NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 15 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of mst_kasus
-- ----------------------------
INSERT INTO `mst_kasus` VALUES (5, 'NON INFEKSIUS', NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_kasus` VALUES (6, 'COVID19', NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_kasus` VALUES (7, 'HbSAg', NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_kasus` VALUES (8, 'TBC', NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_kasus` VALUES (9, 'TBC, TB on OAT 2 bulan', NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_kasus` VALUES (10, 'B20/HIV', NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_kasus` VALUES (11, 'Anti HCV positif', NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_kasus` VALUES (12, 'NON INFEKSIUS, TBC', NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_kasus` VALUES (13, 'TB. paru dan Hbsag positis', NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_kasus` VALUES (14, 'Hcv positip', NULL, 'aktif', NULL, NULL);

-- ----------------------------
-- Table structure for mst_programoperasi
-- ----------------------------
DROP TABLE IF EXISTS `mst_programoperasi`;
CREATE TABLE `mst_programoperasi`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_program` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `status` enum('aktif','nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` datetime NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of mst_programoperasi
-- ----------------------------
INSERT INTO `mst_programoperasi` VALUES (1, 'ELEKTIF', 'Operasi berencana / terencana', 'aktif', NULL, NULL);
INSERT INTO `mst_programoperasi` VALUES (2, 'EMERGENCY / CITO', 'Operasi darurat segera', 'aktif', NULL, NULL);
INSERT INTO `mst_programoperasi` VALUES (3, 'ONE DAY CARE (ODC)', 'Operasi rawat jalan satu hari', 'aktif', NULL, NULL);

-- ----------------------------
-- Table structure for mst_ruanganperawat
-- ----------------------------
DROP TABLE IF EXISTS `mst_ruanganperawat`;
CREATE TABLE `mst_ruanganperawat`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_ruangan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `gedung_lantai` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
  `status` enum('aktif','nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` datetime NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 41 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of mst_ruanganperawat
-- ----------------------------
INSERT INTO `mst_ruanganperawat` VALUES (10, 'ISOLASI PIE', NULL, NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (11, 'RI DEWADARU', NULL, NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (12, 'RI FLAMBOYAN', '', '', 'nonaktif', NULL, '2026-11-05 01:13:40');
INSERT INTO `mst_ruanganperawat` VALUES (13, 'RI LAVENDER ATAS PRIA', NULL, NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (14, 'RI DAHLIA', NULL, NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (15, 'RI CENDANA UNIT STROKE', NULL, NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (16, 'RI DEWADARU LT.2', NULL, NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (17, 'ODC', '', '', 'aktif', NULL, '2026-11-05 01:11:57');
INSERT INTO `mst_ruanganperawat` VALUES (18, 'RI CENDANA 1', NULL, NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (19, 'RI EDELWEIS ATAS', NULL, NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (20, 'RI EDELWEIS BAWAH', NULL, NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (21, 'RI CENDANA 2', NULL, NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (22, 'RI CENDANA 3', NULL, NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (23, 'RI LAVENDER ATAS WANITA', NULL, NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (24, 'RI LAVENDER BAWAH PRIA', NULL, NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (25, 'RI LAVENDER BAWAH WANITA', NULL, NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (26, 'RI MELATI', NULL, NULL, 'nonaktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (27, 'RI MENUR', '', '', 'nonaktif', NULL, '2026-11-05 01:14:06');
INSERT INTO `mst_ruanganperawat` VALUES (28, 'RI NUSA INDAH', '', '', 'nonaktif', NULL, '2026-11-05 01:13:55');
INSERT INTO `mst_ruanganperawat` VALUES (29, 'RI TERATAI', NULL, NULL, 'nonaktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (30, 'RI WIJAYA KUSUMA ATAS', NULL, NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (31, 'UNIT RAWAT JANTUNG', NULL, NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (32, 'NISCALA 4', NULL, NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (33, 'VK MAWAR', NULL, NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (34, 'RI PUSPANIDRA', NULL, NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (35, 'RI ROSELLA', NULL, NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (36, 'RI WIJAYA KUSUMA BAWAH', NULL, NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (37, 'NISCALA 5', NULL, NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (38, 'RI LAVENDER ATAS', NULL, NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (39, 'RI LAVENDER BAWAH', NULL, NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (40, 'RI MAWAR', NULL, NULL, 'aktif', NULL, NULL);

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`  (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_lengkap` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','user') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NULL DEFAULT NULL,
  `updated_at` datetime NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `username`(`username` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES (1, 'admin', '$2y$10$3XntXU09prNsd2bxN2J/ZuaVr0BU713jpsBOru7B0G2cnvpuN1hd.', 'Super Administrator', 'admin', 'admin@rumahsakit.local', 1, '2026-11-03 20:36:48', '2026-11-05 01:17:46');
INSERT INTO `users` VALUES (2, 'perawat', '$2y$10$obkcIRVSbhOBabgC3BiS6Ob5L2gad5ybInKqltJNj5DHvX7tK6zqG', 'Perawat Ruangan', 'user', 'perawat@rumahsakit.local', 1, '2026-11-03 20:36:48', '2026-11-05 01:17:00');
INSERT INTO `users` VALUES (3, 'user', '$2y$10$BZtrpDIvzpSU4x9uUzZQ2.cdlL5wSDx58Rc8DodyMvdqK.MD6a/Gm', 'Administrator OK', 'user', 'user@rumahsakit.local', 1, '2026-11-03 20:36:48', '2026-11-05 01:17:12');

SET FOREIGN_KEY_CHECKS = 1;
