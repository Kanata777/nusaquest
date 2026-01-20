-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 20, 2026 at 09:22 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `nusaquest`
--

-- --------------------------------------------------------

--
-- Table structure for table `battles`
--

CREATE TABLE `battles` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `hero_id` bigint UNSIGNED NOT NULL,
  `monster_id` bigint UNSIGNED NOT NULL,
  `quiz_id` bigint UNSIGNED NOT NULL,
  `hero_hp` int NOT NULL,
  `monster_hp` int NOT NULL,
  `score` int NOT NULL DEFAULT '0',
  `status` enum('ongoing','win','lose') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ongoing',
  `total_questions` int NOT NULL DEFAULT '0',
  `correct_answers` int NOT NULL DEFAULT '0',
  `wrong_answers` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `battles`
--

INSERT INTO `battles` (`id`, `user_id`, `hero_id`, `monster_id`, `quiz_id`, `hero_hp`, `monster_hp`, `score`, `status`, `total_questions`, `correct_answers`, `wrong_answers`, `created_at`, `updated_at`) VALUES
(1, 2, 2, 2, 1, 100, 100, 0, 'ongoing', 1, 0, 0, '2026-01-18 23:58:22', '2026-01-18 23:58:22'),
(2, 2, 2, 3, 2, 100, 100, 0, 'ongoing', 2, 0, 0, '2026-01-19 00:07:15', '2026-01-19 00:07:15'),
(3, 2, 2, 4, 2, 100, 100, 0, 'ongoing', 2, 0, 0, '2026-01-19 00:07:46', '2026-01-19 00:07:46'),
(4, 2, 1, 2, 2, 100, 100, 0, 'ongoing', 2, 0, 0, '2026-01-19 00:16:22', '2026-01-19 00:16:22'),
(5, 2, 2, 4, 1, 100, 100, 0, 'ongoing', 2, 0, 0, '2026-01-19 00:20:02', '2026-01-19 00:20:02'),
(6, 2, 2, 3, 1, 100, 100, 0, 'ongoing', 2, 0, 0, '2026-01-19 00:23:14', '2026-01-19 00:23:14'),
(7, 2, 1, 4, 2, 100, 100, 0, 'ongoing', 2, 0, 0, '2026-01-19 00:23:52', '2026-01-19 00:23:52'),
(8, 2, 1, 3, 2, 100, 100, 0, 'ongoing', 2, 0, 0, '2026-01-19 00:24:23', '2026-01-19 00:24:23'),
(9, 2, 2, 3, 1, 100, 100, 0, 'ongoing', 2, 0, 0, '2026-01-19 00:31:44', '2026-01-19 00:31:44'),
(10, 2, 1, 4, 1, 100, 100, 0, 'ongoing', 2, 0, 0, '2026-01-19 00:32:59', '2026-01-19 00:32:59'),
(11, 2, 1, 1, 1, 100, 100, 0, 'ongoing', 2, 0, 0, '2026-01-19 00:38:05', '2026-01-19 00:38:05'),
(12, 2, 2, 4, 1, 100, 100, 0, 'ongoing', 2, 0, 0, '2026-01-20 00:14:09', '2026-01-20 00:14:09'),
(13, 2, 1, 3, 1, 100, 100, 0, 'ongoing', 2, 0, 0, '2026-01-20 00:16:03', '2026-01-20 00:16:03'),
(14, 2, 2, 3, 1, 100, 100, 0, 'ongoing', 2, 0, 0, '2026-01-20 00:20:10', '2026-01-20 00:20:10'),
(15, 2, 2, 1, 1, 80, 80, 200, 'ongoing', 2, 2, 2, '2026-01-20 00:38:21', '2026-01-20 00:46:49'),
(16, 2, 2, 4, 1, 80, 80, 200, 'ongoing', 2, 2, 2, '2026-01-20 00:54:52', '2026-01-20 00:55:25'),
(17, 2, 1, 4, 1, 90, 90, 100, 'lose', 2, 1, 1, '2026-01-20 01:14:15', '2026-01-20 01:14:25'),
(18, 2, 1, 1, 1, 100, 80, 200, 'win', 2, 2, 0, '2026-01-20 01:14:42', '2026-01-20 01:14:54'),
(19, 2, 3, 3, 1, 100, 80, 200, 'win', 2, 2, 0, '2026-01-20 01:17:41', '2026-01-20 01:18:00'),
(20, 2, 3, 4, 5, 100, 100, 0, 'ongoing', 0, 0, 0, '2026-01-20 01:30:03', '2026-01-20 01:30:03'),
(21, 2, 3, 4, 1, 100, 80, 200, 'win', 2, 2, 0, '2026-01-20 01:30:12', '2026-01-20 01:30:20'),
(22, 2, 1, 3, 1, 100, 80, 200, 'win', 2, 2, 0, '2026-01-20 01:33:16', '2026-01-20 01:33:22'),
(23, 2, 1, 3, 2, 120, 100, 0, 'ongoing', 0, 0, 0, '2026-01-20 01:58:17', '2026-01-20 01:58:17');

