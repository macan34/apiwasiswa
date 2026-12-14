-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2026 at 04:14 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_whatsapp_api`
--

-- --------------------------------------------------------

--
-- Table structure for table `log_whatsapp`
--

CREATE TABLE `log_whatsapp` (
  `id` int(11) NOT NULL,
  `no_tujuan` varchar(20) NOT NULL,
  `pesan` text NOT NULL,
  `status` enum('success','failed') NOT NULL,
  `response_api` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `log_whatsapp`
--

INSERT INTO `log_whatsapp` (`id`, `no_tujuan`, `pesan`, `status`, `response_api`, `created_at`) VALUES
(1, '089519104607', 'Halo NAUFAL MARTINO ADISTAMA 👋\n\nRegistrasi akun Anda telah berhasil.\n\nEmail:\nnaufal@gmail.com\n\nNomor WhatsApp:\n089519104607\n\nTerima kasih telah melakukan registrasi.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178347185],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":996,\"remaining\":995,\"used\":1}},\"requestid\":724353622,\"status\":true,\"target\":[\"6289519104607\"]}', '2026-09-10 01:23:12'),
(2, '089519104607', 'Halo akbar 👋\n\nData akun Anda berhasil diperbarui.\n\nDetail Perubahan:\nNama: akbar\nEmail: naufal@gmail.com\nNo. WA: 089519104607', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178350782],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":995,\"remaining\":994,\"used\":1}},\"requestid\":724380695,\"status\":true,\"target\":[\"6289519104607\"]}', '2026-09-10 01:38:24'),
(3, '089519104607', 'Halo akbar,\n\nAkun Anda telah dihapus dari sistem kami.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178350832],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":994,\"remaining\":993,\"used\":1}},\"requestid\":724381169,\"status\":true,\"target\":[\"6289519104607\"]}', '2026-09-10 01:38:43'),
(4, '082336802600', 'Halo NAUFAL MARTINO ADISTAMA 👋\n\nRegistrasi akun Anda telah berhasil.\n\nEmail:\nnaufal@gmail.com\n\nNomor WhatsApp:\n082336802600\n\nTerima kasih telah melakukan registrasi.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178356172],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":993,\"remaining\":992,\"used\":1}},\"requestid\":724414760,\"status\":true,\"target\":[\"6282336802600\"]}', '2026-09-10 01:56:58'),
(5, '082336802600', 'Halo NAUFAL MARTINO ADISTAMA 👋\n\nRegistrasi akun Anda telah berhasil.\n\nEmail:\nmartinoo@gmail.com\n\nNomor WhatsApp:\n082336802600\n\nTerima kasih telah melakukan registrasi.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178364544],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":990,\"remaining\":989,\"used\":1}},\"requestid\":724458693,\"status\":true,\"target\":[\"6282336802600\"]}', '2026-09-10 02:19:39'),
(6, '6282336802600', 'Halo NAUFAL MARTINO ADISTAMA 👋\n\nKami mendeteksi aktivitas login pada akun Anda pada 2026-09-10 04:27:04 WIB.\n\nJika ini bukan Anda, segera ubah kata sandi Anda.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178366760],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":989,\"remaining\":988,\"used\":1}},\"requestid\":724471519,\"status\":true,\"target\":[\"6282336802600\"]}', '2026-09-10 02:27:05'),
(7, '6282336802600', 'Halo NAUFAL MARTINO ADISTAMA 👋\n\nKami mendeteksi aktivitas login pada akun Anda pada 2026-09-10 04:32:40 WIB.\n\nJika ini bukan Anda, segera ubah kata sandi Anda.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178368474],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":988,\"remaining\":987,\"used\":1}},\"requestid\":724486434,\"status\":true,\"target\":[\"6282336802600\"]}', '2026-09-10 02:32:40'),
(8, '6282336802600', 'Halo NAUFAL MARTINO ADISTAMA 👋\n\nKami mendeteksi aktivitas login pada akun Anda pada 2026-09-10 04:37:42 WIB.\n\nJika ini bukan Anda, segera ubah kata sandi Anda.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178369737],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":987,\"remaining\":986,\"used\":1}},\"requestid\":724495805,\"status\":true,\"target\":[\"6282336802600\"]}', '2026-09-10 02:37:43'),
(9, '6282336802600', 'Halo NAUFAL MARTINO ADISTAMA 👋\n\nKami mendeteksi aktivitas login pada akun Anda pada 2026-09-10 04:44:23 WIB.\n\nJika ini bukan Anda, segera ubah kata sandi Anda.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178371588],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":986,\"remaining\":985,\"used\":1}},\"requestid\":724510127,\"status\":true,\"target\":[\"6282336802600\"]}', '2026-09-10 02:44:23'),
(10, '6281234567890', 'Halo Administrator 👋\n\nKami mendeteksi aktivitas login pada akun Anda pada 2026-09-10 05:39:49 WIB.\n\nJika ini bukan Anda, segera ubah kata sandi Anda.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178385753],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":985,\"remaining\":984,\"used\":1}},\"requestid\":724627087,\"status\":true,\"target\":[\"6281234567890\"]}', '2026-09-10 03:39:49'),
(11, '6281234567890', 'Halo Administrator 👋\n\nKami mendeteksi aktivitas login pada akun Anda pada 2026-09-10 05:40:28 WIB.\n\nJika ini bukan Anda, segera ubah kata sandi Anda.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178385942],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":984,\"remaining\":983,\"used\":1}},\"requestid\":724628551,\"status\":true,\"target\":[\"6281234567890\"]}', '2026-09-10 03:40:29'),
(12, '6282336802600', 'Halo NAUFAL MARTINO ADISTAMA 👋\n\nKami mendeteksi aktivitas login pada akun Anda pada 2026-09-10 05:47:10 WIB.\n\nJika ini bukan Anda, segera ubah kata sandi Anda.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178387787],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":983,\"remaining\":982,\"used\":1}},\"requestid\":724647287,\"status\":true,\"target\":[\"6282336802600\"]}', '2026-09-10 03:47:10'),
(13, '6281234567890', 'Halo Administrator 👋\n\nKami mendeteksi aktivitas login pada akun Anda pada 2026-09-10 05:50:29 WIB.\n\nJika ini bukan Anda, segera ubah kata sandi Anda.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178388595],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":982,\"remaining\":981,\"used\":1}},\"requestid\":724657068,\"status\":true,\"target\":[\"6281234567890\"]}', '2026-09-10 03:50:30'),
(14, '6282336802600', 'Halo NAUFAL MARTINO ADISTAMA 👋\n\nKami mendeteksi aktivitas login pada akun Anda pada 2026-09-10 06:02:04 WIB.\n\nJika ini bukan Anda, segera ubah kata sandi Anda.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178391836],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":981,\"remaining\":980,\"used\":1}},\"requestid\":724677701,\"status\":true,\"target\":[\"6282336802600\"]}', '2026-09-10 04:02:05'),
(15, '6281234567890', 'Halo Administrator 👋\n\nKami mendeteksi aktivitas login pada akun Anda pada 2026-09-10 06:03:10 WIB.\n\nJika ini bukan Anda, segera ubah kata sandi Anda.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178392173],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":980,\"remaining\":979,\"used\":1}},\"requestid\":724680388,\"status\":true,\"target\":[\"6281234567890\"]}', '2026-09-10 04:03:11'),
(16, '6285235404861', 'Peringatan Keamanan Akun ⚠️\r\n\r\nKami mendeteksi aktivitas mencurigakan. Jika Anda tidak merasa melakukan hal tersebut, harap segera login dan perbarui kata sandi akun Anda demi keamanan.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178392537],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":979,\"remaining\":978,\"used\":1}},\"requestid\":724684055,\"status\":true,\"target\":[\"6285235404861\"]}', '2026-09-10 04:04:38'),
(17, '6281234567890', 'Halo Administrator 👋\n\nKami mendeteksi aktivitas login pada akun Anda pada 2026-09-10 06:09:43 WIB.\n\nJika ini bukan Anda, segera ubah kata sandi Anda.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178393778],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":978,\"remaining\":977,\"used\":1}},\"requestid\":724694256,\"status\":true,\"target\":[\"6281234567890\"]}', '2026-09-10 04:09:43'),
(18, '6282336802600', 'Halo NAUFAL MARTINO ADISTAMA 👋\n\nKami mendeteksi aktivitas login pada akun Anda pada 2026-09-10 06:11:46 WIB.\n\nJika ini bukan Anda, segera ubah kata sandi Anda.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178394717],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":977,\"remaining\":976,\"used\":1}},\"requestid\":724699176,\"status\":true,\"target\":[\"6282336802600\"]}', '2026-09-10 04:11:46'),
(19, '6282336802600', 'Halo NAUFAL MARTINO ADISTAMA,\n\nAkun Anda telah berhasil dihapus dari sistem kami. Terima kasih telah menggunakan layanan kami.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178394744],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":976,\"remaining\":975,\"used\":1}},\"requestid\":724699497,\"status\":true,\"target\":[\"6282336802600\"]}', '2026-09-10 04:11:53'),
(20, '085731637000', 'Halo NAUFAL MARTINO ADISTAMA 👋\n\nRegistrasi akun Anda telah berhasil.\n\nEmail:\nmartino@gmail.com\n\nNomor WhatsApp:\n085731637000\n\nTerima kasih telah melakukan registrasi.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178395073],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":975,\"remaining\":974,\"used\":1}},\"requestid\":724703020,\"status\":true,\"target\":[\"6285731637000\"]}', '2026-09-10 04:13:19'),
(21, '6285731637000', 'Halo NAUFAL MARTINO ADISTAMA 👋\n\nKami mendeteksi aktivitas login pada akun Anda pada 2026-09-10 06:13:57 WIB.\n\nJika ini bukan Anda, segera ubah kata sandi Anda.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178395175],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":974,\"remaining\":973,\"used\":1}},\"requestid\":724704098,\"status\":true,\"target\":[\"6285731637000\"]}', '2026-09-10 04:13:57'),
(22, '6285731637000', 'Halo NAUFAL MARTINO A 👋\n\nProfil akun Anda telah berhasil diperbarui.\n\nDetail Terkini:\nNama: NAUFAL MARTINO A\nEmail: martino@gmail.com\nNo HP: 085731637000', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178395305],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":973,\"remaining\":972,\"used\":1}},\"requestid\":724705227,\"status\":true,\"target\":[\"6285731637000\"]}', '2026-09-10 04:14:39'),
(23, '6285731637000', 'Halo NAUFAL MARTINO A,\n\nAkun Anda telah berhasil dihapus dari sistem kami. Terima kasih telah menggunakan layanan kami.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178395424],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":972,\"remaining\":971,\"used\":1}},\"requestid\":724706374,\"status\":true,\"target\":[\"6285731637000\"]}', '2026-09-10 04:15:09'),
(24, '6281234567890', 'Halo Administrator 👋\n\nKami mendeteksi aktivitas login pada akun Anda pada 2026-09-10 07:50:59 WIB.\n\nJika ini bukan Anda, segera ubah kata sandi Anda.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178417687],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":971,\"remaining\":970,\"used\":1}},\"requestid\":724874081,\"status\":true,\"target\":[\"6281234567890\"]}', '2026-09-10 05:51:00'),
(25, '085731637000', 'Halo NAUFAL MARTINO ADISTAMA 👋\n\nRegistrasi akun Anda telah berhasil.\n\nEmail:\nmartinoo@gmail.com\n\nNomor WhatsApp:\n085731637000\n\nTerima kasih telah melakukan registrasi.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178423286],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":970,\"remaining\":969,\"used\":1}},\"requestid\":724921906,\"status\":true,\"target\":[\"6285731637000\"]}', '2026-09-10 06:14:12'),
(26, '6285731637000', 'Halo NAUFAL MARTINO ADISTAMA 👋\n\nKami mendeteksi aktivitas login pada akun Anda pada 2026-09-10 08:15:24 WIB.\n\nJika ini bukan Anda, segera ubah kata sandi Anda.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178423585],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":969,\"remaining\":968,\"used\":1}},\"requestid\":724924199,\"status\":true,\"target\":[\"6285731637000\"]}', '2026-09-10 06:15:24'),
(27, '6285731637000', 'Halo martin 👋\n\nProfil akun Anda telah berhasil diperbarui.\n\nDetail Terkini:\nNama: martin\nEmail: martinoo@gmail.com\nNo HP: 085731637000', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178423678],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":968,\"remaining\":967,\"used\":1}},\"requestid\":724924891,\"status\":true,\"target\":[\"6285731637000\"]}', '2026-09-10 06:15:53'),
(28, '6285731637000', 'Halo martin,\n\nAkun Anda telah berhasil dihapus dari sistem kami. Terima kasih telah menggunakan layanan kami.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178423717],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":967,\"remaining\":966,\"used\":1}},\"requestid\":724925103,\"status\":true,\"target\":[\"6285731637000\"]}', '2026-09-10 06:16:01'),
(29, '6281234567890', 'Halo Administrator 👋\n\nKami mendeteksi aktivitas login pada akun Anda pada 2026-09-10 08:16:13 WIB.\n\nJika ini bukan Anda, segera ubah kata sandi Anda.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178423801],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":966,\"remaining\":965,\"used\":1}},\"requestid\":724925621,\"status\":true,\"target\":[\"6281234567890\"]}', '2026-09-10 06:16:13'),
(30, '6282336802600', 'Halo NAUFAL MARTINO ADISTAMA! 🎉\n\nAkun Anda telah berhasil dibuat oleh Administrator.\n\nDetail Akun:\n- Email: martin@gmail.com\n- Role: USER\n- Password: 88888888\n\nSilakan segera login dan perbarui kata sandi Anda demi keamanan.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[178424073],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":965,\"remaining\":964,\"used\":1}},\"requestid\":724927367,\"status\":true,\"target\":[\"6282336802600\"]}', '2026-09-10 06:17:11'),
(31, '0812320261214212752', 'Halo TEST_20261214212752 👋\n\nRegistrasi akun Anda telah berhasil.\n\nEmail:\ntest20261214212752@example.local\n\nNomor WhatsApp:\n0812320261214212752\n\nTerima kasih telah melakukan registrasi.', 'failed', '{\"reason\":\"target input invalid\",\"requestid\":1176406162,\"status\":false,\"target\":\"62812320261214212752\"}', '2026-12-14 14:27:53'),
(32, '123455432123433', 'Halo eesdffds 👋\n\nRegistrasi akun Anda telah berhasil.\n\nEmail:\ndsddfsa@gmns.com\n\nNomor WhatsApp:\n123455432123433\n\nTerima kasih telah melakukan registrasi.', 'failed', '{\"reason\":\"target input invalid\",\"requestid\":1176409633,\"status\":false,\"target\":\"123455432123433\"}', '2026-12-14 14:30:58'),
(33, '083837517240', 'Halo AHMAD NUR ADZAN ADIYAKSA ALI 👋\n\nRegistrasi akun Anda telah berhasil.\n\nEmail:\nadzan2@gmain.com\n\nNomor WhatsApp:\n083837517240\n\nTerima kasih telah melakukan registrasi.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[200247539],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":1000,\"remaining\":999,\"used\":1}},\"requestid\":1176415650,\"status\":true,\"target\":[\"6283837517240\"]}', '2026-12-14 14:35:40'),
(34, '6283837517240', 'Halo AHMAD NUR ADZAN ADIYAKSA ALI 👋\n\nKami mendeteksi aktivitas login pada akun Anda pada 2026-12-14 15:36:49 WIB.\n\nJika ini bukan Anda, segera ubah kata sandi Anda.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[200247713],\"process\":\"pending\",\"quota\":{\"6282336802600\":{\"details\":\"deduced from total quota\",\"quota\":999,\"remaining\":998,\"used\":1}},\"requestid\":1176417390,\"status\":true,\"target\":[\"6283837517240\"]}', '2026-12-14 14:36:50'),
(35, '6283837517240', 'Halo AHMAD NUR ADZAN ADIYAKSA ALI 👋\n\nProfil akun Anda telah berhasil diperbarui.\n\nDetail Terkini:\nNama: AHMAD NUR ADZAN ADIYAKSA ALI\nEmail: adzan2@gmain.com\nNo HP: 083837517240', 'success', '{\"detail\":\"success! message in queue\",\"id\":[200248153],\"process\":\"pending\",\"quota\":{\"0882010162305\":{\"details\":\"deduced from total quota\",\"quota\":1000,\"remaining\":999,\"used\":1}},\"requestid\":1176422675,\"status\":true,\"target\":[\"6283837517240\"]}', '2026-12-14 14:41:23'),
(36, '6283837517240', 'Halo AHMAD NUR ADZAN ADIYAKSA ALI,\n\nAkun Anda telah berhasil dihapus dari sistem kami. Terima kasih telah menggunakan layanan kami.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[200249195],\"process\":\"pending\",\"quota\":{\"0882010162305\":{\"details\":\"deduced from total quota\",\"quota\":999,\"remaining\":998,\"used\":1}},\"requestid\":1176433057,\"status\":true,\"target\":[\"6283837517240\"]}', '2026-12-14 14:48:23'),
(37, '083837517240', 'Halo AHMAD NUR ADZAN ADIYAKSA ALI 👋\n\nRegistrasi akun Anda telah berhasil.\n\nEmail:\nadzan2@gmail.com\n\nNomor WhatsApp:\n083837517240\n\nTerima kasih telah melakukan registrasi.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[200249268],\"process\":\"pending\",\"quota\":{\"0882010162305\":{\"details\":\"deduced from total quota\",\"quota\":998,\"remaining\":997,\"used\":1}},\"requestid\":1176433806,\"status\":true,\"target\":[\"6283837517240\"]}', '2026-12-14 14:49:05'),
(38, 'wetr', 'Halo assd 👋\n\nRegistrasi akun Anda telah berhasil.\n\nEmail:\nASFD@QW.cpm\n\nNomor WhatsApp:\nwetr\n\nTerima kasih telah melakukan registrasi.', 'failed', '{\"reason\":\"no target\",\"requestid\":1176435157,\"status\":false}', '2026-12-14 14:50:23'),
(39, '6283837517240', 'Halo AHMAD NUR ADZAN ADIYAKSA ALI 👋\n\nKami mendeteksi aktivitas login pada akun Anda pada 2026-12-14 15:52:33 WIB.\n\nJika ini bukan Anda, segera ubah kata sandi Anda.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[200249660],\"process\":\"pending\",\"quota\":{\"0882010162305\":{\"details\":\"deduced from total quota\",\"quota\":997,\"remaining\":996,\"used\":1}},\"requestid\":1176437716,\"status\":true,\"target\":[\"6283837517240\"]}', '2026-12-14 14:52:34'),
(40, '6281234567890', 'Halo Administrator 👋\n\nKami mendeteksi aktivitas login pada akun Anda pada 2026-12-14 15:56:59 WIB.\n\nJika ini bukan Anda, segera ubah kata sandi Anda.', 'success', '{\"detail\":\"success! message in queue\",\"id\":[200250055],\"process\":\"pending\",\"quota\":{\"0882010162305\":{\"details\":\"deduced from total quota\",\"quota\":996,\"remaining\":995,\"used\":1}},\"requestid\":1176444084,\"status\":true,\"target\":[\"6281234567890\"]}', '2026-12-14 14:57:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `no_hp`, `password`, `role`, `created_at`) VALUES
(5, 'Administrator', 'admin@gmail.com', '081234567890', '$2y$10$H0flKSqm4yDoOpki8UeyzuZurTxHIl0zI/Vgy/HGJzmEN/Gv8hul6', 'admin', '2026-09-10 02:13:59'),
(12, 'TEST_20261214212450', 'test20261214212450@example.local', '0812320261214212450', '$2y$10$UWmHTk.cqW1f.M5e6a8P2u0/YUrw6yKJsmBT97FI5z0Osv/Xam9NS', 'user', '2026-12-14 14:24:50'),
(14, 'eesdffds', 'dsddfsa@gmns.com', '123455432123433', '$2y$10$y5osEbt6ldlBvuSvDKKLjetrByysdkU85BmY2mrRS6z8o9hrkCqhq', 'user', '2026-12-14 14:30:57'),
(16, 'AHMAD NUR ADZAN ADIYAKSA ALI', 'adzan2@gmail.com', '083837517240', '$2y$10$Ln/z3PpH/9IsHc8UG8mxM.hub3Nevwku30tvKb0bmDh/I7I4Y8VkC', 'user', '2026-12-14 14:49:05'),
(17, 'assd', 'ASFD@QW.cpm', 'wetr', '$2y$10$aHuD70uQdapeltEr1vLkPeB.hy/N9QVJBk/0RA4vc76OU7KRdK6Ci', 'user', '2026-12-14 14:50:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `log_whatsapp`
--
ALTER TABLE `log_whatsapp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `no_hp` (`no_hp`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `log_whatsapp`
--
ALTER TABLE `log_whatsapp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
