-- ============================================================
-- SQL DUMP STANDALONE: SISTEM PENDAFTARAN MAHASISWA INTERNASIONAL
-- UIN SIBER SYEKH NURJATI CIREBON (IOP - GLOBAL UNIVERSITY)
-- Compatibility: MySQL 5.7+ / MariaDB 10.3+ / phpMyAdmin
-- ============================================================

CREATE DATABASE IF NOT EXISTS `db_international_admission` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_international_admission`;

SET FOREIGN_KEY_CHECKS = 0;

-- ------------------------------------------------------------
-- 1. Table structure for table `users`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('mahasiswa','admin') NOT NULL DEFAULT 'mahasiswa',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 2. Table structure for table `password_reset_tokens`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 3. Table structure for table `sessions`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 4. Table structure for table `study_programs`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `study_programs`;
CREATE TABLE `study_programs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `name` varchar(255) NOT NULL,
  `faculty` varchar(255) NOT NULL,
  `degree_level` enum('Bachelor','Master','Doctorate','Cyber PJJ') NOT NULL DEFAULT 'Bachelor',
  `degree_title` varchar(100) DEFAULT NULL,
  `duration` varchar(100) NOT NULL DEFAULT '4 Years / 8 Semesters',
  `language` varchar(100) NOT NULL DEFAULT 'English / Indonesian',
  `quota` int(10) UNSIGNED NOT NULL DEFAULT 30,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `study_programs_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 5. Table structure for table `scholarships`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `scholarships`;
CREATE TABLE `scholarships` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `coverage` text NOT NULL,
  `target_audience` varchar(255) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `status` enum('open','closed','upcoming') NOT NULL DEFAULT 'open',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `scholarships_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 6. Table structure for table `schedules`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `schedules`;
CREATE TABLE `schedules` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `stage_name` varchar(255) NOT NULL,
  `date_label` varchar(100) NOT NULL DEFAULT 'TBA',
  `order_index` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_highlighted` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 7. Table structure for table `posts`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `posts`;
CREATE TABLE `posts` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL DEFAULT 'Event',
  `author` varchar(150) NOT NULL DEFAULT 'International Office',
  `thumbnail` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext NOT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `posts_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 8. Table structure for table `applications`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `applications`;
CREATE TABLE `applications` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `study_program_id` bigint(20) UNSIGNED DEFAULT NULL,
  `application_number` varchar(100) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `passport_number` varchar(100) DEFAULT NULL,
  `country_of_origin` varchar(100) DEFAULT NULL,
  `phone_number` varchar(50) DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `degree_level` enum('Bachelor','Master','Doctorate','Cyber PJJ') NOT NULL DEFAULT 'Bachelor',
  `status` enum('draft','submitted','under_review','interview_scheduled','accepted','rejected') NOT NULL DEFAULT 'draft',
  `payment_status` enum('unpaid','paid','waived_scholarship') NOT NULL DEFAULT 'waived_scholarship',
  `loa_file_path` varchar(255) DEFAULT NULL,
  `admin_notes` text DEFAULT NULL,
  `interview_date` datetime DEFAULT NULL,
  `interview_link` varchar(255) DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `applications_application_number_unique` (`application_number`),
  KEY `applications_user_id_foreign` (`user_id`),
  KEY `applications_study_program_id_foreign` (`study_program_id`),
  CONSTRAINT `applications_study_program_id_foreign` FOREIGN KEY (`study_program_id`) REFERENCES `study_programs` (`id`) ON DELETE SET NULL,
  CONSTRAINT `applications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 9. Table structure for table `application_documents`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `application_documents`;
CREATE TABLE `application_documents` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `application_id` bigint(20) UNSIGNED NOT NULL,
  `document_type` varchar(100) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `original_name` varchar(255) DEFAULT NULL,
  `file_size` int(10) UNSIGNED DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `verification_status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `admin_note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `application_documents_app_doc_unique` (`application_id`,`document_type`),
  CONSTRAINT `application_documents_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 10. Table structure for table `migrations`
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_10_19_072354_create_study_programs_table', 1),
(5, '2026_10_19_072356_create_scholarships_table', 1),
(6, '2026_10_19_072357_create_posts_table', 1),
(7, '2026_10_19_072358_create_schedules_table', 1),
(8, '2026_10_19_072359_create_applications_table', 1),
(9, '2026_10_19_072400_create_application_documents_table', 1);

-- ============================================================
-- SEED DATA (DATA AWAL SIAP PAKAI)
-- Password Default: password123 (Hash Bcrypt)
-- ============================================================

