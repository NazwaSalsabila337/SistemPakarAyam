-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 13, 2026 at 03:59 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `spk_ayam`
--

-- --------------------------------------------------------

--
-- Table structure for table `gejala`
--

CREATE TABLE `gejala` (
  `id_gejala` int NOT NULL,
  `teks` text NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `gejala`
--

INSERT INTO `gejala` (`id_gejala`, `teks`, `aktif`) VALUES
(1, 'Katarak pada lensa mata', 1),
(2, 'Ayam tampak sayu', 1),
(3, 'Kedua kaki terjulur ke satu sisi (lumpuh)', 1),
(4, 'Penurunan produksi telur', 1),
(5, 'Keluarnya cairan dari hidung dan mata', 1),
(6, 'Pembengkakan pada muka dan kepala', 1),
(7, 'Pendarahan pada kaki ayam berupa bintik-bintik merah', 0),
(8, 'Nafsu makan menurun', 1),
(9, 'Jengger, kelopak mata, telapak kaki dan perut terlihat kebiruan', 1),
(10, 'Ayam mengalami batuk, bersin, ngorok', 1),
(11, 'Mengalami kelumpuhan', 0),
(12, 'Terdapat bintik-bintik di area tidak berbulu (kutil)', 0),
(13, 'Pertumbuhan ayam lambat', 0),
(14, 'Kesulitan bernafas', 1),
(15, 'Terlihat kurus dan lemah', 1),
(16, 'Kualitas telur jelek', 1),
(17, 'Bentuk-bentuk telur abnormal', 0),
(18, 'Jengger dan pial terlihat pucat', 0),
(19, 'Ayam mengalami diare', 1),
(20, 'Kurus', 0),
(21, 'Depresi, lesu dan lemah', 1),
(22, 'Bulu berdiri dan kotor di bagian perut dan dubur', 0),
(23, 'Batuk darah', 0),
(24, 'Unggas terlihat pucat', 1),
(25, 'Mengalami kelumpuhan', 0),
(26, 'Mata berwarna abu-abu', 0),
(27, 'Bentuk pupil tidak normal', 1),
(28, 'Pembengkakan pada daerah mata', 1),
(29, 'Tortikolis (leher terputar)', 1),
(30, 'Pembengkakan pada tendon fleksor digitalis', 1),
(31, 'Pembengkakan pada telapak kaki', 0),
(32, 'Ayam mengalami kepincangan', 1),
(33, 'Unggas tampak sukar bergerak', 0);

-- --------------------------------------------------------

--
-- Table structure for table `gejala2`
--

CREATE TABLE `gejala2` (
  `id_gejala` int NOT NULL,
  `teks` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `gejala2`
--

INSERT INTO `gejala2` (`id_gejala`, `teks`, `status`) VALUES
(1, 'Katarak pada lensa mata', 1),
(2, 'Ayam tampak sayu', 1),
(3, 'Kedua kaki terjulur ke satu sisi (lumpuh)', 1),
(4, 'Penurunan produksi telur', 1),
(5, 'Keluarnya cairan dari hidung dan mata', 1),
(6, 'Pembengkakan pada muka dan kepala', 1),
(7, 'Nafsu makan menurun', 1),
(8, 'Jengger, kelopak mata, telapak kaki dan perut terlihat kebiruan', 1),
(9, 'Ayam mengalami batuk, bersin, ngorok', 1),
(10, 'Kesulitan bernafas', 1),
(11, 'Terlihat kurus dan lemah', 1),
(12, 'Kualitas telur jelek', 1),
(13, 'Ayam mengalami diare', 1),
(14, 'Depresi, lesu dan lemah', 1),
(15, 'Unggas terlihat pucat', 1),
(16, 'Bentuk pupil tidak normal', 1),
(17, 'Pembengkakan pada daerah mata', 1),
(18, 'Tortikolis (leher terputar)', 1),
(19, 'Pembengkakan pada tendon fleksor digitalis', 1),
(20, 'Ayam mengalami kepincangan', 1);

-- --------------------------------------------------------

--
-- Table structure for table `kelas_count`
--

CREATE TABLE `kelas_count` (
  `id_penyakit` int NOT NULL,
  `Hi` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kelas_count`
--

INSERT INTO `kelas_count` (`id_penyakit`, `Hi`) VALUES
(1, 20),
(2, 15),
(3, 15),
(4, 15),
(5, 15);

-- --------------------------------------------------------

--
-- Table structure for table `konsultasi`
--

CREATE TABLE `konsultasi` (
  `id` int NOT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `tanggal` datetime DEFAULT CURRENT_TIMESTAMP,
  `hasil_summary` text,
  `posterior_json` text,
  `jawaban_json` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `konsultasi`
--

INSERT INTO `konsultasi` (`id`, `user_name`, `email`, `tanggal`, `hasil_summary`, `posterior_json`, `jawaban_json`) VALUES
(22, 'pengguna', NULL, '2025-12-03 20:55:43', 'Cacar Unggas (Fowlpox) (85.74%)', '{\"2\":0.8574345444907465,\"3\":0.13394143904455533,\"1\":0.004088020926767277,\"5\":0.0034343958729373078,\"4\":0.0011015996649935168}', '{\"1\":\"TIDAK\",\"2\":\"TIDAK\",\"3\":\"TIDAK\",\"4\":\"TIDAK\",\"5\":\"TIDAK\",\"6\":\"TIDAK\",\"7\":\"TIDAK\",\"8\":\"TIDAK\",\"9\":\"TIDAK\",\"10\":\"TIDAK\",\"11\":\"TIDAK\",\"12\":\"TIDAK\",\"13\":\"TIDAK\",\"14\":\"TIDAK\",\"15\":\"TIDAK\",\"16\":\"TIDAK\",\"17\":\"TIDAK\",\"18\":\"TIDAK\",\"19\":\"TIDAK\",\"20\":\"TIDAK\"}'),
(23, 'babu', NULL, '2025-12-03 20:56:40', 'Newcastle Disease (ND) (72.47%)', '{\"4\":0.7247037370975804,\"1\":0.2690005895092436,\"5\":0.005824934276200377,\"3\":0.0003177236877927456,\"2\":0.00015301542918272684}', '{\"1\":\"YA\",\"2\":\"YA\",\"3\":\"TIDAK\",\"4\":\"YA\",\"5\":\"TIDAK\",\"6\":\"YA\",\"7\":\"TIDAK\",\"8\":\"TIDAK\",\"9\":\"TIDAK\",\"10\":\"YA\",\"11\":\"YA\",\"12\":\"YA\",\"13\":\"TIDAK\",\"14\":\"YA\",\"15\":\"YA\",\"16\":\"TIDAK\",\"17\":\"TIDAK\",\"18\":\"YA\",\"19\":\"YA\",\"20\":\"TIDAK\"}'),
(24, 'testttt', NULL, '2025-12-04 18:53:42', 'Cacar Unggas (Fowlpox) (56.12%)', '{\"2\":0.5611793395683773,\"3\":0.43157102530282926,\"1\":0.004280887255714655,\"5\":0.0022477657567855453,\"4\":0.0007209821162931675}', '{\"1\":\"YA\",\"2\":\"TIDAK\",\"3\":\"TIDAK\",\"4\":\"TIDAK\",\"5\":\"TIDAK\",\"6\":\"TIDAK\",\"7\":\"TIDAK\",\"8\":\"TIDAK\",\"9\":\"TIDAK\",\"10\":\"TIDAK\",\"11\":\"TIDAK\",\"12\":\"TIDAK\",\"13\":\"TIDAK\",\"14\":\"TIDAK\",\"15\":\"TIDAK\",\"16\":\"TIDAK\",\"17\":\"TIDAK\",\"18\":\"TIDAK\",\"19\":\"TIDAK\",\"20\":\"TIDAK\"}'),
(25, 'apayahh', NULL, '2025-12-05 21:14:59', 'Avian Influenza (AI) (75.7%)', '{\"1\":0.75696780113574,\"4\":0.17945783126430748,\"5\":0.03204604129719802,\"3\":0.03146338600088502,\"2\":6.494030186930039e-5}', '{\"1\":\"TIDAK\",\"2\":\"TIDAK\",\"3\":\"YA\",\"4\":\"YA\",\"5\":\"YA\",\"6\":\"TIDAK\",\"7\":\"TIDAK\",\"8\":\"TIDAK\",\"9\":\"YA\",\"10\":\"YA\",\"11\":\"YA\",\"12\":\"TIDAK\",\"13\":\"TIDAK\",\"14\":\"TIDAK\",\"15\":\"YA\",\"16\":\"YA\",\"17\":\"YA\",\"18\":\"TIDAK\",\"19\":\"YA\",\"20\":\"TIDAK\"}'),
(26, 'putri', NULL, '2025-12-05 21:19:42', 'Newcastle Disease (ND) (49.34%)', '{\"4\":0.4934226397310272,\"1\":0.4807741525221727,\"5\":0.025191264113903176,\"2\":0.0004985284178385303,\"3\":0.00011341521505826553}', '{\"1\":\"TIDAK\",\"2\":\"YA\",\"3\":\"TIDAK\",\"4\":\"YA\",\"5\":\"TIDAK\",\"6\":\"YA\",\"7\":\"TIDAK\",\"8\":\"YA\",\"9\":\"TIDAK\",\"10\":\"YA\",\"11\":\"TIDAK\",\"12\":\"YA\",\"13\":\"TIDAK\",\"14\":\"YA\",\"15\":\"TIDAK\",\"16\":\"TIDAK\",\"17\":\"TIDAK\",\"18\":\"YA\",\"19\":\"YA\",\"20\":\"TIDAK\"}'),
(29, 'pengguna', NULL, '2025-12-05 21:36:22', 'Avian Influenza (AI) (73.67%)', '{\"1\":0.7367202453648877,\"4\":0.24678749926993693,\"3\":0.015186923031996247,\"5\":0.0009948601633456896,\"2\":0.0003104721698334426}', '{\"1\":\"YA\",\"2\":\"TIDAK\",\"3\":\"YA\",\"4\":\"TIDAK\",\"5\":\"YA\",\"6\":\"TIDAK\",\"7\":\"YA\",\"8\":\"TIDAK\",\"9\":\"YA\",\"10\":\"TIDAK\",\"11\":\"YA\",\"12\":\"TIDAK\",\"13\":\"YA\",\"14\":\"TIDAK\",\"15\":\"YA\",\"16\":\"TIDAK\",\"17\":\"YA\",\"18\":\"TIDAK\",\"19\":\"YA\",\"20\":\"TIDAK\"}'),
(38, 'wawung', NULL, '2025-12-05 22:19:05', 'Newcastle Disease (ND) (49.98%)', '{\"4\":0.49983227732765606,\"1\":0.4850071180528546,\"3\":0.011826696182514666,\"2\":0.0027523947479306766,\"5\":0.0005815136890441001}', '{\"1\":\"TIDAK\",\"2\":\"TIDAK\",\"3\":\"TIDAK\",\"4\":\"TIDAK\",\"5\":\"TIDAK\",\"6\":\"YA\",\"7\":\"YA\",\"8\":\"YA\",\"9\":\"YA\",\"10\":\"YA\",\"11\":\"TIDAK\",\"12\":\"TIDAK\",\"13\":\"TIDAK\",\"14\":\"TIDAK\",\"15\":\"YA\",\"16\":\"YA\",\"17\":\"YA\",\"18\":\"YA\",\"19\":\"YA\",\"20\":\"YA\"}'),
(40, 'acung', NULL, '2025-12-06 11:28:21', 'Avian Influenza (AI) (74.34%)', '{\"1\":0.74337506525425,\"4\":0.24867515268301785,\"3\":0.007714638961530973,\"5\":0.0001777425136897893,\"2\":5.7400587511392244e-5}', '{\"1\":\"YA\",\"2\":\"YA\",\"3\":\"YA\",\"4\":\"TIDAK\",\"5\":\"YA\",\"6\":\"TIDAK\",\"7\":\"TIDAK\",\"8\":\"YA\",\"9\":\"TIDAK\",\"10\":\"TIDAK\",\"11\":\"TIDAK\",\"12\":\"TIDAK\",\"13\":\"YA\",\"14\":\"YA\",\"15\":\"TIDAK\",\"16\":\"TIDAK\",\"17\":\"TIDAK\",\"18\":\"TIDAK\",\"19\":\"TIDAK\",\"20\":\"TIDAK\"}'),
(42, 'Udin', NULL, '2025-12-07 11:37:12', 'Newcastle Disease (ND) (53.08%)', '{\"4\":0.530803300274596,\"1\":0.38429101931265097,\"3\":0.08345206837272527,\"2\":0.0009834418831802727,\"5\":0.00047017015684753865}', '{\"1\":\"TIDAK\",\"2\":\"TIDAK\",\"3\":\"YA\",\"4\":\"YA\",\"5\":\"TIDAK\",\"6\":\"YA\",\"7\":\"TIDAK\",\"8\":\"TIDAK\",\"9\":\"YA\",\"10\":\"TIDAK\",\"11\":\"YA\",\"12\":\"YA\",\"13\":\"TIDAK\",\"14\":\"YA\",\"15\":\"TIDAK\",\"16\":\"TIDAK\",\"17\":\"YA\",\"18\":\"YA\",\"19\":\"TIDAK\",\"20\":\"YA\"}'),
(43, 'Embul', NULL, '2025-12-07 12:43:30', 'Avian Influenza (AI) (97.92%)', '{\"1\":0.9791732902504534,\"5\":0.008060967538019853,\"4\":0.0059866367710988,\"2\":0.004679382516401539,\"3\":0.0020997229240263355}', '{\"1\":\"YA\",\"2\":\"YA\",\"3\":\"TIDAK\",\"4\":\"TIDAK\",\"5\":\"YA\",\"6\":\"YA\",\"7\":\"TIDAK\",\"8\":\"YA\",\"9\":\"TIDAK\",\"10\":\"YA\",\"11\":\"TIDAK\",\"12\":\"YA\",\"13\":\"TIDAK\",\"14\":\"TIDAK\",\"15\":\"YA\",\"16\":\"YA\",\"17\":\"YA\",\"18\":\"TIDAK\",\"19\":\"YA\",\"20\":\"TIDAK\"}'),
(44, 'Kiara', NULL, '2025-12-08 12:59:42', 'Avian Influenza (AI) (84.44%)', '{\"1\":0.8443539742144025,\"4\":0.1279541416378594,\"5\":0.02592296633372269,\"3\":0.0016047550587542658,\"2\":0.00016416275526117563}', '{\"1\":\"TIDAK\",\"2\":\"YA\",\"3\":\"TIDAK\",\"4\":\"YA\",\"5\":\"TIDAK\",\"6\":\"YA\",\"7\":\"YA\",\"8\":\"TIDAK\",\"9\":\"YA\",\"10\":\"TIDAK\",\"11\":\"TIDAK\",\"12\":\"YA\",\"13\":\"TIDAK\",\"14\":\"YA\",\"15\":\"TIDAK\",\"16\":\"YA\",\"17\":\"TIDAK\",\"18\":\"TIDAK\",\"19\":\"YA\",\"20\":\"YA\"}'),
(46, 'test manual 1-10 gejala', NULL, '2025-12-21 20:45:16', 'Avian Influenza (AI) (80.82%)', '{\"1\":0.8081674384412654,\"5\":0.11748526388736652,\"4\":0.07434614355372418,\"2\":6.25962111954015e-7,\"3\":5.281555319611933e-7}', '{\"1\":\"YA\",\"2\":\"YA\",\"3\":\"YA\",\"4\":\"YA\",\"5\":\"YA\",\"6\":\"YA\",\"7\":\"YA\",\"8\":\"YA\",\"9\":\"YA\",\"10\":\"YA\",\"11\":\"TIDAK\",\"12\":\"TIDAK\",\"13\":\"TIDAK\",\"14\":\"TIDAK\",\"15\":\"TIDAK\",\"16\":\"TIDAK\",\"17\":\"TIDAK\",\"18\":\"TIDAK\",\"19\":\"TIDAK\",\"20\":\"TIDAK\"}'),
(56, 'cicii', NULL, '2025-12-24 21:56:22', 'Avian Influenza (AI) (89.71%)', '{\"1\":0.8971369506763581,\"4\":0.0693258380055771,\"5\":0.03353630863459552,\"3\":7.91503787704612e-7,\"2\":1.1117968156509344e-7}', '{\"1\":\"YA\",\"2\":\"YA\",\"3\":\"YA\",\"4\":\"YA\",\"5\":\"YA\",\"6\":\"YA\",\"7\":\"YA\",\"8\":\"YA\",\"9\":\"YA\",\"10\":\"YA\",\"11\":\"YA\",\"12\":\"TIDAK\",\"13\":\"TIDAK\",\"14\":\"TIDAK\",\"15\":\"TIDAK\",\"16\":\"TIDAK\",\"17\":\"TIDAK\",\"18\":\"TIDAK\",\"19\":\"TIDAK\",\"20\":\"TIDAK\"}'),
(57, 'acung', NULL, '2025-12-25 11:40:49', 'Marek\'s Disease (99.76%)', '{\"3\":0.997648193770827,\"4\":0.001498138702416133,\"1\":0.0008386751002376471,\"2\":1.4992253296616053e-5,\"5\":1.7322246068932553e-10}', '{\"1\":\"YA\",\"2\":\"YA\",\"3\":\"YA\",\"4\":\"TIDAK\",\"5\":\"TIDAK\",\"6\":\"YA\",\"7\":\"TIDAK\",\"8\":\"YA\",\"9\":\"TIDAK\",\"10\":\"TIDAK\",\"11\":\"YA\",\"12\":\"TIDAK\",\"13\":\"TIDAK\",\"14\":\"YA\",\"15\":\"TIDAK\",\"16\":\"YA\",\"17\":\"YA\",\"18\":\"YA\",\"19\":\"YA\",\"20\":\"YA\"}'),
(58, 'suho', NULL, '2025-12-25 11:44:42', 'Avian Influenza (AI) (71.74%)', '{\"1\":0.7173726347049919,\"5\":0.26556916537815706,\"4\":0.017058188979874437,\"2\":1.0747262908660347e-8,\"3\":1.897137809272364e-10}', '{\"1\":\"TIDAK\",\"2\":\"YA\",\"3\":\"TIDAK\",\"4\":\"YA\",\"5\":\"YA\",\"6\":\"YA\",\"7\":\"YA\",\"8\":\"YA\",\"9\":\"YA\",\"10\":\"YA\",\"11\":\"YA\",\"12\":\"YA\",\"13\":\"YA\",\"14\":\"TIDAK\",\"15\":\"YA\",\"16\":\"TIDAK\",\"17\":\"TIDAK\",\"18\":\"TIDAK\",\"19\":\"TIDAK\",\"20\":\"TIDAK\"}'),
(59, 'nining', NULL, '2025-12-25 11:45:46', 'Infectious Bronchitis (IB) (98.05%)', '{\"5\":0.9804692853855432,\"1\":0.01748855517856513,\"4\":0.0020421456520862712,\"2\":1.3326391776734116e-8,\"3\":4.5741365191669546e-10}', '{\"1\":\"TIDAK\",\"2\":\"YA\",\"3\":\"TIDAK\",\"4\":\"YA\",\"5\":\"YA\",\"6\":\"TIDAK\",\"7\":\"YA\",\"8\":\"TIDAK\",\"9\":\"YA\",\"10\":\"YA\",\"11\":\"TIDAK\",\"12\":\"YA\",\"13\":\"TIDAK\",\"14\":\"TIDAK\",\"15\":\"YA\",\"16\":\"TIDAK\",\"17\":\"TIDAK\",\"18\":\"TIDAK\",\"19\":\"TIDAK\",\"20\":\"TIDAK\"}'),
(60, 'pengguna', NULL, '2026-01-04 20:40:13', 'Avian Influenza (AI) (93.13%)', '{\"1\":0.9312989998453712,\"4\":0.057078542378561026,\"3\":0.010293115559954718,\"5\":0.0013250268358429439,\"2\":4.315380270033974e-6}', '{\"1\":\"YA\",\"2\":\"YA\",\"3\":\"YA\",\"4\":\"YA\",\"5\":\"YA\",\"6\":\"TIDAK\",\"7\":\"YA\",\"8\":\"TIDAK\",\"9\":\"YA\",\"10\":\"TIDAK\",\"11\":\"YA\",\"12\":\"TIDAK\",\"13\":\"YA\",\"14\":\"TIDAK\",\"15\":\"TIDAK\",\"16\":\"YA\",\"17\":\"YA\",\"18\":\"TIDAK\",\"19\":\"YA\",\"20\":\"TIDAK\"}'),
(61, 'teste', NULL, '2026-01-04 21:55:16', 'Avian Influenza (AI) (80.82%)', '{\"1\":0.8081674384412654,\"5\":0.11748526388736652,\"4\":0.07434614355372418,\"2\":6.25962111954015e-7,\"3\":5.281555319611933e-7}', '{\"1\":\"YA\",\"2\":\"YA\",\"3\":\"YA\",\"4\":\"YA\",\"5\":\"YA\",\"6\":\"YA\",\"7\":\"YA\",\"8\":\"YA\",\"9\":\"YA\",\"10\":\"YA\",\"11\":\"TIDAK\",\"12\":\"TIDAK\",\"13\":\"TIDAK\",\"14\":\"TIDAK\",\"15\":\"TIDAK\",\"16\":\"TIDAK\",\"17\":\"TIDAK\",\"18\":\"TIDAK\",\"19\":\"TIDAK\",\"20\":\"TIDAK\"}'),
(62, 'test', NULL, '2026-01-12 06:16:52', 'Avian Influenza (AI) (80.82%)', '{\"1\":0.8081674384412654,\"5\":0.11748526388736652,\"4\":0.07434614355372418,\"2\":6.25962111954015e-7,\"3\":5.281555319611933e-7}', '{\"1\":\"YA\",\"2\":\"YA\",\"3\":\"YA\",\"4\":\"YA\",\"5\":\"YA\",\"6\":\"YA\",\"7\":\"YA\",\"8\":\"YA\",\"9\":\"YA\",\"10\":\"YA\",\"11\":\"TIDAK\",\"12\":\"TIDAK\",\"13\":\"TIDAK\",\"14\":\"TIDAK\",\"15\":\"TIDAK\",\"16\":\"TIDAK\",\"17\":\"TIDAK\",\"18\":\"TIDAK\",\"19\":\"TIDAK\",\"20\":\"TIDAK\"}'),
(63, 'atom', NULL, '2026-01-12 08:21:51', 'Newcastle Disease (ND) (83.45%)', '{\"4\":0.834546260489366,\"1\":0.1478958483385921,\"3\":0.017490001191980496,\"5\":4.225127838971815e-5,\"2\":2.5638701671745955e-5}', '{\"1\":\"YA\",\"2\":\"YA\",\"3\":\"YA\",\"4\":\"TIDAK\",\"5\":\"TIDAK\",\"6\":\"YA\",\"7\":\"YA\",\"8\":\"YA\",\"9\":\"TIDAK\",\"10\":\"YA\",\"11\":\"YA\",\"12\":\"TIDAK\",\"13\":\"YA\",\"14\":\"TIDAK\",\"15\":\"TIDAK\",\"16\":\"TIDAK\",\"17\":\"TIDAK\",\"18\":\"TIDAK\",\"19\":\"YA\",\"20\":\"YA\"}'),
(64, 'pengguna', NULL, '2026-01-12 08:52:14', 'Avian Influenza (AI) (80.82%)', '{\"1\":0.8081674384412654,\"5\":0.11748526388736652,\"4\":0.07434614355372418,\"2\":6.25962111954015e-7,\"3\":5.281555319611933e-7}', '{\"1\":\"YA\",\"2\":\"YA\",\"3\":\"YA\",\"4\":\"YA\",\"5\":\"YA\",\"6\":\"YA\",\"7\":\"YA\",\"8\":\"YA\",\"9\":\"YA\",\"10\":\"YA\",\"11\":\"TIDAK\",\"12\":\"TIDAK\",\"13\":\"TIDAK\",\"14\":\"TIDAK\",\"15\":\"TIDAK\",\"16\":\"TIDAK\",\"17\":\"TIDAK\",\"18\":\"TIDAK\",\"19\":\"TIDAK\",\"20\":\"TIDAK\"}'),
(70, 'nazwa', NULL, '2026-01-12 16:28:32', 'Avian Influenza (AI) (80.82%)', '{\"1\":0.8081674384412654,\"5\":0.11748526388736652,\"4\":0.07434614355372418,\"2\":6.25962111954015e-7,\"3\":5.281555319611933e-7}', '{\"1\":\"YA\",\"2\":\"YA\",\"3\":\"YA\",\"4\":\"YA\",\"5\":\"YA\",\"6\":\"YA\",\"7\":\"YA\",\"8\":\"YA\",\"9\":\"YA\",\"10\":\"YA\",\"11\":\"TIDAK\",\"12\":\"TIDAK\",\"13\":\"TIDAK\",\"14\":\"TIDAK\",\"15\":\"TIDAK\",\"16\":\"TIDAK\",\"17\":\"TIDAK\",\"18\":\"TIDAK\",\"19\":\"TIDAK\",\"20\":\"TIDAK\"}'),
(72, 'dudung', NULL, '2026-01-12 16:29:27', 'Cacar Unggas (Fowlpox) (85.74%)', '{\"2\":0.8574345444907465,\"3\":0.13394143904455533,\"1\":0.004088020926767277,\"5\":0.0034343958729373078,\"4\":0.0011015996649935168}', '{\"1\":\"TIDAK\",\"2\":\"TIDAK\",\"3\":\"TIDAK\",\"4\":\"TIDAK\",\"5\":\"TIDAK\",\"6\":\"TIDAK\",\"7\":\"TIDAK\",\"8\":\"TIDAK\",\"9\":\"TIDAK\",\"10\":\"TIDAK\",\"11\":\"TIDAK\",\"12\":\"TIDAK\",\"13\":\"TIDAK\",\"14\":\"TIDAK\",\"15\":\"TIDAK\",\"16\":\"TIDAK\",\"17\":\"TIDAK\",\"18\":\"TIDAK\",\"19\":\"TIDAK\",\"20\":\"TIDAK\"}'),
(75, 'nyoba', 'nyoba@gmail.com', '2026-01-12 16:41:12', 'Avian Influenza (AI) (80.82%)', '{\"1\":0.8081674384412654,\"5\":0.11748526388736652,\"4\":0.07434614355372418,\"2\":6.25962111954015e-7,\"3\":5.281555319611933e-7}', '{\"1\":\"YA\",\"2\":\"YA\",\"3\":\"YA\",\"4\":\"YA\",\"5\":\"YA\",\"6\":\"YA\",\"7\":\"YA\",\"8\":\"YA\",\"9\":\"YA\",\"10\":\"YA\",\"11\":\"TIDAK\",\"12\":\"TIDAK\",\"13\":\"TIDAK\",\"14\":\"TIDAK\",\"15\":\"TIDAK\",\"16\":\"TIDAK\",\"17\":\"TIDAK\",\"18\":\"TIDAK\",\"19\":\"TIDAK\",\"20\":\"TIDAK\"}'),
(76, 'rudinn', 'rudiin@gmail.com', '2026-01-12 16:43:01', 'Avian Influenza (AI) (66%)', '{\"1\":0.660001186231015,\"3\":0.202387266606393,\"2\":0.06763225767061212,\"5\":0.05298866616603766,\"4\":0.016990623325942332}', '{\"1\":\"TIDAK\",\"2\":\"TIDAK\",\"3\":\"TIDAK\",\"4\":\"TIDAK\",\"5\":\"YA\",\"6\":\"YA\",\"7\":\"TIDAK\",\"8\":\"TIDAK\",\"9\":\"TIDAK\",\"10\":\"TIDAK\",\"11\":\"TIDAK\",\"12\":\"YA\",\"13\":\"YA\",\"14\":\"TIDAK\",\"15\":\"TIDAK\",\"16\":\"YA\",\"17\":\"TIDAK\",\"18\":\"TIDAK\",\"19\":\"TIDAK\",\"20\":\"YA\"}'),
(77, 'suho', 'suhoadrino@gmail.com', '2026-01-12 17:01:30', 'Newcastle Disease (ND) (67.87%)', '{\"4\":0.6787484542821007,\"1\":0.25903482266045824,\"3\":0.06205700153436317,\"5\":0.00011293708277732405,\"2\":4.678444030037164e-5}', '{\"1\":\"TIDAK\",\"2\":\"TIDAK\",\"3\":\"YA\",\"4\":\"TIDAK\",\"5\":\"YA\",\"6\":\"TIDAK\",\"7\":\"YA\",\"8\":\"TIDAK\",\"9\":\"TIDAK\",\"10\":\"YA\",\"11\":\"YA\",\"12\":\"TIDAK\",\"13\":\"TIDAK\",\"14\":\"YA\",\"15\":\"TIDAK\",\"16\":\"TIDAK\",\"17\":\"YA\",\"18\":\"TIDAK\",\"19\":\"YA\",\"20\":\"YA\"}'),
(78, 'kelompok2', 'kelompok2@gmail.com', '2026-01-12 17:08:08', 'Avian Influenza (AI) (80.82%)', '{\"1\":0.8081674384412654,\"5\":0.11748526388736652,\"4\":0.07434614355372418,\"2\":6.25962111954015e-7,\"3\":5.281555319611933e-7}', '{\"1\":\"YA\",\"2\":\"YA\",\"3\":\"YA\",\"4\":\"YA\",\"5\":\"YA\",\"6\":\"YA\",\"7\":\"YA\",\"8\":\"YA\",\"9\":\"YA\",\"10\":\"YA\",\"11\":\"TIDAK\",\"12\":\"TIDAK\",\"13\":\"TIDAK\",\"14\":\"TIDAK\",\"15\":\"TIDAK\",\"16\":\"TIDAK\",\"17\":\"TIDAK\",\"18\":\"TIDAK\",\"19\":\"TIDAK\",\"20\":\"TIDAK\"}'),
(79, '10gejala', 'pembuktian@gmail.com', '2026-01-12 17:32:55', 'Avian Influenza (AI) (80.82%)', '{\"1\":0.8081674384412654,\"5\":0.11748526388736652,\"4\":0.07434614355372418,\"2\":6.25962111954015e-7,\"3\":5.281555319611933e-7}', '{\"1\":\"YA\",\"2\":\"YA\",\"3\":\"YA\",\"4\":\"YA\",\"5\":\"YA\",\"6\":\"YA\",\"7\":\"YA\",\"8\":\"YA\",\"9\":\"YA\",\"10\":\"YA\",\"11\":\"TIDAK\",\"12\":\"TIDAK\",\"13\":\"TIDAK\",\"14\":\"TIDAK\",\"15\":\"TIDAK\",\"16\":\"TIDAK\",\"17\":\"TIDAK\",\"18\":\"TIDAK\",\"19\":\"TIDAK\",\"20\":\"TIDAK\"}');

-- --------------------------------------------------------

--
-- Table structure for table `penyakit`
--

CREATE TABLE `penyakit` (
  `id_penyakit` int NOT NULL,
  `nama` varchar(50) NOT NULL,
  `deskripsi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `penyakit`
--

INSERT INTO `penyakit` (`id_penyakit`, `nama`, `deskripsi`) VALUES
(1, 'Avian Influenza (AI)', 'Penyakit yang menyerang sistem pernapasan unggas, dengan gejala batuk, bersin, pembengkakan muka dan warna kebiruan pada jengger.'),
(2, 'Cacar Unggas (Fowlpox)', 'Disebabkan oleh virus pox, ditandai dengan adanya bintik atau kutil pada area tidak berbulu.'),
(3, 'Marek\'s Disease', 'Penyakit viral yang menyerang saraf dan mata, menyebabkan kelumpuhan dan mata abu-abu.'),
(4, 'Newcastle Disease (ND)', 'Infeksi virus yang menyerang pernapasan, pencernaan dan saraf. Gejala termasuk tortikolis dan kelumpuhan.'),
(5, 'Infectious Bronchitis (IB)', 'Penyakit virus yang menyerang sistem pernapasan dan produksi telur pada ayam.');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `k` varchar(100) NOT NULL,
  `v` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `training_counts`
--

CREATE TABLE `training_counts` (
  `id` int NOT NULL,
  `id_penyakit` int NOT NULL,
  `id_gejala` int NOT NULL,
  `jumlah` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `training_counts`
--

INSERT INTO `training_counts` (`id`, `id_penyakit`, `id_gejala`, `jumlah`) VALUES
(21, 2, 1, 0),
(22, 2, 2, 2),
(23, 2, 3, 0),
(24, 2, 4, 0),
(25, 2, 5, 0),
(26, 2, 6, 13),
(27, 2, 7, 1),
(28, 2, 8, 0),
(29, 2, 9, 0),
(30, 2, 10, 0),
(31, 2, 11, 1),
(32, 2, 12, 0),
(33, 2, 13, 0),
(34, 2, 14, 0),
(35, 2, 15, 1),
(36, 2, 16, 0),
(37, 2, 17, 12),
(38, 2, 18, 0),
(39, 2, 19, 2),
(40, 2, 20, 0),
(41, 3, 1, 3),
(42, 3, 2, 2),
(43, 3, 3, 11),
(44, 3, 4, 0),
(45, 3, 5, 0),
(46, 3, 6, 1),
(47, 3, 7, 0),
(48, 3, 8, 1),
(49, 3, 9, 0),
(50, 3, 10, 0),
(51, 3, 11, 8),
(52, 3, 12, 0),
(53, 3, 13, 0),
(54, 3, 14, 1),
(55, 3, 15, 0),
(56, 3, 16, 9),
(57, 3, 17, 7),
(58, 3, 18, 2),
(59, 3, 19, 6),
(60, 3, 20, 10),
(61, 4, 1, 0),
(62, 4, 2, 12),
(63, 4, 3, 9),
(64, 4, 4, 2),
(65, 4, 5, 7),
(66, 4, 6, 3),
(67, 4, 7, 8),
(68, 4, 8, 2),
(69, 4, 9, 11),
(70, 4, 10, 13),
(71, 4, 11, 6),
(72, 4, 12, 1),
(73, 4, 13, 5),
(74, 4, 14, 9),
(75, 4, 15, 4),
(76, 4, 16, 0),
(77, 4, 17, 1),
(78, 4, 18, 8),
(79, 4, 19, 2),
(80, 4, 20, 6),
(81, 5, 1, 0),
(82, 5, 2, 6),
(83, 5, 3, 0),
(84, 5, 4, 10),
(85, 5, 5, 12),
(86, 5, 6, 2),
(87, 5, 7, 9),
(88, 5, 8, 1),
(89, 5, 9, 13),
(90, 5, 10, 14),
(91, 5, 11, 2),
(92, 5, 12, 11),
(93, 5, 13, 1),
(94, 5, 14, 0),
(95, 5, 15, 1),
(96, 5, 16, 0),
(97, 5, 17, 0),
(98, 5, 18, 0),
(99, 5, 19, 0),
(100, 5, 20, 0),
(121, 1, 1, 1),
(122, 1, 2, 14),
(123, 1, 3, 3),
(124, 1, 4, 5),
(125, 1, 5, 16),
(126, 1, 6, 8),
(127, 1, 7, 11),
(128, 1, 8, 7),
(129, 1, 9, 15),
(130, 1, 10, 13),
(131, 1, 11, 9),
(132, 1, 12, 4),
(133, 1, 13, 5),
(134, 1, 14, 10),
(135, 1, 15, 3),
(136, 1, 16, 2),
(137, 1, 17, 6),
(138, 1, 18, 2),
(139, 1, 19, 1),
(140, 1, 20, 3);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(150) DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'admin',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `role`, `created_at`) VALUES
(1, 'admin', 'admin123', 'Administrator', 'admin', '2025-11-25 18:53:50'),
(2, 'wawa', '123', 'Nazwa Salsabila', 'user', '2025-12-03 20:41:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `gejala`
--
ALTER TABLE `gejala`
  ADD PRIMARY KEY (`id_gejala`);

--
-- Indexes for table `gejala2`
--
ALTER TABLE `gejala2`
  ADD PRIMARY KEY (`id_gejala`);

--
-- Indexes for table `kelas_count`
--
ALTER TABLE `kelas_count`
  ADD PRIMARY KEY (`id_penyakit`);

--
-- Indexes for table `konsultasi`
--
ALTER TABLE `konsultasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `penyakit`
--
ALTER TABLE `penyakit`
  ADD PRIMARY KEY (`id_penyakit`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`k`);

--
-- Indexes for table `training_counts`
--
ALTER TABLE `training_counts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_penyakit_gejala` (`id_penyakit`,`id_gejala`),
  ADD KEY `id_gejala` (`id_gejala`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `konsultasi`
--
ALTER TABLE `konsultasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT for table `training_counts`
--
ALTER TABLE `training_counts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=141;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `training_counts`
--
ALTER TABLE `training_counts`
  ADD CONSTRAINT `training_counts_ibfk_1` FOREIGN KEY (`id_penyakit`) REFERENCES `penyakit` (`id_penyakit`) ON DELETE CASCADE,
  ADD CONSTRAINT `training_counts_ibfk_2` FOREIGN KEY (`id_gejala`) REFERENCES `gejala` (`id_gejala`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
