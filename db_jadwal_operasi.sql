/*
 Navicat Premium Data Transfer

 Source Server         : Localhost
 Source Server Type    : MySQL
 Source Server Version : 100432 (10.4.32-MariaDB)
 Source Host           : localhost:3306
 Source Schema         : db_jadwal_operasi

 Target Server Type    : MySQL
 Target Server Version : 100432 (10.4.32-MariaDB)
 File Encoding         : 65001

 Date: 04/11/2026 06:00:53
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
) ENGINE = InnoDB AUTO_INCREMENT = 18 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of jadwal_operasi
-- ----------------------------
INSERT INTO `jadwal_operasi` VALUES (1, 'OP-20260901-0001', '2026-08-31 10:49:07', 1, '2026-09-01', '08:00:00', 'Sdr. Gibran sarfow', '3435454', '5 tahun', 'LAKI - LAKI', 1, 1, 'TE', 'TE', 1, 1, 1, 1, '085640741382', 'TERJADWAL', NULL, NULL, 1, '2026-08-31 10:49:07', '2026-08-31 10:49:07');
INSERT INTO `jadwal_operasi` VALUES (2, 'OP-20260901-0002', '2026-08-31 10:49:00', 1, '2026-09-01', '08:30:00', 'Tn. saiman', '00434214', '50th', 'LAKI - LAKI', 3, 1, 'Batu ginjal sinistra', 'Open extended Pyelolithotomy sinistra', 1, 2, 2, 1, '087780011300', 'TERJADWAL', NULL, NULL, 1, '2026-08-31 10:49:00', '2026-08-31 10:49:00');
INSERT INTO `jadwal_operasi` VALUES (3, 'OP-20260901-0003', '2026-08-31 10:51:21', 1, '2026-09-01', '09:00:00', 'Tn. alis', '00434622', '47th', 'LAKI - LAKI', 3, 1, 'Hidronefrosis sinistra ec stenosis uretra sinistra', 'URS sinistra - RPG', 1, 2, 2, 1, '087780011300', 'TERJADWAL', NULL, NULL, 1, '2026-08-31 10:51:21', '2026-08-31 10:51:21');
INSERT INTO `jadwal_operasi` VALUES (4, 'OP-20260901-0004', '2026-08-31 10:51:47', 1, '2026-09-01', '09:30:00', 'Ny. Solikha', '3431522', '50 tahun', 'PEREMPUAN', 1, 1, 'Oda glaukoma', 'OD trabektomi', 1, 3, 3, 2, '085640741382', 'TERJADWAL', NULL, NULL, 1, '2026-08-31 10:51:47', '2026-08-31 10:51:47');
INSERT INTO `jadwal_operasi` VALUES (5, 'OP-20260901-0005', '2026-08-31 10:56:46', 1, '2026-09-01', '10:00:00', 'Tn. ade', '00490248', '34th', 'LAKI - LAKI', 3, 1, 'Impaksi', 'Odontectomy', 1, 4, 4, 1, '087780011300', 'TERJADWAL', NULL, NULL, 1, '2026-08-31 10:56:46', '2026-08-31 10:56:46');
INSERT INTO `jadwal_operasi` VALUES (6, 'OP-20260901-0006', '2026-08-31 10:57:15', 1, '2026-09-01', '10:30:00', 'Sdr. Achmad jafar', '522325', '25 tahun', 'LAKI - LAKI', 1, 1, 'Tumor wajah', 'Eksisi luas', 1, 5, 5, 1, '085640741382', 'TERJADWAL', NULL, NULL, 1, '2026-08-31 10:57:15', '2026-08-31 10:57:15');
INSERT INTO `jadwal_operasi` VALUES (7, 'OP-20260901-0007', '2026-08-31 11:30:41', 1, '2026-09-01', '11:00:00', 'Tn. Luky hendru', '3430103', '40 tahun', 'LAKI - LAKI', 1, 1, 'Tumor bahu sinistra', 'Eksisi', 1, 5, 6, 1, '085640741382', 'TERJADWAL', NULL, NULL, 1, '2026-08-31 11:30:41', '2026-08-31 11:30:41');
INSERT INTO `jadwal_operasi` VALUES (8, 'OP-20260901-0008', '2026-08-31 12:02:46', 1, '2026-09-01', '11:30:00', 'An. Muchsin', '00425375', '9 tahun', 'LAKI - LAKI', 1, 1, 'Union fx Humerus Ds', 'Removal implant', 1, 6, 7, 2, '085640741382', 'TERJADWAL', NULL, NULL, 1, '2026-08-31 12:02:46', '2026-08-31 12:02:46');
INSERT INTO `jadwal_operasi` VALUES (9, 'OP-20260901-0009', '2026-08-31 12:07:41', 1, '2026-09-01', '12:00:00', 'Ny. Nurhikmah', '00433888', '40 tahun', 'PEREMPUAN', 1, 1, 'Obs jaundice ec tumor caput pankreas', 'Laparatomi Eksplorasi CBD by pass bilio', 1, 7, 8, 1, '085640741382', 'TERJADWAL', NULL, NULL, 1, '2026-08-31 12:07:41', '2026-08-31 12:07:41');
INSERT INTO `jadwal_operasi` VALUES (10, 'OP-20260901-0010', '2026-08-31 12:10:00', 1, '2026-09-01', '12:30:00', 'Umi kalsum', '00332784', '30', 'PEREMPUAN', 4, 1, 'Nodul pv', 'Laringoskopi', 1, 1, 1, 3, '08123456789', 'TERJADWAL', NULL, NULL, 1, '2026-08-31 12:10:00', '2026-08-31 12:10:00');
INSERT INTO `jadwal_operasi` VALUES (11, 'OP-20260901-0011', '2026-08-31 12:16:15', 1, '2026-09-01', '13:00:00', 'Urmila sari', '00426104', '25', 'PEREMPUAN', 4, 1, '4.8 ed', 'Odont', 1, 4, 4, 3, '08234567890', 'TERJADWAL', NULL, NULL, 1, '2026-08-31 12:16:15', '2026-08-31 12:16:15');
INSERT INTO `jadwal_operasi` VALUES (12, 'OP-20260901-0012', '2026-08-31 12:20:00', 1, '2026-09-01', '13:30:00', 'Fadlilah ardila', '00384154', '28', 'PEREMPUAN', 4, 1, '4.8 ed', 'Odont', 1, 4, 4, 3, '08198765432', 'TERJADWAL', NULL, NULL, 1, '2026-08-31 12:20:00', '2026-08-31 12:20:00');
INSERT INTO `jadwal_operasi` VALUES (13, 'OP-20260901-0013', '2026-08-31 12:30:00', 1, '2026-09-01', '14:00:00', 'Yoyo dadang', '00861570', '60', 'LAKI - LAKI', 4, 1, 'Striktur uretra', 'Kalibrasi uretra', 1, 2, 2, 3, '08134567891', 'TERJADWAL', NULL, NULL, 1, '2026-08-31 12:30:00', '2026-08-31 12:30:00');
INSERT INTO `jadwal_operasi` VALUES (14, 'OP-20260901-0014', '2026-08-31 12:21:15', 1, '2026-09-01', '14:30:00', 'Kasan', '3424398', '66', 'LAKI - LAKI', 4, 1, 'DJ stent s', 'AFF stent', 1, 2, 2, 1, '087780011300', 'TERJADWAL', NULL, NULL, 1, '2026-08-31 12:21:15', '2026-08-31 12:21:15');
INSERT INTO `jadwal_operasi` VALUES (15, 'OP-20260901-0015', '2026-08-31 12:22:15', 1, '2026-09-01', '15:00:00', 'Kasiyah', '3332318', '55', 'PEREMPUAN', 4, 1, 'Od lithiasis', 'Eksisi lithiasis', 1, 3, 3, 3, '085640741382', 'TERJADWAL', NULL, NULL, 1, '2026-08-31 12:22:15', '2026-08-31 12:22:15');
INSERT INTO `jadwal_operasi` VALUES (16, 'OP-20260901-0016', '2026-08-31 12:24:31', 1, '2026-09-01', '15:30:00', 'Musthufa', '3340038', '75', 'LAKI - LAKI', 4, 1, 'Striktur uretra', 'Kalibrasi uretra', 1, 2, 2, 3, '087780011300', 'TERJADWAL', NULL, NULL, 1, '2026-08-31 12:24:31', '2026-08-31 12:24:31');
INSERT INTO `jadwal_operasi` VALUES (17, 'OP-20260901-0017', '2026-08-31 12:26:00', 1, '2026-09-01', '16:00:00', 'Rano sawil', '00421020', '41', 'LAKI - LAKI', 4, 1, 'Str Oloid pedis', 'Eksisi', 1, 5, 6, 3, '085640741382', 'TERJADWAL', NULL, NULL, 1, '2026-08-31 12:26:00', '2026-08-31 12:26:00');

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
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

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
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of mst_anastesi
-- ----------------------------
INSERT INTO `mst_anastesi` VALUES (1, 'dr. RIA Veni S., Sp.An', 'Dokter Spesialis Anestesiologi', '085640741382', 'aktif', NULL, NULL);
INSERT INTO `mst_anastesi` VALUES (2, 'dr. TRISANTO NUGROHO, Sp.An', 'Dokter Spesialis Anestesiologi', '085640741383', 'aktif', NULL, NULL);
INSERT INTO `mst_anastesi` VALUES (3, 'LOKAL ANESTESI', 'Anestesi Lokal', '-', 'aktif', NULL, NULL);
INSERT INTO `mst_anastesi` VALUES (4, 'dr. Hendra Wijaya, Sp.An', 'Dokter Spesialis Anestesiologi', '081398765432', 'aktif', NULL, NULL);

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
) ENGINE = InnoDB AUTO_INCREMENT = 11 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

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
) ENGINE = InnoDB AUTO_INCREMENT = 11 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of mst_dokter
-- ----------------------------
INSERT INTO `mst_dokter` VALUES (1, 'dr. FAHMI NOVIEL, Sp.THT, M.Kes', 'Spesialis THT-KL', 1, '081234567801', 'aktif', NULL, NULL);
INSERT INTO `mst_dokter` VALUES (2, 'dr. Moch. Fairuz Zahran, Sp.U', 'Spesialis Urologi', 2, '087780011300', 'aktif', NULL, NULL);
INSERT INTO `mst_dokter` VALUES (3, 'dr. Rima Oktaviani, Sp.M', 'Spesialis Mata', 3, '081234567803', 'aktif', NULL, NULL);
INSERT INTO `mst_dokter` VALUES (4, 'drg. Sukamto, Sp.BM', 'Spesialis Bedah Mulut', 4, '081234567804', 'aktif', NULL, NULL);
INSERT INTO `mst_dokter` VALUES (5, 'dr. Irawan Eko Boedjo Margono, Sp.B', 'Spesialis Bedah Umum', 5, '081234567805', 'aktif', NULL, NULL);
INSERT INTO `mst_dokter` VALUES (6, 'dr. WAHYUDIN, Sp.B', 'Spesialis Bedah Umum', 5, '081234567806', 'aktif', NULL, NULL);
INSERT INTO `mst_dokter` VALUES (7, 'dr. Alamindulloh, Sp.OT', 'Spesialis Orthopedi', 6, '081234567807', 'aktif', NULL, NULL);
INSERT INTO `mst_dokter` VALUES (8, 'dr. HILDAYATI SAMSIAH, Sp.B', 'Spesialis Bedah Digestif/Umum', 7, '081234567808', 'aktif', NULL, NULL);
INSERT INTO `mst_dokter` VALUES (9, 'dr. Bambang Sudarmono, Sp.OG', 'Spesialis Kebidanan & Kandungan', 8, '081234567809', 'aktif', NULL, NULL);
INSERT INTO `mst_dokter` VALUES (10, 'dr. Ahmad Fauzi, Sp.BA', 'Spesialis Bedah Anak', 9, '081234567810', 'aktif', NULL, NULL);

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
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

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
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of mst_kasus
-- ----------------------------
INSERT INTO `mst_kasus` VALUES (1, 'NON INFEKSIUS', 'Kasus bedah non-infeksius / steril', 'aktif', NULL, NULL);
INSERT INTO `mst_kasus` VALUES (2, 'INFEKSIUS', 'Kasus bedah infeksius', 'aktif', NULL, NULL);
INSERT INTO `mst_kasus` VALUES (3, 'TBC', 'Kasus tuberkulosis', 'aktif', NULL, NULL);
INSERT INTO `mst_kasus` VALUES (4, 'HEPATITIS / HIV', 'Kasus kewaspadaan khusus', 'aktif', NULL, NULL);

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
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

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
) ENGINE = InnoDB AUTO_INCREMENT = 10 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of mst_ruanganperawat
-- ----------------------------
INSERT INTO `mst_ruanganperawat` VALUES (1, 'LAVENDER BAWAH', 'Gedung Lavender Lt. 1', NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (2, 'CENDANA 1', 'Gedung Cendana Lt. 1', NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (3, 'CENDANA 2', 'Gedung Cendana Lt. 2', NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (4, 'ODC', 'Gedung Bedah Sentral Lt. 1', NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (5, 'MAWAR', 'Gedung Mawar Lt. 1', NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (6, 'DAHLIA', 'Gedung Dahlia Lt. 2', NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (7, 'ROSELA', 'Gedung Rosela Lt. 3', NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (8, 'ANGGREK', 'Gedung Anggrek Lt. 2', NULL, 'aktif', NULL, NULL);
INSERT INTO `mst_ruanganperawat` VALUES (9, 'BOUGENVILLE', 'Gedung Bougenville Lt. 1', NULL, 'aktif', NULL, NULL);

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
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES (1, 'admin', '$2y$10$3XntXU09prNsd2bxN2J/ZuaVr0BU713jpsBOru7B0G2cnvpuN1hd.', 'Administrator Bedah Sentral', 'admin', 'admin@rumahsakit.local', 1, '2026-11-03 20:36:48', '2026-11-03 20:36:48');
INSERT INTO `users` VALUES (2, 'perawat', '$2y$10$obkcIRVSbhOBabgC3BiS6Ob5L2gad5ybInKqltJNj5DHvX7tK6zqG', 'Perawat Ruangan Bedah', 'user', 'perawat@rumahsakit.local', 1, '2026-11-03 20:36:48', '2026-11-03 20:36:48');
INSERT INTO `users` VALUES (3, 'user', '$2y$10$BZtrpDIvzpSU4x9uUzZQ2.cdlL5wSDx58Rc8DodyMvdqK.MD6a/Gm', 'Petugas Pendaftaran OK', 'user', 'user@rumahsakit.local', 1, '2026-11-03 20:36:48', '2026-11-03 20:36:48');

SET FOREIGN_KEY_CHECKS = 1;
