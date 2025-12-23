-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 24, 2025 at 04:52 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `uniklskill`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_comment_db`
--

CREATE TABLE `activity_comment_db` (
  `comment_id` int(11) NOT NULL,
  `activityid` int(11) NOT NULL,
  `userid` varchar(20) NOT NULL,
  `comment` text NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `comment_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `activity_comment_db`
--

INSERT INTO `activity_comment_db` (`comment_id`, `activityid`, `userid`, `comment`, `image_path`, `created_at`, `comment_date`) VALUES
(1, 4, '123456789', 'See you there!', NULL, '2025-11-24 02:01:40', '2025-11-24 02:01:40'),
(3, 4, '52213223232', 'ok', 'comments/1OONzciBsvDDsskyqXhbaomTXwHHbEDB6ZDknHQs.gif', '2025-11-24 02:16:38', '2025-11-24 02:16:38');

-- --------------------------------------------------------

--
-- Table structure for table `club_activity_db`
--

CREATE TABLE `club_activity_db` (
  `activityid` int(11) NOT NULL,
  `clubid` int(11) NOT NULL,
  `advisor_id` varchar(20) DEFAULT NULL,
  `activity_title` varchar(255) NOT NULL,
  `activity_desc` text NOT NULL,
  `activity_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `image_path` varchar(255) DEFAULT NULL,
  `isannouncement` tinyint(1) DEFAULT 1,
  `status` varchar(20) DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `club_activity_db`
--

INSERT INTO `club_activity_db` (`activityid`, `clubid`, `advisor_id`, `activity_title`, `activity_desc`, `activity_date`, `image_path`, `isannouncement`, `status`, `created_at`, `updated_at`) VALUES
(3, 7, '123456789', 'Join Us', 'Be Part of the GDSC UniKL Core Team 2025–2026!', '2025-11-22 18:12:55', 'activities/xkFQr6Ne3TWFOyXSLrBC7dPvQJpdFClyTnXHeope.png', 1, 'approved', '2025-11-23 02:12:55', '2025-11-23 02:12:55'),
(4, 7, '123456789', 'Dev Fest', 'dev fest', '2025-11-23 17:46:44', 'activities/lEkqeN6XivKijpHaLccxPSgCBEcXxuwwNN0cwSwB.png', 1, 'approved', '2025-11-24 01:46:44', '2025-11-24 01:46:44');

-- --------------------------------------------------------

--
-- Table structure for table `club_activity_proposal_db`
--

CREATE TABLE `club_activity_proposal_db` (
  `proposalid` int(11) NOT NULL,
  `clubid` int(11) NOT NULL,
  `proposal_title` varchar(255) NOT NULL,
  `proposal_desc` text NOT NULL,
  `proposal_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `pdf_path` varchar(255) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `is_comStudent` tinyint(1) DEFAULT 0,
  `student_id` varchar(20) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `mark` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `club_activity_proposal_db`
--

INSERT INTO `club_activity_proposal_db` (`proposalid`, `clubid`, `proposal_title`, `proposal_desc`, `proposal_date`, `pdf_path`, `status`, `is_comStudent`, `student_id`, `image_path`, `mark`, `created_at`, `updated_at`) VALUES
(1, 7, 'Hackthon 2025 Proposal', 'Venue: Innovation Lab, UniKL MIIT Campus, Malaysia\r\nDate: 15th – 16th March 2025', '2025-11-22 16:00:00', 'proposals/pdf/gLfUuIaSjTAIZMEK9bNYqwE737vSjVDy6EKwIfQy.pdf', 'approved', 1, '52213223232', NULL, 5, '2025-11-23 02:38:24', '2025-11-23 02:54:35'),
(2, 8, 'Ganbatte Logo Competition', 'The Ganbatte Logo Competition aims to engage students and the creative community in designing a unique and memorable logo.', '2025-11-22 16:00:00', 'proposals/pdf/EIXTIxPbQJaJ9goehxAUUyIKZ1jHm6ZF3EOFwaMr.pdf', 'approved', 1, '52213223232', NULL, 0, '2025-11-23 04:49:48', '2025-11-23 04:50:21'),
(3, 8, 'Japanese Language Class', 'Learn Japanese with Aina Sensei!', '2025-11-22 16:00:00', 'proposals/pdf/imfFnFTKvgGE7LApvqQ0R0s2f8vloYbXTO5146z8.pdf', 'approved', 1, '52213223232', NULL, 0, '2025-11-23 05:04:22', '2025-11-23 05:04:59');

-- --------------------------------------------------------

--
-- Table structure for table `club_db`
--

CREATE TABLE `club_db` (
  `clubid` int(11) NOT NULL,
  `clubname` varchar(255) NOT NULL,
  `clubdesc` text NOT NULL,
  `club_banner` varchar(255) DEFAULT NULL,
  `club_image` varchar(255) DEFAULT NULL,
  `advisor_id` varchar(20) DEFAULT NULL,
  `proposer_id` varchar(20) DEFAULT NULL,
  `clubdate` date DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `pdf_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `club_db`
--

INSERT INTO `club_db` (`clubid`, `clubname`, `clubdesc`, `club_banner`, `club_image`, `advisor_id`, `proposer_id`, `clubdate`, `status`, `pdf_path`, `created_at`, `updated_at`) VALUES
(7, 'Google Development Student Club', 'GDSC UNIKL is part of GDSC communities worldwide, part of Google Developers\' ecosystem.', 'clubs/banners/hcMJOH31CTWmjzPUeX7eIe4uRGOXedLrMOdLhvni.png', 'clubs/images/cpdHKuOijbI5OoOoZckqU6AGMmZSXYrsmTBKXow1.png', '123456789', '52213223232', '2025-11-23', 'approved', 'proposals/Uq2RMs1LlkHcJqgiQJLhrXeQFrM5imaFaFHN7tws.pdf', '2025-11-22 16:21:17', '2025-11-22 20:20:50'),
(8, 'Ganbatte Club', 'Discover Japanese Culture with us!', 'clubs/banners/5FvCCbi6UtELHtnm5KERIFhWNjgk0EzAcGy7lb0f.png', 'clubs/images/C5CN4NUElymNDSY2WGROvVqzclfxpgLTfzX9R5MP.png', '56675625200', '52213223232', '2025-11-23', 'approved', 'proposals/tFhPeggnS5Vq3foYltntZoqCkVlxgJlGdjR7FxFZ.pdf', '2025-11-22 19:47:54', '2025-11-22 20:22:09'),
(9, 'UESC E-SPORT CLUB', 'A fun, inclusive community for students to explore gaming, improve skills, and connect through various e-sport events and activities.', 'clubs/banners/LfnuAGXhl8Ry4aMW1TZEBLqsdPbebmAHbOqFBbZi.png', 'clubs/images/B2w5WakpIMjrXPagKH6r9yahMUiVnJ02JJCSnQDY.png', NULL, '52213223232', '2025-11-23', 'approved', 'proposals/1vV2F2EcvKfHOzUC3phNAEWahFs2EbbwlTqV8MEu.pdf', '2025-11-23 14:28:23', '2025-11-23 14:58:27'),
(10, 'The Film Society', 'The Film Society is a film-making club that aims to provide students at UniKL MIIT with hands-on learning opportunities in film-making production.', 'clubs/banners/HxheYzizXJeLnl9YcGOVmcLgfQntChoPDQF1e0Of.png', 'clubs/images/Ba09p4iYbvjMu12KAoBkIexGG36wgY2LowsNVptV.jpg', NULL, '52213223232', '2025-11-23', 'approved', 'proposals/kEdlvPsIiALY5Hx3SatkCSzMA6KeXdGBEgyVX6Qc.pdf', '2025-11-23 15:02:04', '2025-11-23 15:10:46'),
(11, 'MIIT SILAT SENI GAYONG', 'A club for silat seni gayong related activities', 'clubs/banners/OL2mRcPn1x8F3Ndf6hO4eRm3qUhtuoNAGR1EQ0ZG.png', 'clubs/images/aubzPeHVkJO6x4maLGiJ8V4WwgiuawfrOQr1EMuV.png', NULL, '52213223232', '2025-11-23', 'approved', 'proposals/UZxkKHnoGcB4cBvYYc0nl4X4IcH0tLuKY19Sm6k1.pdf', '2025-11-23 15:13:20', '2025-11-23 15:19:58'),
(12, 'MIIT TAEKWONDO CLUB', 'An original martial arts from korea that provide students for self defense.', 'club_banners/placeholder.png', 'club_images/placeholder.jpg', NULL, '52213223232', '2025-11-23', 'approved', 'proposals/tRXs00GEIXxy6ppWi9RLSn3VKqhszq6OXwIFenUO.pdf', '2025-11-23 15:25:34', '2025-11-23 15:25:39');

-- --------------------------------------------------------

--
-- Table structure for table `club_membership_db`
--

CREATE TABLE `club_membership_db` (
  `membership_id` int(11) NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `clubid` int(11) NOT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `approved_by` varchar(20) DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `is_comStudent` tinyint(1) DEFAULT 0,
  `mark` int(11) DEFAULT 0,
  `request_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `club_membership_db`
--

INSERT INTO `club_membership_db` (`membership_id`, `student_id`, `clubid`, `status`, `approved_by`, `approved_at`, `is_comStudent`, `mark`, `request_date`) VALUES
(2, '52213223232', 8, 'approved', '56675625200', '2025-11-23 04:39:59', 0, 0, '2025-11-23 12:31:15'),
(3, '52213223232', 9, 'pending', NULL, NULL, 0, 0, '2025-11-24 08:28:46'),
(4, '52213223232', 7, 'approved', '123456789', '2025-11-24 00:35:20', 1, 0, '2025-11-24 08:34:34'),
(5, 'A12445879', 11, 'pending', NULL, NULL, 0, 0, '2025-11-24 08:52:04');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
(1, 'default', '{\"uuid\":\"12f4cde5-178b-40a6-a6df-30bcc7608e2b\",\"displayName\":\"App\\\\Notifications\\\\AdvisorAssignedNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:311;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:45:\\\"App\\\\Notifications\\\\AdvisorAssignedNotification\\\":2:{s:7:\\\"\\u0000*\\u0000club\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\Club\\\";s:2:\\\"id\\\";i:37;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"5dba7680-e7ef-420d-9c80-1b2d9b751412\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1763802703,\"delay\":null}', 0, NULL, 1763802703, 1763802703),
(2, 'default', '{\"uuid\":\"73ce1b42-9fd6-4bdf-8636-692ca72e508b\",\"displayName\":\"App\\\\Notifications\\\\AdvisorAssignedNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:311;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:45:\\\"App\\\\Notifications\\\\AdvisorAssignedNotification\\\":2:{s:7:\\\"\\u0000*\\u0000club\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\Club\\\";s:2:\\\"id\\\";i:37;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"5dba7680-e7ef-420d-9c80-1b2d9b751412\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:8:\\\"database\\\";}}\"},\"createdAt\":1763802703,\"delay\":null}', 0, NULL, 1763802703, 1763802703),
(3, 'default', '{\"uuid\":\"23a1fa1d-e189-4718-bc92-183b4be43f22\",\"displayName\":\"App\\\\Notifications\\\\AdvisorRemovedNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:311;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:44:\\\"App\\\\Notifications\\\\AdvisorRemovedNotification\\\":2:{s:7:\\\"\\u0000*\\u0000club\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\Club\\\";s:2:\\\"id\\\";i:37;s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"advisor\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"0a9a31c1-29aa-44ee-b3f0-cd0889deaa66\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1763802707,\"delay\":null}', 0, NULL, 1763802707, 1763802707),
(4, 'default', '{\"uuid\":\"4ce54f6b-540f-43e6-8042-d5fa54d0fa4a\",\"displayName\":\"App\\\\Notifications\\\\AdvisorRemovedNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:311;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:44:\\\"App\\\\Notifications\\\\AdvisorRemovedNotification\\\":2:{s:7:\\\"\\u0000*\\u0000club\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\Club\\\";s:2:\\\"id\\\";i:37;s:9:\\\"relations\\\";a:1:{i:0;s:7:\\\"advisor\\\";}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"0a9a31c1-29aa-44ee-b3f0-cd0889deaa66\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:8:\\\"database\\\";}}\"},\"createdAt\":1763802707,\"delay\":null}', 0, NULL, 1763802707, 1763802707),
(5, 'default', '{\"uuid\":\"a31289bd-e5b9-4008-9a52-7420a00b3b68\",\"displayName\":\"App\\\\Notifications\\\\AdvisorAssignedNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:311;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:45:\\\"App\\\\Notifications\\\\AdvisorAssignedNotification\\\":2:{s:7:\\\"\\u0000*\\u0000club\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\Club\\\";s:2:\\\"id\\\";i:37;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"86e16c6b-6bea-413d-b138-c942be53561d\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1763802712,\"delay\":null}', 0, NULL, 1763802712, 1763802712),
(6, 'default', '{\"uuid\":\"418bb5dc-b670-430e-a737-4ddfc574232f\",\"displayName\":\"App\\\\Notifications\\\\AdvisorAssignedNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:311;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:45:\\\"App\\\\Notifications\\\\AdvisorAssignedNotification\\\":2:{s:7:\\\"\\u0000*\\u0000club\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\Club\\\";s:2:\\\"id\\\";i:37;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"86e16c6b-6bea-413d-b138-c942be53561d\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:8:\\\"database\\\";}}\"},\"createdAt\":1763802713,\"delay\":null}', 0, NULL, 1763802713, 1763802713),
(7, 'default', '{\"uuid\":\"0894c7b4-b1fa-4caf-a0f7-9951bc8a8b0a\",\"displayName\":\"App\\\\Notifications\\\\AdvisorAssignedNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:123456789;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:45:\\\"App\\\\Notifications\\\\AdvisorAssignedNotification\\\":2:{s:7:\\\"\\u0000*\\u0000club\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\Club\\\";s:2:\\\"id\\\";i:7;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"a65d6772-c5eb-45e5-aa4e-d6220b34590d\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:4:\\\"mail\\\";}}\"},\"createdAt\":1763857843,\"delay\":null}', 0, NULL, 1763857843, 1763857843),
(8, 'default', '{\"uuid\":\"73ce3053-b843-4912-b8fe-a315b37eed93\",\"displayName\":\"App\\\\Notifications\\\\AdvisorAssignedNotification\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\",\"command\":\"O:48:\\\"Illuminate\\\\Notifications\\\\SendQueuedNotifications\\\":3:{s:11:\\\"notifiables\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\User\\\";s:2:\\\"id\\\";a:1:{i:0;i:123456789;}s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:12:\\\"notification\\\";O:45:\\\"App\\\\Notifications\\\\AdvisorAssignedNotification\\\":2:{s:7:\\\"\\u0000*\\u0000club\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:15:\\\"App\\\\Models\\\\Club\\\";s:2:\\\"id\\\";i:7;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}s:2:\\\"id\\\";s:36:\\\"a65d6772-c5eb-45e5-aa4e-d6220b34590d\\\";}s:8:\\\"channels\\\";a:1:{i:0;s:8:\\\"database\\\";}}\"},\"createdAt\":1763857843,\"delay\":null}', 0, NULL, 1763857843, 1763857843);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `news_db`
--

CREATE TABLE `news_db` (
  `news_id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `posted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `news_db`
--

INSERT INTO `news_db` (`news_id`, `title`, `description`, `image_path`, `posted_at`, `created_at`, `updated_at`) VALUES
(1, 'Discover the New UniKL Digital Experience!', 'Dear all, We are excited to introduce the new UniKL official website – designed with a fresher look, smoother navigation, and a more engaging digital experience for our community.', 'news/FClVXO8yNTiPgkWQGaBtK14HwqKVvwdKCSthyWyD.png', '2025-11-22 19:07:45', '2025-11-22 19:07:45', '2025-11-23 03:07:45'),
(3, 'REMINDER : STUDENT REPRESENTATIVE COMMITTEE (SRC) & INTERNATIONAL STUDENT EXCO 2026 ELECTION NOMINATION PERIOD', 'Assalamu’alaikum & Greetings,\r\n\r\n \r\n\r\nDear All UniKL MIIT students,\r\n\r\n \r\n\r\nREMINDER FOR STUDENT REPRESENTATIVE COMMITTEE (SRC) & INTERNATIONAL STUDENT EXCO 2026 ELECTION NOMINATION PERIOD\r\n\r\n \r\n\r\nOnly 4 days left until Submission Deadline! \r\n\r\n \r\n\r\nHow to Participate?\r\n\r\nKindly complete the nomination form (refer attachment) according to your respective category (SRC & International Exco).\r\nSubmit your nomination form & campaign video during the submission period: 12 - 25 November 2025\r\n \r\n\r\nPlease ensure that your campaign video and activities comply with the guidelines provided to avoid disqualification.\r\n\r\n \r\n\r\nThis is your opportunity to lead and represent your peers . Step up, bring your ideas, and make a difference!\r\n\r\n \r\n\r\nFeel free to contact the Campus Election Committee at 03 - 2175 4000 for any enquiries:\r\n\r\nMr. Muhammad Matin Aziz (ext 4127 / matin@unikl.edu.my)\r\nMdm. Zuraini Ajamain (ext 4149 / zurainia@unikl.edu.my)\r\nMr. Mohd Adzrin (ext 4418 / madzrin@unikl.edu.my))\r\n \r\n\r\nThank you.', NULL, '2025-11-23 18:45:05', '2025-11-23 18:45:05', '2025-11-24 02:45:05'),
(6, 'RemoteXs Service Restoration Update', 'Dear valuable patrons,\r\n\r\nKindly be informed that RemoteXs service has been restored. You should be able to access the portal now.\r\n\r\nWe sincerely appreciate your patience and understanding during recent service disruption.', NULL, '2025-11-23 18:49:09', '2025-11-23 18:49:09', '2025-11-24 02:49:09'),
(7, 'Emerald Online Quiz 2025', 'Salam and Good day,\r\n\r\n \r\n\r\nValuable patrons,\r\n\r\n \r\n\r\nEmerald Publishing Malaysia is organizing an online quiz open to all Universiti Kuala Lumpur communities.\r\n\r\n \r\n\r\nEmerald National Online Quiz 2025 will start from 16 November 2025 to 15 January 2026.\r\n\r\n \r\n\r\nURL Link: https://bit.ly/UniKLquizEmerald2025\r\n\r\n \r\n\r\nParticipate today and you stand a chance to win interesting prizes. \r\n\r\nFor more details, refer below poster.', NULL, '2025-11-23 18:49:43', '2025-11-23 18:49:43', '2025-11-24 02:49:43');

-- --------------------------------------------------------

--
-- Table structure for table `notifications_db`
--

CREATE TABLE `notifications_db` (
  `id` int(11) NOT NULL,
  `receiver_id` varchar(20) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `notifications_db`
--

INSERT INTO `notifications_db` (`id`, `receiver_id`, `title`, `message`, `link`, `is_read`, `created_at`, `updated_at`) VALUES
(6, '52213223232', 'Club Proposal Approved', 'Your club proposal \'Google Development Student Club\' has been approved by admin.', 'http://127.0.0.1:8000/clubs/proposals', 1, '2025-11-22 16:25:53', '2025-11-22 21:05:35'),
(8, '52213223232', 'Membership Approved', 'Your membership in \'Google Development Student Club\' has been approved by NURDATILLAH BINTI HASIM.', NULL, 0, '2025-11-22 18:20:47', '2025-11-22 18:20:47'),
(9, '52213223232', 'Promoted to Committee', 'You have been promoted to committee member in \'Google Development Student Club\' by NURDATILLAH BINTI HASIM.', NULL, 0, '2025-11-22 18:20:52', '2025-11-22 18:20:52'),
(10, '52213223232', 'Proposal Mark Updated', 'Your mark for proposal \'Hackthon 2025 Proposal\' in \'Google Development Student Club\' has been updated to 5 by SDCL.', 'http://127.0.0.1:8000/merits', 0, '2025-11-22 18:54:35', '2025-11-22 18:54:35'),
(11, '52213223232', 'Membership Mark Updated', 'Your mark for \'Google Development Student Club\' membership has been updated to 5 by SDCL.', 'http://127.0.0.1:8000/merits', 0, '2025-11-22 18:55:38', '2025-11-22 18:55:38'),
(14, '52213223232', NULL, NULL, NULL, 0, '2025-11-22 19:09:08', '2025-11-22 19:09:08'),
(16, 'SDCL001', 'New Club Proposal Submitted', 'Nasis Faeizi Najmi Bin Nablan has proposed a new club: \'Ganbatte Club\'.', 'http://127.0.0.1:8000/clubs/proposals/manage', 0, '2025-11-22 19:47:54', '2025-11-22 19:47:54'),
(17, 'S1234567', 'New Club Proposal Submitted', 'Nasis Faeizi Najmi Bin Nablan has proposed a new club: \'Ganbatte Club\'.', 'http://127.0.0.1:8000/clubs/proposals/manage', 0, '2025-11-22 19:47:54', '2025-11-22 19:47:54'),
(18, '52213223232', 'Club Proposal Approved', 'Your club proposal \'Ganbatte Club\' has been approved by admin.', 'http://127.0.0.1:8000/clubs/proposals', 0, '2025-11-22 19:48:21', '2025-11-22 19:48:21'),
(19, '56675625200', 'New Club Join Request', 'Nasis Faeizi Najmi Bin Nablan has requested to join your club \'Ganbatte Club\'.', 'http://127.0.0.1:8000/membership/manage/8', 0, '2025-11-22 20:31:15', '2025-11-22 20:31:15'),
(20, '52213223232', 'Membership Rejected', 'Your membership in \'Ganbatte Club\' has been rejected by SHAFIZA BINTI MOHD SHARIFF.', NULL, 0, '2025-11-22 20:31:58', '2025-11-22 20:31:58'),
(21, '52213223232', 'Membership Rejected', 'Your membership in \'Ganbatte Club\' has been rejected by SHAFIZA BINTI MOHD SHARIFF.', NULL, 0, '2025-11-22 20:36:59', '2025-11-22 20:36:59'),
(22, '56675625200', 'Resubmitted Club Join Request', 'Nasis Faeizi Najmi Bin Nablan has resubmitted a join request for your club \'Ganbatte Club\'.', 'http://127.0.0.1:8000/membership/manage/8', 0, '2025-11-22 20:37:25', '2025-11-22 20:37:25'),
(23, '52213223232', 'Membership Approved', 'Your membership in \'Ganbatte Club\' has been approved by SHAFIZA BINTI MOHD SHARIFF.', NULL, 0, '2025-11-22 20:39:59', '2025-11-22 20:39:59'),
(24, '52213223232', 'Demoted from Committee', 'You have been demoted from committee member in \'Google Development Student Club\' by NURDATILLAH BINTI HASIM.', NULL, 0, '2025-11-22 22:32:52', '2025-11-22 22:32:52'),
(25, '52213223232', 'Membership Removed', 'Your membership in \'Google Development Student Club\' has been removed by NURDATILLAH BINTI HASIM.', NULL, 0, '2025-11-22 22:32:54', '2025-11-22 22:32:54'),
(26, 'SDCL001', 'New Club Proposal Submitted', 'Nasis Faeizi Najmi Bin Nablan has proposed a new club: \'UNIKL MIIT E-SPORT CLUB\'.', 'http://127.0.0.1:8000/clubs/proposals/manage', 0, '2025-11-23 14:28:24', '2025-11-23 14:28:24'),
(27, 'S1234567', 'New Club Proposal Submitted', 'Nasis Faeizi Najmi Bin Nablan has proposed a new club: \'UNIKL MIIT E-SPORT CLUB\'.', 'http://127.0.0.1:8000/clubs/proposals/manage', 0, '2025-11-23 14:28:24', '2025-11-23 14:28:24'),
(28, '52213223232', 'Club Proposal Approved', 'Your club proposal \'UNIKL MIIT E-SPORT CLUB\' has been approved by admin.', 'http://127.0.0.1:8000/clubs/proposals', 0, '2025-11-23 14:29:29', '2025-11-23 14:29:29'),
(29, 'SDCL001', 'New Club Proposal Submitted', 'Nasis Faeizi Najmi Bin Nablan has proposed a new club: \'The Film Society\'.', 'http://127.0.0.1:8000/clubs/proposals/manage', 0, '2025-11-23 15:02:04', '2025-11-23 15:02:04'),
(30, 'S1234567', 'New Club Proposal Submitted', 'Nasis Faeizi Najmi Bin Nablan has proposed a new club: \'The Film Society\'.', 'http://127.0.0.1:8000/clubs/proposals/manage', 0, '2025-11-23 15:02:04', '2025-11-23 15:02:04'),
(31, '52213223232', 'Club Proposal Approved', 'Your club proposal \'The Film Society\' has been approved by admin.', 'http://127.0.0.1:8000/clubs/proposals', 0, '2025-11-23 15:08:28', '2025-11-23 15:08:28'),
(32, 'SDCL001', 'New Club Proposal Submitted', 'Nasis Faeizi Najmi Bin Nablan has proposed a new club: \'MIIT SILAT SENI GAYONG\'.', 'http://127.0.0.1:8000/clubs/proposals/manage', 0, '2025-11-23 15:13:20', '2025-11-23 15:13:20'),
(33, 'S1234567', 'New Club Proposal Submitted', 'Nasis Faeizi Najmi Bin Nablan has proposed a new club: \'MIIT SILAT SENI GAYONG\'.', 'http://127.0.0.1:8000/clubs/proposals/manage', 0, '2025-11-23 15:13:20', '2025-11-23 15:13:20'),
(34, '52213223232', 'Club Proposal Approved', 'Your club proposal \'MIIT SILAT SENI GAYONG\' has been approved by admin.', 'http://127.0.0.1:8000/clubs/proposals', 0, '2025-11-23 15:13:38', '2025-11-23 15:13:38'),
(35, 'SDCL001', 'New Club Proposal Submitted', 'Nasis Faeizi Najmi Bin Nablan has proposed a new club: \'MIIT TAEKWONDO CLUB\'.', 'http://127.0.0.1:8000/clubs/proposals/manage', 0, '2025-11-23 15:25:34', '2025-11-23 15:25:34'),
(36, 'S1234567', 'New Club Proposal Submitted', 'Nasis Faeizi Najmi Bin Nablan has proposed a new club: \'MIIT TAEKWONDO CLUB\'.', 'http://127.0.0.1:8000/clubs/proposals/manage', 0, '2025-11-23 15:25:34', '2025-11-23 15:25:34'),
(37, '52213223232', 'Club Proposal Approved', 'Your club proposal \'MIIT TAEKWONDO CLUB\' has been approved by admin.', 'http://127.0.0.1:8000/clubs/proposals', 0, '2025-11-23 15:25:39', '2025-11-23 15:25:39'),
(38, '123456789', 'New Club Join Request', 'Nasis Faeizi Najmi Bin Nablan has requested to join your club \'Google Development Student Club\'.', 'http://127.0.0.1:8000/membership/manage/7', 0, '2025-11-23 16:34:34', '2025-11-23 16:34:34'),
(39, '52213223232', 'Membership Approved', 'Your membership in \'Google Development Student Club\' has been approved by NURDATILLAH BINTI HASIM.', NULL, 0, '2025-11-23 16:35:20', '2025-11-23 16:35:20'),
(40, '52213223232', 'Promoted to Committee', 'You have been promoted to committee member in \'Google Development Student Club\' by NURDATILLAH BINTI HASIM.', NULL, 0, '2025-11-23 16:35:26', '2025-11-23 16:35:26'),
(41, '52213223232', 'Demoted from Committee', 'You have been demoted from committee member in \'Google Development Student Club\' by NURDATILLAH BINTI HASIM.', NULL, 0, '2025-11-23 16:47:41', '2025-11-23 16:47:41'),
(42, '52213223232', 'Promoted to Committee', 'You have been promoted to committee member in \'Google Development Student Club\' by NURDATILLAH BINTI HASIM.', NULL, 0, '2025-11-23 16:47:44', '2025-11-23 16:47:44'),
(43, '52213223232', 'Demoted from Committee', 'You have been demoted from committee member in \'Google Development Student Club\' by NURDATILLAH BINTI HASIM.', NULL, 0, '2025-11-23 16:50:28', '2025-11-23 16:50:28'),
(44, '52213223232', 'Promoted to Committee', 'You have been promoted to committee member in \'Google Development Student Club\' by NURDATILLAH BINTI HASIM.', NULL, 0, '2025-11-23 16:50:32', '2025-11-23 16:50:32'),
(45, 'SDCL001', NULL, NULL, NULL, 0, '2025-11-23 18:45:05', '2025-11-23 18:45:05'),
(46, '123456789', NULL, NULL, NULL, 0, '2025-11-23 18:45:05', '2025-11-23 18:45:05'),
(47, '52213223232', NULL, NULL, NULL, 0, '2025-11-23 18:45:05', '2025-11-23 18:45:05'),
(48, '56675625200', NULL, NULL, NULL, 0, '2025-11-23 18:45:05', '2025-11-23 18:45:05'),
(49, 'S1234567', NULL, NULL, NULL, 0, '2025-11-23 18:45:05', '2025-11-23 18:45:05'),
(50, 'A12445879', NULL, NULL, NULL, 0, '2025-11-23 18:45:05', '2025-11-23 18:45:05'),
(51, 'SDCL001', NULL, NULL, NULL, 0, '2025-11-23 18:46:49', '2025-11-23 18:46:49'),
(52, '123456789', NULL, NULL, NULL, 0, '2025-11-23 18:46:49', '2025-11-23 18:46:49'),
(53, '52213223232', NULL, NULL, NULL, 0, '2025-11-23 18:46:49', '2025-11-23 18:46:49'),
(54, '56675625200', NULL, NULL, NULL, 0, '2025-11-23 18:46:49', '2025-11-23 18:46:49'),
(55, 'S1234567', NULL, NULL, NULL, 0, '2025-11-23 18:46:49', '2025-11-23 18:46:49'),
(56, 'A12445879', NULL, NULL, NULL, 0, '2025-11-23 18:46:49', '2025-11-23 18:46:49'),
(57, 'SDCL001', NULL, NULL, NULL, 0, '2025-11-23 18:47:41', '2025-11-23 18:47:41'),
(58, '123456789', NULL, NULL, NULL, 0, '2025-11-23 18:47:41', '2025-11-23 18:47:41'),
(59, '52213223232', NULL, NULL, NULL, 0, '2025-11-23 18:47:41', '2025-11-23 18:47:41'),
(60, '56675625200', NULL, NULL, NULL, 0, '2025-11-23 18:47:41', '2025-11-23 18:47:41'),
(61, 'S1234567', NULL, NULL, NULL, 0, '2025-11-23 18:47:41', '2025-11-23 18:47:41'),
(62, 'A12445879', NULL, NULL, NULL, 0, '2025-11-23 18:47:41', '2025-11-23 18:47:41'),
(63, 'SDCL001', NULL, NULL, NULL, 0, '2025-11-23 18:49:09', '2025-11-23 18:49:09'),
(64, '123456789', NULL, NULL, NULL, 0, '2025-11-23 18:49:09', '2025-11-23 18:49:09'),
(65, '52213223232', NULL, NULL, NULL, 0, '2025-11-23 18:49:09', '2025-11-23 18:49:09'),
(66, '56675625200', NULL, NULL, NULL, 0, '2025-11-23 18:49:09', '2025-11-23 18:49:09'),
(67, 'S1234567', NULL, NULL, NULL, 0, '2025-11-23 18:49:09', '2025-11-23 18:49:09'),
(68, 'A12445879', NULL, NULL, NULL, 0, '2025-11-23 18:49:09', '2025-11-23 18:49:09'),
(69, 'SDCL001', NULL, NULL, NULL, 0, '2025-11-23 18:49:43', '2025-11-23 18:49:43'),
(70, '123456789', NULL, NULL, NULL, 0, '2025-11-23 18:49:43', '2025-11-23 18:49:43'),
(71, '52213223232', NULL, NULL, NULL, 0, '2025-11-23 18:49:43', '2025-11-23 18:49:43'),
(72, '56675625200', NULL, NULL, NULL, 0, '2025-11-23 18:49:43', '2025-11-23 18:49:43'),
(73, 'S1234567', NULL, NULL, NULL, 0, '2025-11-23 18:49:43', '2025-11-23 18:49:43'),
(74, 'A12445879', NULL, NULL, NULL, 0, '2025-11-23 18:49:43', '2025-11-23 18:49:43');

-- --------------------------------------------------------

--
-- Table structure for table `users_db`
--

CREATE TABLE `users_db` (
  `id` int(11) NOT NULL,
  `userid` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users_db`
--

INSERT INTO `users_db` (`id`, `userid`, `name`, `email`, `phone`, `password`, `role`, `created_at`, `updated_at`) VALUES
(6, 'SDCL001', 'SDCL', 'admin@unikl.com', '-', '$2y$12$hCIbo6O5ifLtwO8I.gK.v.mlOE09Lmv5eMPs4oS5q6l6MdVYpN/S2', 'admin', '2025-11-22 15:43:26', '2025-11-22 15:44:02'),
(7, '123456789', 'NURDATILLAH BINTI HASIM', 'nurdatillah@unikl.edu.my', '-', '$2y$12$1EkLirPSTjlicsP/dnYBxeMabTI96RVqWwgRqiiLznuBfwV0bzMaa', 'clubAdvisor', '2025-11-22 15:49:59', '2025-11-22 22:37:27'),
(8, '52213223232', 'Nasis Faeizi Najmi Bin Nablan', 'nasis.nablan@s.unikl.edu.my', '60196880951', '$2y$12$ZBFxF6z9UjB4Jzin/HFjJuDdK1pPe4QeYSSx2cbx1QwaVaKGzGdfm', 'student', '2025-11-22 15:53:51', '2025-11-22 15:53:51'),
(9, '56675625200', 'SHAFIZA BINTI MOHD SHARIFF', 'shafiza@unikl.edu.my', '012345678', '$2y$12$kDBxumZwxbmSo2jRoGtswOIIwKJrN0/qRK/Lnf52cemzRDzsPvqrC', 'clubAdvisor', '2025-11-22 16:33:49', '2025-11-22 16:33:49'),
(10, 'S1234567', 'Secretary', 'secretary@s.unikl.edu.my', '0112356478', '$2y$12$bOCW90zmH.mIrhfXZG5ET.s0NOCDSvsBAglG/YkCTcK2XG5AOWIJe', 'secretary', '2025-11-22 19:05:58', '2025-11-22 19:24:08'),
(11, 'A12445879', 'Ali Bin Ahmad', 'ali.a@s.unikl.edu.my', '0112356478', '$2y$12$awKUXzXcTMF2PZhKrqgv8uHc57IiPdh.o2KovG/UT8gxMq3pvKjce', 'student', '2025-11-23 16:51:48', '2025-11-23 16:51:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_comment_db`
--
ALTER TABLE `activity_comment_db`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `fk_comment_activity` (`activityid`),
  ADD KEY `fk_comment_user` (`userid`);

--
-- Indexes for table `club_activity_db`
--
ALTER TABLE `club_activity_db`
  ADD PRIMARY KEY (`activityid`),
  ADD KEY `fk_activity_club` (`clubid`),
  ADD KEY `fk_activity_advisor` (`advisor_id`);

--
-- Indexes for table `club_activity_proposal_db`
--
ALTER TABLE `club_activity_proposal_db`
  ADD PRIMARY KEY (`proposalid`),
  ADD KEY `fk_proposal_club` (`clubid`),
  ADD KEY `fk_proposal_student` (`student_id`);

--
-- Indexes for table `club_db`
--
ALTER TABLE `club_db`
  ADD PRIMARY KEY (`clubid`),
  ADD KEY `fk_club_advisor` (`advisor_id`),
  ADD KEY `fk_club_proposer` (`proposer_id`);

--
-- Indexes for table `club_membership_db`
--
ALTER TABLE `club_membership_db`
  ADD PRIMARY KEY (`membership_id`),
  ADD KEY `fk_membership_student` (`student_id`),
  ADD KEY `fk_membership_club` (`clubid`),
  ADD KEY `fk_membership_approver` (`approved_by`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news_db`
--
ALTER TABLE `news_db`
  ADD PRIMARY KEY (`news_id`);

--
-- Indexes for table `notifications_db`
--
ALTER TABLE `notifications_db`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_notification_receiver` (`receiver_id`);

--
-- Indexes for table `users_db`
--
ALTER TABLE `users_db`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `userid` (`userid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_comment_db`
--
ALTER TABLE `activity_comment_db`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `club_activity_db`
--
ALTER TABLE `club_activity_db`
  MODIFY `activityid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `club_activity_proposal_db`
--
ALTER TABLE `club_activity_proposal_db`
  MODIFY `proposalid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `club_db`
--
ALTER TABLE `club_db`
  MODIFY `clubid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `club_membership_db`
--
ALTER TABLE `club_membership_db`
  MODIFY `membership_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `news_db`
--
ALTER TABLE `news_db`
  MODIFY `news_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `notifications_db`
--
ALTER TABLE `notifications_db`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `users_db`
--
ALTER TABLE `users_db`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_comment_db`
--
ALTER TABLE `activity_comment_db`
  ADD CONSTRAINT `fk_comment_activity` FOREIGN KEY (`activityid`) REFERENCES `club_activity_db` (`activityid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_comment_user` FOREIGN KEY (`userid`) REFERENCES `users_db` (`userid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `club_activity_db`
--
ALTER TABLE `club_activity_db`
  ADD CONSTRAINT `fk_activity_advisor` FOREIGN KEY (`advisor_id`) REFERENCES `users_db` (`userid`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_activity_club` FOREIGN KEY (`clubid`) REFERENCES `club_db` (`clubid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `club_activity_proposal_db`
--
ALTER TABLE `club_activity_proposal_db`
  ADD CONSTRAINT `fk_proposal_club` FOREIGN KEY (`clubid`) REFERENCES `club_db` (`clubid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_proposal_student` FOREIGN KEY (`student_id`) REFERENCES `users_db` (`userid`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `club_db`
--
ALTER TABLE `club_db`
  ADD CONSTRAINT `fk_club_advisor` FOREIGN KEY (`advisor_id`) REFERENCES `users_db` (`userid`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_club_proposer` FOREIGN KEY (`proposer_id`) REFERENCES `users_db` (`userid`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `club_membership_db`
--
ALTER TABLE `club_membership_db`
  ADD CONSTRAINT `fk_membership_approver` FOREIGN KEY (`approved_by`) REFERENCES `users_db` (`userid`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_membership_club` FOREIGN KEY (`clubid`) REFERENCES `club_db` (`clubid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_membership_student` FOREIGN KEY (`student_id`) REFERENCES `users_db` (`userid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `notifications_db`
--
ALTER TABLE `notifications_db`
  ADD CONSTRAINT `fk_notification_receiver` FOREIGN KEY (`receiver_id`) REFERENCES `users_db` (`userid`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