-- --------------------------------------------------------

--
-- Table structure for table `battle_logs`
--

CREATE TABLE `battle_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `battle_id` bigint UNSIGNED NOT NULL,
  `question_id` bigint UNSIGNED DEFAULT NULL,
  `answer_status` enum('correct','wrong','timeout') COLLATE utf8mb4_unicode_ci NOT NULL,
  `damage_dealt` int NOT NULL DEFAULT '0',
  `damage_taken` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `heroes`
--

CREATE TABLE `heroes` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `base_hp` int NOT NULL DEFAULT '100',
  `base_attack` int NOT NULL DEFAULT '10',
  `passive_skill` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `heroes`
--

INSERT INTO `heroes` (`id`, `name`, `base_hp`, `base_attack`, `passive_skill`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Kesatria Bhayangkara', 120, 15, 'Pelindung Rakyat: Heal 15 HP setiap jawaban benar.', 'images/heroes/sprites/bhayangkara_sprite.png', '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(2, 'Empu Cendekia', 90, 25, 'Wawasan Luas: Critical damage (2x lipat) jika menjawab < 5 detik.', 'images/heroes/sprites/empu_sprite.png', '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(3, 'Pendekar Bayangan', 100, 20, 'Serangan Kilat: Damage bertambah +5 setiap streak benar.', 'images/heroes/sprites/pendekar_sprite.png', '2026-01-20 01:57:45', '2026-01-20 01:57:45');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leaderboard_history`
--