-- A. USERS (ADMIN & MAHASISWA DUMMY)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Administrator IOP UINSSC', 'admin@uinssc.ac.id', NOW(), '$2y$12$3t74nBR8ryTeLYiyVpqsSu25N3jUrxxBytjn71d5qNbiNw.jpGnQC', 'admin', NOW(), NOW()),
(2, 'Ahmad Al-Mansoor (International Student)', 'mahasiswa@uinssc.ac.id', NOW(), '$2y$12$3t74nBR8ryTeLYiyVpqsSu25N3jUrxxBytjn71d5qNbiNw.jpGnQC', 'mahasiswa', NOW(), NOW()),
(3, 'Johnathan Doe (Applicant)', 'mahasiswa@univ.ac.id', NOW(), '$2y$12$3t74nBR8ryTeLYiyVpqsSu25N3jUrxxBytjn71d5qNbiNw.jpGnQC', 'mahasiswa', NOW(), NOW());

-- B. STUDY PROGRAMS (PROGRAM STUDI UNGGULAN SIBER)
INSERT INTO `study_programs` (`id`, `code`, `name`, `faculty`, `degree_level`, `degree_title`, `duration`, `language`, `quota`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'TI-S1', 'S1 Teknik Informatika (Informatics Engineering)', 'Fakultas Sains dan Teknologi Siber', 'Bachelor', 'Sarjana Komputer (B.Comp.Sc.)', '4 Years / 8 Semesters', 'English / Indonesian', 30, 'Cyber-centric computer science program focusing on software architecture, artificial intelligence, and network security.', 1, NOW(), NOW()),
(2, 'SI-S1', 'S1 Sistem Informasi (Information Systems)', 'Fakultas Sains dan Teknologi Siber', 'Bachelor', 'Sarjana Komputer (B.Comp.Sc.)', '4 Years / 8 Semesters', 'English / Indonesian', 25, 'Enterprise business system design, data science, and Islamic fintech development.', 1, NOW(), NOW()),
(3, 'PJJ-PAI', 'S1 Pendidikan Agama Islam PJJ (Cyber Distance Learning)', 'Fakultas Ilmu Tarbiyah dan Keguruan', 'Cyber PJJ', 'Sarjana Pendidikan (B.Ed.)', '4 Years / 8 Semesters', 'English / Arabic / Indonesian', 50, 'Full online distance learning program pioneered by UIN Siber Syekh Nurjati Cirebon for global international students.', 1, NOW(), NOW()),
(4, 'MBI-S1', 'S1 Manajemen Bisnis Syariah Internasional (Islamic Business)', 'Fakultas Ekonomi dan Bisnis Islam', 'Bachelor', 'Sarjana Manajemen (B.Mgt.)', '4 Years / 8 Semesters', 'Full English Track', 35, 'Global halal economy, Islamic banking, ethical entrepreneurship, and international trade.', 1, NOW(), NOW()),
(5, 'BSA-S1', 'S1 Bahasa dan Sastra Arab (Arabic Language & Literature)', 'Fakultas Ushuluddin dan Adab', 'Bachelor', 'Sarjana Humaniora (B.Hum.)', '4 Years / 8 Semesters', 'Arabic Track', 25, 'Comprehensive Arabic linguistics, translation studies, and Islamic classical literature.', 1, NOW(), NOW());

-- C. SCHOLARSHIPS (BEASISWA INTERNASIONAL)
INSERT INTO `scholarships` (`id`, `title`, `slug`, `coverage`, `target_audience`, `description`, `status`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'UINSSC Global Excellence Scholarship', 'global-excellence-scholarship', 'Free enrollment, training of Bahasa Indonesia, tuition fee, examination fee and dormitory.', 'Outstanding international students from around the world.', 'Prestigious full scholarship provided by UIN Siber Syekh Nurjati Cirebon covering academic tuition, Indonesian language preparation, and student residence accommodation.', 'open', 1, NOW(), NOW()),
(2, 'Developing Countries Ambassador Scholarship', 'developing-countries-scholarship', '100% Tuition Fee waiver, health insurance, and research publication grant.', 'Applicants from partner developing countries and bilateral agreements.', 'Special aid grant designed to empower talented future leaders from developing nations.', 'open', 1, NOW(), NOW()),
(3, 'Cyber Islamic Merit Partial Grant', 'cyber-islamic-merit-grant', '50% Tuition Fee reduction + free access to cyber digital laboratory.', 'Students with proven high school academic achievements or TOEFL score > 500.', 'Merit-based financial aid for competitive international degree programs.', 'open', 1, NOW(), NOW());

