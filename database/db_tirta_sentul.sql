/*
 Navicat Premium Dump SQL

 Source Server         : sem3
 Source Server Type    : MySQL
 Source Server Version : 80402 (8.4.2)
 Source Host           : localhost:3306
 Source Schema         : db_tirta_sentul

 Target Server Type    : MySQL
 Target Server Version : 80402 (8.4.2)
 File Encoding         : 65001

 Date: 14/12/2026 12:22:10
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Drop tables (child to parent order for FK safety)
-- ----------------------------
DROP TABLE IF EXISTS `detail_transaksi`;
DROP TABLE IF EXISTS `transaksi`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `layanan`;
DROP TABLE IF EXISTS `fasilitas`;
DROP TABLE IF EXISTS `pengaturan`;

-- ----------------------------
-- Table structure for users
-- ----------------------------
CREATE TABLE `users`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `username`(`username` ASC) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of users
-- ----------------------------
INSERT INTO `users` VALUES (1, 'sofyan yunus rohman', 'sofyan@sentul.com', '$2y$12$TvKC/u7zL9r981U1qt4GXOM6Wdf29o5W.QUNF6DzX/aeKGMBCOef');
INSERT INTO `users` VALUES (2, 'eqy priska pratama', 'eqy@sentul.com', '$2y$12$jTDli1olFO/1v3X91UzpJO7RwN/nlF/1Ns0usrJl421ib/b5A.g9G');
INSERT INTO `users` VALUES (3, 'dokter qolby al hasani', 'dokter@sentul.com', '$2y$12$wNvsGB1fZNu37UOXoUayYu.aXTWAXLA7S2T4bDKbUoRIBYaZNTQp2');

-- ----------------------------
-- Table structure for fasilitas
-- ----------------------------
CREATE TABLE `fasilitas`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi_singkat` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi_detail` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of fasilitas
-- ----------------------------
INSERT INTO `fasilitas` VALUES (1, 'Kolam Lintasan Semi-Indoor', 'Kolam beratap kanopi teduh dengan lintasan atletik yang nyaman.', 'Kolam beratap kanopi teduh dengan 6 lintasan renang atletik dan kedalaman bertingkat 1 hingga 2 meter.', 'assets/images/indoor-pool.jpg');
INSERT INTO `fasilitas` VALUES (2, 'Sentul Hall Venue', 'Gedung pertemuan aula megah untuk berbagai acara besar.', 'Gedung pertemuan aula megah berpilar klasik Romawi dengan kapasitas ratusan tamu dan area parkir sangat luas.', 'assets/images/facade-entrance.jpg');
INSERT INTO `fasilitas` VALUES (3, 'Waterpark & Ember Tumpah', 'Wahana air seru dengan seluncuran dan ember tumpah raksasa.', 'Wahana air ceria untuk keluarga dengan seluncuran berkelok, ember tumpah raksasa, dan kolam dangkal aman.', 'assets/images/waterpark-slides.jpg');
INSERT INTO `fasilitas` VALUES (4, 'Gazebo & Lounge Tepi Kolam', 'Area istirahat teduh untuk bersantai melepas penat.', 'Area istirahat teduh dilengkapi gazebo kayu bersih dan kursi malas modern yang bebas digunakan pengunjung.', 'assets/images/relax-gazebo.jpg');

-- ----------------------------
-- Table structure for layanan
-- ----------------------------
CREATE TABLE `layanan`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` enum('tiket_weekend','tiket_weekday','tambahan') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga` int NOT NULL,
  `satuan` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 5 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of layanan
-- ----------------------------
INSERT INTO `layanan` VALUES (1, 'Tiket WeekdDay', 'tiket_weekend', 15000, 'tiket', 1);
INSERT INTO `layanan` VALUES (2, 'Tiket WeekEnd', 'tiket_weekend', 20000, 'tiket', 1);
INSERT INTO `layanan` VALUES (3, 'Ban Pelampung', 'tambahan', 5000, 'buah', 1);
INSERT INTO `layanan` VALUES (4, 'Rompi Pelampung', 'tambahan', 5000, 'buah', 1);

-- ----------------------------
-- Table structure for pengaturan
-- ----------------------------
CREATE TABLE `pengaturan`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `jadwal_operasional` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_wa` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `link_maps` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of pengaturan
-- ----------------------------
INSERT INTO `pengaturan` VALUES (1, 'Setiap Hari, 07.00 – 17.00 WIB', 'Jl. Gatot Subroto No. 8, Sidanegara, Cilacap', '6285326125864', 'https://maps.google.com/?q=Sentul+Waterpark+Cilacap');

-- ----------------------------
-- Table structure for transaksi
-- ----------------------------
CREATE TABLE `transaksi`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `kode_tiket` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `sumber` enum('online','walkin') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_pengunjung` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `no_hp` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `tanggal_kunjungan` date NOT NULL,
  `total_harga` int NOT NULL,
  `status` enum('menunggu','lunas','terpakai') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `midtrans_order_id` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `id_user` int NULL DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `kode_tiket`(`kode_tiket` ASC) USING BTREE,
  UNIQUE INDEX `midtrans_order_id`(`midtrans_order_id` ASC) USING BTREE,
  INDEX `id_user`(`id_user` ASC) USING BTREE,
  CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of transaksi
-- ----------------------------

-- ----------------------------
-- Table structure for detail_transaksi
-- ----------------------------
CREATE TABLE `detail_transaksi`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_transaksi` int NOT NULL,
  `id_layanan` int NOT NULL,
  `qty` int NOT NULL,
  `harga_satuan` int NOT NULL,
  `subtotal` int NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `id_transaksi`(`id_transaksi` ASC) USING BTREE,
  INDEX `id_layanan`(`id_layanan` ASC) USING BTREE,
  CONSTRAINT `detail_transaksi_ibfk_1` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `detail_transaksi_ibfk_2` FOREIGN KEY (`id_layanan`) REFERENCES `layanan` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE = InnoDB CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of detail_transaksi
-- ----------------------------

SET FOREIGN_KEY_CHECKS = 1;