CREATE TABLE `leaderboard_history` (
  `id` bigint UNSIGNED NOT NULL,
  `period_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `winners_data` json NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `materials`
--

CREATE TABLE `materials` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `region` enum('jateng','jabar','jatim') COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `benefit_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `xp_reward` int NOT NULL DEFAULT '50',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `materials`
--

INSERT INTO `materials` (`id`, `title`, `category`, `region`, `content`, `image`, `benefit_text`, `xp_reward`, `created_at`, `updated_at`) VALUES
(1, 'Candi Borobudur: Keajaiban Dunia', 'sejarah', 'jateng', 'Candi Borobudur adalah candi Buddha terbesar di dunia yang dibangun pada abad ke-9... \n\n(Isi materi panjang tentang sejarah Syailendra dan arsitektur stupa).', 'https://images.unsplash.com/photo-1596402184320-417e7178b2cd?auto=format&fit=crop&q=80&w=800', 'Meningkatkan Defense Hero sebesar 5% saat melawan monster tipe Sejarah.', 100, '2026-01-20 02:11:44', '2026-01-20 02:11:44'),
(2, 'Keris: Senjata & Filosofi Jawa', 'senjata', 'jateng', 'Keris bukan sekadar senjata, melainkan pusaka yang memiliki makna filosofis mendalam bagi masyarakat Jawa...', 'https://images.unsplash.com/photo-1589829085413-56de8ae18c73?auto=format&fit=crop&q=80&w=800', 'Menambah Attack Power +10 untuk Hero tipe Kesatria.', 75, '2026-01-20 02:11:44', '2026-01-20 02:11:44'),
(3, 'Angklung: Alunan Bambu Sunda', 'adat', 'jabar', 'Angklung adalah alat musik multitonal (bernada ganda) yang secara tradisional berkembang dalam masyarakat Sunda...', 'https://images.unsplash.com/photo-1516483638261-f4dbaf036963?auto=format&fit=crop&q=80&w=800', 'Meningkatkan Agility (Kecepatan Jawab) dalam quiz kategori Seni.', 80, '2026-01-20 02:11:44', '2026-01-20 02:11:44'),
(4, 'Gedung Sate: Ikon Art Deco', 'sejarah', 'jabar', 'Gedung Sate dengan ciri khas ornamen tusuk sate pada menara sentralnya, telah lama menjadi penanda Kota Bandung...', 'https://images.unsplash.com/photo-1572099606223-6e29045d7de3?auto=format&fit=crop&q=80&w=800', 'Membuka hint (petunjuk) gratis 1x per hari.', 90, '2026-01-20 02:11:44', '2026-01-20 02:11:44'),
(5, 'Reog Ponorogo: Tarian Mistis', 'adat', 'jatim', 'Reog adalah salah satu kesenian budaya yang berasal dari Jawa Timur bagian barat laut dan Ponorogo dianggap sebagai kota asal...', 'https://images.unsplash.com/photo-1628068997576-92f76373303f?auto=format&fit=crop&q=80&w=800', 'Efek Intimidasi: Mengurangi HP Monster awal sebesar 5%.', 120, '2026-01-20 02:11:44', '2026-01-20 02:11:44');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_19_034238_create_learn_materials_table', 2),
(5, '2026_01_19_044327_add_xp_columns_to_users_table', 3),
(6, '2026_01_19_045817_add_streak_columns_to_users_table', 4),
(7, '2026_01_19_051018_create_leaderboard_histories_table', 5),
(12, '2026_01_19_063054_create_quiz_structure_tables', 6),
(13, '2026_01_19_063351_create_game_assets_tables', 6),
(14, '2026_01_19_064731_create_battles_tables', 7),
(15, '2026_01_20_091028_create_materials_table', 8);

-- --------------------------------------------------------

--
-- Table structure for table `monsters`
--

CREATE TABLE `monsters` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `base_attack` int NOT NULL DEFAULT '10',
  `special_skill` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `monsters`
--

INSERT INTO `monsters` (`id`, `name`, `base_attack`, `special_skill`, `image`, `category_id`, `created_at`, `updated_at`) VALUES
(1, 'Golem Angka Purba', 15, 'Lemparan Dadu Berduri', 'images/monsters/batu_sprite.png', 1, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(2, 'Profesor Tikus Mutan', 12, 'Cairan Kimia Beracun', 'images/monsters/tikus_sprite.png', 2, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(3, 'Roh Jerami Kutukan', 18, 'Sabit Masa Lalu', 'images/monsters/jerami_sprite.png', 3, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(4, 'Glitch Serpent', 20, 'Semburan Syntax Error', 'images/monsters/air_sprite.png', 4, '2026-01-20 01:57:45', '2026-01-20 01:57:45');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quizzes`
--

CREATE TABLE `quizzes` (
  `id` bigint UNSIGNED NOT NULL,
  `quiz_category_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `xp_reward` int NOT NULL DEFAULT '10',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quizzes`
--

INSERT INTO `quizzes` (`id`, `quiz_category_id`, `title`, `xp_reward`, `created_at`, `updated_at`) VALUES
(1, 1, 'Aritmatika Dasar', 50, NULL, NULL),
(2, 1, 'Geometri Bangun Datar', 75, NULL, NULL),
(3, 2, 'Tata Surya & Satelit', 100, NULL, NULL),
(4, 2, 'Ekosistem & Rantai Makanan', 60, NULL, NULL),
(5, 3, 'Kerajaan Hindu-Budha', 80, NULL, NULL),
(6, 3, 'Perjuangan Kemerdekaan', 90, NULL, NULL),
(7, 4, 'Dasar Pemrograman Web', 120, NULL, NULL),
(8, 4, 'Logika Algoritma', 110, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `quiz_answers`
--

CREATE TABLE `quiz_answers` (
  `id` bigint UNSIGNED NOT NULL,
  `quiz_question_id` bigint UNSIGNED NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quiz_answers`
--

INSERT INTO `quiz_answers` (`id`, `quiz_question_id`, `answer`, `is_correct`, `created_at`, `updated_at`) VALUES
(1, 1, '50', 1, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(2, 1, '26', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(3, 1, '30', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(4, 1, '15', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(5, 2, '12', 1, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(6, 2, '14', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(7, 2, '11', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(8, 2, '16', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(9, 3, '9', 1, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(10, 3, '3', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(11, 3, '7', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(12, 3, '8', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(13, 4, '30', 1, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(14, 4, '20', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(15, 4, '15', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(16, 4, '25', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(17, 5, '2', 1, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(18, 5, '1', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(19, 5, '3', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(20, 5, '0', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(21, 6, 'Jupiter', 1, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(22, 6, 'Saturnus', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(23, 6, 'Bumi', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(24, 6, 'Mars', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(25, 7, 'Bulan', 1, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(26, 7, 'Titan', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(27, 7, 'Europa', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(28, 7, 'Phobos', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(29, 8, '1976', 1, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(30, 8, '1980', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(31, 8, '1990', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(32, 8, '1945', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(33, 9, 'Meteor', 1, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(34, 9, 'Asteroid', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(35, 9, 'Komet', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(36, 9, 'Meteorit', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(37, 10, 'Saturnus', 1, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(38, 10, 'Uranus', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(39, 10, 'Neptunus', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(40, 10, 'Jupiter', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(41, 11, 'Kutai', 1, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(42, 11, 'Majapahit', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(43, 11, 'Singasari', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(44, 11, 'Tarumanegara', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(45, 12, 'Hayam Wuruk', 1, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(46, 12, 'Raden Wijaya', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(47, 12, 'Kertanegara', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(48, 12, 'Mulawarman', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(49, 13, 'Budha', 1, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(50, 13, 'Hindu', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(51, 13, 'Islam', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(52, 13, 'Animisme', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(53, 14, 'Gajah Mada', 1, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(54, 14, 'Ken Arok', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(55, 14, 'Airlangga', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(56, 14, 'Jayabaya', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(57, 15, 'PHP', 1, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(58, 15, 'HTML', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(59, 15, 'CSS', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(60, 15, 'Photoshop', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(61, 16, 'Laravel', 1, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(62, 16, 'Bootstrap', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(63, 16, 'React', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(64, 16, 'Vue', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(65, 17, 'SELECT', 1, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(66, 17, 'INSERT', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(67, 17, 'DELETE', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(68, 17, 'UPDATE', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(69, 18, 'Mengatur tampilan/gaya', 1, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(70, 18, 'Membuat logika', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(71, 18, 'Menyimpan data', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(72, 18, 'Membuat struktur', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(73, 19, 'HyperText Markup Language', 1, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(74, 19, 'HyperTech Made Language', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(75, 19, 'High Text Main Link', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(76, 19, 'Hyper Tool Markup Link', 0, '2026-01-20 01:57:45', '2026-01-20 01:57:45');

-- --------------------------------------------------------

--
-- Table structure for table `quiz_categories`
--

CREATE TABLE `quiz_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quiz_categories`
--

INSERT INTO `quiz_categories` (`id`, `name`, `slug`, `icon`, `created_at`, `updated_at`) VALUES
(1, 'Matematika', 'matematika', '🧮', '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(2, 'Sains & Teknologi', 'sains-tekno', '🚀', '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(3, 'Sejarah Nusantara', 'sejarah', '🏛️', '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(4, 'Logika & Kode', 'logika-kode', '💻', '2026-01-20 01:57:45', '2026-01-20 01:57:45');

-- --------------------------------------------------------

--
-- Table structure for table `quiz_questions`
--

CREATE TABLE `quiz_questions` (
  `id` bigint UNSIGNED NOT NULL,
  `quiz_id` bigint UNSIGNED NOT NULL,
  `question` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quiz_questions`
--

INSERT INTO `quiz_questions` (`id`, `quiz_id`, `question`, `created_at`, `updated_at`) VALUES
(1, 1, '5 x (4 + 6) = ...', '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(2, 1, 'Berapakah akar kuadrat dari 144?', '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(3, 1, 'Jika 3x = 27, berapakah nilai x?', '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(4, 1, 'Hasil dari 15% dari 200 adalah...', '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(5, 1, 'Bilangan prima terkecil adalah...', '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(6, 3, 'Planet terbesar di tata surya kita adalah...', '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(7, 3, 'Satelit alami bumi bernama...', '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(8, 3, 'Satelit Palapa A1 milik Indonesia diluncurkan pada tahun...', '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(9, 3, 'Benda langit yang terbakar saat menembus atmosfer bumi disebut...', '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(10, 3, 'Planet yang memiliki cincin paling terlihat jelas adalah...', '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(11, 5, 'Kerajaan Hindu tertua di Indonesia adalah...', '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(12, 5, 'Raja terkenal dari Kerajaan Majapahit yang didampingi Gajah Mada adalah...', '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(13, 5, 'Candi Borobudur adalah peninggalan kerajaan bercorak...', '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(14, 5, 'Sumpah Palapa diucapkan oleh...', '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(15, 7, 'Bahasa pemrograman yang berjalan di sisi server (Backend) adalah...', '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(16, 7, 'Framework PHP yang populer dan elegan adalah...', '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(17, 7, 'Dalam database, perintah untuk mengambil data adalah...', '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(18, 7, 'CSS digunakan untuk...', '2026-01-20 01:57:45', '2026-01-20 01:57:45'),
(19, 7, 'Singkatan dari HTML adalah...', '2026-01-20 01:57:45', '2026-01-20 01:57:45');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('RWbHUjejwTMUDUWYNUjGAwgYyd7LiM7rP6vMr2sq', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoib1NRYktMWmQ2TjlxSDJ6V1ZWY3BBbU55UU9Vcm9ncHowN2dkN3M5YSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQvZGFzaGJvYXJkL2xlYXJuLzIiO3M6NToicm91dGUiO3M6MTA6ImxlYXJuLnNob3ciO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=', 1768900912);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `xp` int NOT NULL DEFAULT '0',
  `streak` int NOT NULL DEFAULT '0',
  `last_study_date` date DEFAULT NULL,
  `gems` int NOT NULL DEFAULT '0',
  `hearts` int NOT NULL DEFAULT '5',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `xp`, `streak`, `last_study_date`, `gems`, `hearts`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Rusdiana', 'rusdiana@gmail.com', 0, 0, NULL, 0, 5, NULL, '$2y$12$viiI.NMqYwxyhFkdx9YsaOymPtkUsvqmztPgUmiCPVoili1ZccTzC', NULL, '2026-01-14 07:24:27', '2026-01-14 07:24:27'),
(2, 'Luqman Anas Naufal', 'user@gmail.com', 55, 0, NULL, 0, 5, NULL, '$2y$12$eHDRPkYUjjwbZT17VFTMNOFaCrhCFQnIRQfVIJ/UD5ygFiCBk3Pxi', NULL, '2026-01-18 21:07:47', '2026-01-20 01:33:22');

-- --------------------------------------------------------

--
-- Table structure for table `user_read_materials`
--

CREATE TABLE `user_read_materials` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `material_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `battles`
--
ALTER TABLE `battles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `battles_user_id_foreign` (`user_id`),
  ADD KEY `battles_hero_id_foreign` (`hero_id`),
  ADD KEY `battles_monster_id_foreign` (`monster_id`),
  ADD KEY `battles_quiz_id_foreign` (`quiz_id`);

--
-- Indexes for table `battle_logs`
--
ALTER TABLE `battle_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `battle_logs_battle_id_foreign` (`battle_id`),
  ADD KEY `battle_logs_question_id_foreign` (`question_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `heroes`
--
ALTER TABLE `heroes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `leaderboard_history`
--
ALTER TABLE `leaderboard_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `materials`
--
ALTER TABLE `materials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `monsters`
--
ALTER TABLE `monsters`
  ADD PRIMARY KEY (`id`),
  ADD KEY `monsters_category_id_foreign` (`category_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quizzes_quiz_category_id_foreign` (`quiz_category_id`);

--
-- Indexes for table `quiz_answers`
--
ALTER TABLE `quiz_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quiz_answers_quiz_question_id_foreign` (`quiz_question_id`);

--
-- Indexes for table `quiz_categories`
--
ALTER TABLE `quiz_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `quiz_categories_slug_unique` (`slug`);

--
-- Indexes for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quiz_questions_quiz_id_foreign` (`quiz_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_read_materials`
--
ALTER TABLE `user_read_materials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_read_materials_user_id_foreign` (`user_id`),
  ADD KEY `user_read_materials_material_id_foreign` (`material_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `battles`
--
ALTER TABLE `battles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `battle_logs`
--
ALTER TABLE `battle_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `heroes`
--
ALTER TABLE `heroes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leaderboard_history`
--
ALTER TABLE `leaderboard_history`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `materials`
--
ALTER TABLE `materials`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `monsters`
--
ALTER TABLE `monsters`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `quiz_answers`
--
ALTER TABLE `quiz_answers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `quiz_categories`
--
ALTER TABLE `quiz_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_read_materials`
--
ALTER TABLE `user_read_materials`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `battles`
--
ALTER TABLE `battles`
  ADD CONSTRAINT `battles_hero_id_foreign` FOREIGN KEY (`hero_id`) REFERENCES `heroes` (`id`),
  ADD CONSTRAINT `battles_monster_id_foreign` FOREIGN KEY (`monster_id`) REFERENCES `monsters` (`id`),
  ADD CONSTRAINT `battles_quiz_id_foreign` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`),
  ADD CONSTRAINT `battles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `battle_logs`
--
ALTER TABLE `battle_logs`
  ADD CONSTRAINT `battle_logs_battle_id_foreign` FOREIGN KEY (`battle_id`) REFERENCES `battles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `battle_logs_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `quiz_questions` (`id`);

--
-- Constraints for table `monsters`
--
ALTER TABLE `monsters`
  ADD CONSTRAINT `monsters_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `quiz_categories` (`id`);

--
-- Constraints for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD CONSTRAINT `quizzes_quiz_category_id_foreign` FOREIGN KEY (`quiz_category_id`) REFERENCES `quiz_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_answers`
--
ALTER TABLE `quiz_answers`
  ADD CONSTRAINT `quiz_answers_quiz_question_id_foreign` FOREIGN KEY (`quiz_question_id`) REFERENCES `quiz_questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `quiz_questions`
--
ALTER TABLE `quiz_questions`
  ADD CONSTRAINT `quiz_questions_quiz_id_foreign` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_read_materials`
--
ALTER TABLE `user_read_materials`
  ADD CONSTRAINT `user_read_materials_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_read_materials_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