-- D. SCHEDULES (7 TAHAPAN ADMISI RESMI)
INSERT INTO `schedules` (`id`, `stage_name`, `date_label`, `order_index`, `is_highlighted`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Registration', 'TBA', 1, 1, 1, NOW(), NOW()),
(2, 'Portfolio and Interview', 'TBA', 2, 0, 1, NOW(), NOW()),
(3, 'Announcement', 'TBA', 3, 0, 1, NOW(), NOW()),
(4, 'Sending and printing Letter of Acceptance', 'TBA', 4, 0, 1, NOW(), NOW()),
(5, 'Fill out personal data and upload documents', 'TBA', 5, 0, 1, NOW(), NOW()),
(6, 'Language Courses for Foreign Students', 'TBA', 6, 0, 1, NOW(), NOW()),
(7, 'Introduction to Academic and Student Culture (PBAK)', 'TBA', 7, 0, 1, NOW(), NOW());

-- E. POSTS / NEWS UPDATE
INSERT INTO `posts` (`id`, `title`, `slug`, `category`, `author`, `thumbnail`, `excerpt`, `content`, `is_published`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 'International Seminar and Workshop on Regenerative Learning in Cyber Era', 'international-seminar-regenerative-learning', 'Event', 'International Office', 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=800&q=80', 'UIN Siber Syekh Nurjati Cirebon convenes global educators and thought leaders to explore regenerative pedagogies.', 'The International Office of UIN Siber Syekh Nurjati Cirebon successfully organized an International Seminar and Workshop themed "Regenerative Learning in the Cyber Era: Transforming Higher Education for Sustainable Futures". Keynote speakers from leading international universities shared insights on artificial intelligence ethics, hybrid pedagogies, and international collaborative curricula.', 1, NOW(), NOW(), NOW()),
(2, 'UIN Siber Cirebon Hosts International Partnership Forum with Asian & Middle Eastern Universities', 'international-partnership-forum-2026', 'Event', 'KUI Team', 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=800&q=80', 'Signing of bilateral academic MoUs and student mobility exchanges for the upcoming 2026/2027 academic year.', 'Strengthening global academic networks, UIN Siber Syekh Nurjati Cirebon held a bilateral partnership forum involving academic delegates from Malaysia, Egypt, Saudi Arabia, and Turkey. The strategic discussions produced student mobility pathways, dual-degree research frameworks, and visiting professor initiatives.', 1, NOW(), NOW(), NOW()),
(3, 'Official Announcement: International Admission 2026/2027 Guidelines and Scholarship Quota', 'international-admission-2026-announcement', 'Announcement', 'Admission Committee', 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=800&q=80', 'Guidelines, requirements, and full scholarship provisions for foreign applicants are now publicly available.', 'UIN Siber Syekh Nurjati Cirebon officially invites foreign prospective students to register for the 2026/2027 Academic Year. Selected candidates are eligible for the Global Excellence Scholarship covering tuition fees, language immersion, and dormitory facilities across accredited cyber degree programs.', 1, NOW(), NOW(), NOW());

-- F. SAMPLE APPLICATION & UPLOADED DOCUMENTS
INSERT INTO `applications` (`id`, `user_id`, `study_program_id`, `application_number`, `full_name`, `passport_number`, `country_of_origin`, `phone_number`, `gender`, `date_of_birth`, `address`, `degree_level`, `status`, `payment_status`, `loa_file_path`, `admin_notes`, `interview_date`, `interview_link`, `submitted_at`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'UINSSC-2026-0001', 'Ahmad Al-Mansoor', 'A98765432', 'Egypt', '+20 100 123 4567', 'male', '2004-06-15', 'Nasr City, Cairo, Egypt', 'Bachelor', 'under_review', 'waived_scholarship', NULL, 'Berkas paspor dan ijazah telah lengkap, menunggu jadwal wawancara akademik.', NULL, NULL, NOW(), NOW(), NOW());

INSERT INTO `application_documents` (`id`, `application_id`, `document_type`, `file_path`, `original_name`, `file_size`, `is_verified`, `verification_status`, `admin_note`, `created_at`, `updated_at`) VALUES
(1, 1, 'high_school_certificate', 'documents/sample_high_school_transcript.pdf', 'Al-Azhar_High_School_Certificate.pdf', 1240, 1, 'approved', 'Ijazah terlegalisasi valid.', NOW(), NOW()),
(2, 1, 'passport', 'documents/sample_passport_scan.pdf', 'Passport_Ahmad_Al-Mansoor.pdf', 850, 1, 'approved', 'Masa berlaku paspor memenuhi syarat (lebih dari 24 bulan).', NOW(), NOW()),
(3, 1, 'photo', 'documents/sample_photo.jpg', 'Formal_Photo_4x6.jpg', 450, 0, 'pending', NULL, NOW(), NOW());

SET FOREIGN_KEY_CHECKS = 1;
