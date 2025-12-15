-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2025 at 04:58 AM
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
-- Database: `online_quiz_test_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `answers`
--

CREATE TABLE `answers` (
  `answer_id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `submission_id` bigint(20) UNSIGNED NOT NULL,
  `answer_text` text DEFAULT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `answers`
--

INSERT INTO `answers` (`answer_id`, `question_id`, `submission_id`, `answer_text`, `is_correct`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'PHP: Hypertext Preprocessor', 1, '2025-12-10 21:42:15', '2025-12-10 21:42:15'),
(2, 2, 1, 'Yes', 1, '2025-12-10 21:42:15', '2025-12-10 21:42:15'),
(3, 3, 1, 'echo $variable;', 1, '2025-12-10 21:42:15', '2025-12-10 21:42:15'),
(4, 1, 2, 'PHP: Hypertext Preprocessor', 1, '2025-12-10 21:42:15', '2025-12-10 21:42:15'),
(5, 2, 2, 'True', 1, '2025-12-10 21:42:15', '2025-12-10 21:42:15'),
(6, 3, 2, 'echo $var', 1, '2025-12-10 21:42:15', '2025-12-10 21:42:15'),
(7, 4, 3, 'A unique identifier for each row', 1, '2025-12-10 21:42:15', '2025-12-10 21:42:15'),
(8, 5, 3, 'True', 1, '2025-12-10 21:42:15', '2025-12-10 21:42:15'),
(9, 1, 4, 'PHP is a Programming Language', 0, '2025-12-10 21:42:15', '2025-12-10 21:42:15'),
(10, 2, 4, 'False', 0, '2025-12-10 21:42:15', '2025-12-10 21:42:15'),
(11, 3, 4, 'print $var;', 0, '2025-12-10 21:42:15', '2025-12-10 21:42:15');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2024_12_11_000001_create_students_table', 1),
(2, '2024_12_11_000002_create_teachers_table', 1),
(3, '2024_12_11_000003_create_system_admins_table', 1),
(4, '2024_12_11_000004_create_quizzes_table', 1),
(5, '2024_12_11_000005_create_questions_table', 1),
(6, '2024_12_11_000006_create_submissions_table', 1),
(7, '2024_12_11_000007_create_answers_table', 1),
(8, '2025_12_11_052134_create_sessions_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `quiz_id` bigint(20) UNSIGNED NOT NULL,
  `question_text` text NOT NULL,
  `question_type` varchar(255) NOT NULL COMMENT 'e.g., multiple_choice, true_false, short_answer',
  `question_order` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`question_id`, `quiz_id`, `question_text`, `question_type`, `question_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'What does PHP stand for?', 'multiple_choice', 1, '2025-12-10 21:42:15', '2025-12-10 21:42:15'),
(2, 1, 'PHP is a server-side language.', 'true_false', 2, '2025-12-10 21:42:15', '2025-12-10 21:42:15'),
(3, 1, 'What is the correct syntax to echo a variable in PHP?', 'short_answer', 3, '2025-12-10 21:42:15', '2025-12-10 21:42:15'),
(4, 2, 'What is the primary key in a table?', 'multiple_choice', 1, '2025-12-10 21:42:15', '2025-12-10 21:42:15'),
(5, 2, 'Foreign keys are used to establish relationships between tables.', 'true_false', 2, '2025-12-10 21:42:15', '2025-12-10 21:42:15'),
(6, 3, 'What is HTML used for?', 'multiple_choice', 1, '2025-12-10 21:42:15', '2025-12-10 21:42:15'),
(7, 3, 'CSS is used for styling web pages.', 'true_false', 2, '2025-12-10 21:42:15', '2025-12-10 21:42:15');

-- --------------------------------------------------------

--
-- Table structure for table `quizzes`
--

CREATE TABLE `quizzes` (
  `quiz_id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `time_limit` int(11) NOT NULL COMMENT 'Time limit in minutes',
  `availability_start` timestamp NULL DEFAULT NULL,
  `availability_end` timestamp NULL DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `published_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quizzes`
--

INSERT INTO `quizzes` (`quiz_id`, `teacher_id`, `title`, `description`, `time_limit`, `availability_start`, `availability_end`, `status`, `created_at`, `published_at`) VALUES
(1, 1, 'PHP Basics Quiz', 'Test your knowledge of PHP fundamentals', 30, '2025-12-10 21:42:15', '2025-12-17 21:42:15', 'published', '2025-12-11 05:42:15', NULL),
(2, 2, 'Database Design', 'Quiz on SQL and database design principles', 45, '2025-12-10 21:42:15', '2025-12-17 21:42:15', 'published', '2025-12-11 05:42:15', NULL),
(3, 3, 'Web Development', 'HTML, CSS, and JavaScript fundamentals', 60, '2025-12-10 21:42:15', '2025-12-17 21:42:15', 'draft', '2025-12-11 05:42:15', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('1SkZpQbHsq1h4iji1cmKmCqVJblcehleNwbs9tzP', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.6261.95 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoialpwN1p5ZzFSZHNuOU9FSkRPM2F3WWFpSFh5OHpIek1kdVMxamxLWCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zdWJtaXNzaW9ucyI7czo1OiJyb3V0ZSI7czoxNzoic3VibWlzc2lvbnMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1765770942),
('bYTjELo3YdFoTpFmcI8Au7g2CTtSrKlE4vnuug2K', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.6261.95 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibzN5bmVWNmo3amxXdmRxaTcwQkVlTFFQM1EzMTB0S3djaEtLVzhaTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9xdWl6emVzIjtzOjU6InJvdXRlIjtzOjEzOiJxdWl6emVzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1765596049),
('ikkaJNUgKLjbkpDbK2nDG0trjOKKhVBzTUyxNyr1', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.6261.95 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRlBuT2lmNk9HOHQwa0wwSmYyd2p6Q3dKbklpQlVJVmQ2RmJsRURRQSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9xdWl6emVzIjtzOjU6InJvdXRlIjtzOjEzOiJxdWl6emVzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1765593560);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `studentID` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `student_number` varchar(255) NOT NULL,
  `enrolled_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`studentID`, `name`, `email`, `student_number`, `enrolled_date`, `created_at`, `updated_at`) VALUES
(1, 'Juan Dela Cruz', 'juan@example.com', 'STU001', '2025-12-10 21:42:15', '2025-12-10 21:42:15', '2025-12-10 21:42:15'),
(2, 'Maria Santos', 'maria@example.com', 'STU002', '2025-12-10 21:42:15', '2025-12-10 21:42:15', '2025-12-10 21:42:15'),
(3, 'Jose Rizal', 'jose@example.com', 'STU003', '2025-12-10 21:42:15', '2025-12-10 21:42:15', '2025-12-10 21:42:15');

-- --------------------------------------------------------

--
-- Table structure for table `submissions`
--

CREATE TABLE `submissions` (
  `submission_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `quiz_id` bigint(20) UNSIGNED NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `score` decimal(5,2) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `feedback` text DEFAULT NULL,
  `graded_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `submissions`
--

INSERT INTO `submissions` (`submission_id`, `student_id`, `quiz_id`, `submitted_at`, `score`, `status`, `feedback`, `graded_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2025-12-10 21:42:15', 85.00, 'submitted', 'Good work! Keep practicing.', '2025-12-10 21:42:15', '2025-12-10 21:42:15', '2025-12-10 21:42:15'),
(2, 2, 1, '2025-12-10 21:42:15', 92.00, 'submitted', 'Excellent performance!', '2025-12-10 21:42:15', '2025-12-10 21:42:15', '2025-12-10 21:42:15'),
(3, 1, 2, '2025-12-10 21:42:15', NULL, 'submitted', NULL, NULL, '2025-12-10 21:42:15', '2025-12-10 21:42:15'),
(4, 3, 1, '2025-12-10 21:42:15', 78.00, 'submitted', 'You need to review the basics.', '2025-12-10 21:42:15', '2025-12-10 21:42:15', '2025-12-10 21:42:15');

-- --------------------------------------------------------

--
-- Table structure for table `system_admins`
--

CREATE TABLE `system_admins` (
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `last_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `system_admins`
--

INSERT INTO `system_admins` (`admin_id`, `name`, `email`, `role`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin@example.com', 'Super Admin', '2025-12-10 21:42:15', '2025-12-10 21:42:15', '2025-12-10 21:42:15'),
(2, 'Support Admin', 'support@example.com', 'Support', '2025-12-10 21:42:15', '2025-12-10 21:42:15', '2025-12-10 21:42:15');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`teacher_id`, `name`, `email`, `department`, `created_at`, `updated_at`) VALUES
(1, 'Prof. John Smith', 'john@example.com', 'Information Technology', '2025-12-10 21:42:15', '2025-12-10 21:42:15'),
(2, 'Prof. Sarah Johnson', 'sarah@example.com', 'Computer Science', '2025-12-10 21:42:15', '2025-12-10 21:42:15'),
(3, 'Prof. Michael Brown', 'michael@example.com', 'Engineering', '2025-12-10 21:42:15', '2025-12-10 21:42:15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `answers`
--
ALTER TABLE `answers`
  ADD PRIMARY KEY (`answer_id`),
  ADD KEY `answers_question_id_foreign` (`question_id`),
  ADD KEY `answers_submission_id_foreign` (`submission_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`question_id`),
  ADD KEY `questions_quiz_id_foreign` (`quiz_id`);

--
-- Indexes for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`quiz_id`),
  ADD KEY `quizzes_teacher_id_foreign` (`teacher_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`studentID`),
  ADD UNIQUE KEY `students_email_unique` (`email`),
  ADD UNIQUE KEY `students_student_number_unique` (`student_number`);

--
-- Indexes for table `submissions`
--
ALTER TABLE `submissions`
  ADD PRIMARY KEY (`submission_id`),
  ADD KEY `submissions_student_id_foreign` (`student_id`),
  ADD KEY `submissions_quiz_id_foreign` (`quiz_id`);

--
-- Indexes for table `system_admins`
--
ALTER TABLE `system_admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `system_admins_email_unique` (`email`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`teacher_id`),
  ADD UNIQUE KEY `teachers_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `answers`
--
ALTER TABLE `answers`
  MODIFY `answer_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `question_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `quiz_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `studentID` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `submissions`
--
ALTER TABLE `submissions`
  MODIFY `submission_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `system_admins`
--
ALTER TABLE `system_admins`
  MODIFY `admin_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `teacher_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `answers`
--
ALTER TABLE `answers`
  ADD CONSTRAINT `answers_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `questions` (`question_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `answers_submission_id_foreign` FOREIGN KEY (`submission_id`) REFERENCES `submissions` (`submission_id`) ON DELETE CASCADE;

--
-- Constraints for table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_quiz_id_foreign` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`quiz_id`) ON DELETE CASCADE;

--
-- Constraints for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD CONSTRAINT `quizzes_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`teacher_id`) ON DELETE CASCADE;

--
-- Constraints for table `submissions`
--
ALTER TABLE `submissions`
  ADD CONSTRAINT `submissions_quiz_id_foreign` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`quiz_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `submissions_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`studentID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
