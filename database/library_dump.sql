-- Library Management System Database Dump
-- This file contains all tables and realistic sample data
-- Compatible with MySQL/MariaDB

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Disable foreign key checks temporarily
SET FOREIGN_KEY_CHECKS = 0;

-- Create database if not exists
CREATE DATABASE IF NOT EXISTS `library_management` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `library_management`;

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','visitor') NOT NULL DEFAULT 'visitor',
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `categories`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `books`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `books`;
CREATE TABLE `books` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `isbn` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `total_copies` int(11) NOT NULL DEFAULT 1,
  `available_copies` int(11) NOT NULL DEFAULT 1,
  `publisher` varchar(255) DEFAULT NULL,
  `publication_year` year(4) DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `books_isbn_unique` (`isbn`),
  KEY `books_category_id_foreign` (`category_id`),
  CONSTRAINT `books_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `borrowings`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `borrowings`;
CREATE TABLE `borrowings` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `book_id` bigint(20) UNSIGNED NOT NULL,
  `borrowed_date` date NOT NULL,
  `due_date` date NOT NULL,
  `returned_date` date DEFAULT NULL,
  `status` enum('borrowed','returned','overdue') NOT NULL DEFAULT 'borrowed',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `borrowings_user_id_foreign` (`user_id`),
  KEY `borrowings_book_id_foreign` (`book_id`),
  CONSTRAINT `borrowings_book_id_foreign` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  CONSTRAINT `borrowings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `notifications`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `borrowing_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_user_id_foreign` (`user_id`),
  KEY `notifications_borrowing_id_foreign` (`borrowing_id`),
  CONSTRAINT `notifications_borrowing_id_foreign` FOREIGN KEY (`borrowing_id`) REFERENCES `borrowings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `migrations`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Password reset tables removed - forgot password functionality disabled

-- --------------------------------------------------------
-- Table structure for table `failed_jobs`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `personal_access_tokens`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Data for table `users`
-- --------------------------------------------------------

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `address`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@library.com', '2024-01-01 00:00:00', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '123-456-7890', '123 Admin Street, Mumbai, Maharashtra 400001', NULL, '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(2, 'Priya Sharma', 'priya.sharma@library.com', '2024-01-02 00:00:00', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'visitor', '123-456-7891', '456 Reader Lane, Delhi, Delhi 110001', NULL, '2024-01-02 00:00:00', '2024-01-02 00:00:00'),
(3, 'Ahmed Khan', 'ahmed.khan@library.com', '2024-01-03 00:00:00', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'visitor', '123-456-7892', '789 Book Street, Lucknow, Uttar Pradesh 226001', NULL, '2024-01-03 00:00:00', '2024-01-03 00:00:00'),
(4, 'Deepak Patel', 'deepak.patel@library.com', '2024-01-04 00:00:00', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'visitor', '123-456-7893', '321 Library Ave, Ahmedabad, Gujarat 380001', NULL, '2024-01-04 00:00:00', '2024-01-04 00:00:00'),
(5, 'Fatima Sheikh', 'fatima.sheikh@library.com', '2024-01-05 00:00:00', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'visitor', '123-456-7894', '654 Reading Blvd, Hyderabad, Telangana 500001', NULL, '2024-01-05 00:00:00', '2024-01-05 00:00:00'),
(6, 'Vikram Singh', 'vikram.singh@library.com', '2024-01-06 00:00:00', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'visitor', '123-456-7895', '987 Knowledge St, Chandigarh, Punjab 160001', NULL, '2024-01-06 00:00:00', '2024-01-06 00:00:00'),
(7, 'Maria Thomas', 'maria.thomas@library.com', '2024-01-07 00:00:00', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'visitor', '123-456-7896', '147 Study Lane, Kochi, Kerala 682001', NULL, '2024-01-07 00:00:00', '2024-01-07 00:00:00'),
(8, 'Arjun Reddy', 'arjun.reddy@library.com', '2024-01-08 00:00:00', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'visitor', '123-456-7897', '258 Academic Dr, Bangalore, Karnataka 560001', NULL, '2024-01-08 00:00:00', '2024-01-08 00:00:00'),
(9, 'Aisha Begum', 'aisha.begum@library.com', '2024-01-09 00:00:00', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'visitor', '123-456-7898', '369 Research Rd, Kolkata, West Bengal 700001', NULL, '2024-01-09 00:00:00', '2024-01-09 00:00:00'),
(10, 'Ravi Nair', 'ravi.nair@library.com', '2024-01-10 00:00:00', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'visitor', '123-456-7899', '741 Scholar Way, Chennai, Tamil Nadu 600001', NULL, '2024-01-10 00:00:00', '2024-01-10 00:00:00'),
(11, 'Suresh Kumar', 'suresh.kumar@library.com', '2024-01-11 00:00:00', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'visitor', '123-456-7900', '852 Learning Path, Jaipur, Rajasthan 302001', NULL, '2024-01-11 00:00:00', '2024-01-11 00:00:00'),
(12, 'Zara Ali', 'zara.ali@library.com', '2024-01-12 00:00:00', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'visitor', '123-456-7901', '963 Wisdom Street, Srinagar, Jammu & Kashmir 190001', NULL, '2024-01-12 00:00:00', '2024-01-12 00:00:00'),
(13, 'Aasim Ahmed', 'aasim.ahmed@library.com', '2024-01-13 00:00:00', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'visitor', '123-456-7903', '789 Knowledge Street, Delhi, Delhi 110002', NULL, '2024-01-13 00:00:00', '2024-01-13 00:00:00'),
(14, 'Aasim Khan', 'aasim.khan@library.com', '2024-01-14 00:00:00', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'visitor', '123-456-7902', '456 Wisdom Lane, Mumbai, Maharashtra 400002', NULL, '2024-01-14 00:00:00', '2024-01-14 00:00:00');

-- --------------------------------------------------------
-- Data for table `categories`
-- --------------------------------------------------------

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Fiction', 'Novels, short stories, and other fictional works', '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(2, 'Non-Fiction', 'Biographies, history, science, and other factual works', '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(3, 'Science Fiction', 'Science fiction and fantasy novels', '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(4, 'Mystery', 'Mystery and thriller novels', '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(5, 'Romance', 'Romance novels and love stories', '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(6, 'Biography', 'Biographies and autobiographies', '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(7, 'History', 'Historical works and accounts', '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(8, 'Science', 'Scientific books and textbooks', '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(9, 'Technology', 'Technology and computer science books', '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(10, 'Art', 'Art books, photography, and design', '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(11, 'Philosophy', 'Philosophical works and critical thinking', '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(12, 'Psychology', 'Psychology and mental health books', '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(13, 'Business', 'Business, management, and entrepreneurship', '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(14, 'Health', 'Health, fitness, and wellness books', '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(15, 'Travel', 'Travel guides and adventure books', '2024-01-01 00:00:00', '2024-01-01 00:00:00');

-- --------------------------------------------------------
-- Data for table `books`
-- --------------------------------------------------------

INSERT INTO `books` (`id`, `title`, `author`, `isbn`, `description`, `category_id`, `total_copies`, `available_copies`, `publisher`, `publication_year`, `cover_image`, `created_at`, `updated_at`) VALUES
(1, 'The Great Gatsby', 'F. Scott Fitzgerald', '978-0-7432-7356-5', 'A classic American novel set in the Jazz Age, exploring themes of wealth, love, and the American Dream.', 1, 3, 2, 'Scribner', 1925, NULL, '2024-01-01 00:00:00', '2024-01-15 00:00:00'),
(2, 'To Kill a Mockingbird', 'Harper Lee', '978-0-06-112008-4', 'A gripping tale of racial injustice and childhood innocence in the American South.', 1, 2, 2, 'J.B. Lippincott & Co.', 1960, NULL, '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(3, '1984', 'George Orwell', '978-0-452-28423-4', 'A dystopian social science fiction novel about totalitarian control and surveillance.', 3, 4, 3, 'Secker & Warburg', 1949, NULL, '2024-01-01 00:00:00', '2024-01-15 00:00:00'),
(4, 'Pride and Prejudice', 'Jane Austen', '978-0-14-143951-8', 'A romantic novel about Elizabeth Bennet and Mr. Darcy in Georgian England.', 5, 3, 3, 'T. Egerton, Whitehall', 1813, NULL, '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(5, 'The Da Vinci Code', 'Dan Brown', '978-0-307-26520-1', 'A mystery thriller involving secret societies, religious history, and art.', 4, 2, 1, 'Doubleday', 2003, NULL, '2024-01-01 00:00:00', '2024-01-15 00:00:00'),
(6, 'Steve Jobs', 'Walter Isaacson', '978-1-4516-4853-9', 'The exclusive biography of Steve Jobs, co-founder of Apple Inc.', 6, 2, 2, 'Simon & Schuster', 2011, NULL, '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(7, 'A Brief History of Time', 'Stephen Hawking', '978-0-553-38016-3', 'A popular science book about cosmology and theoretical physics.', 8, 3, 3, 'Bantam Books', 1988, NULL, '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(8, 'Clean Code', 'Robert C. Martin', '978-0-13-235088-4', 'A handbook of agile software craftsmanship focusing on writing clean, maintainable code.', 9, 2, 1, 'Prentice Hall', 2008, NULL, '2024-01-01 00:00:00', '2024-01-15 00:00:00'),
(9, 'The Art of War', 'Sun Tzu', '978-1-59030-963-7', 'An ancient Chinese military treatise on strategy and warfare.', 7, 1, 1, 'Shambhala Publications', -500, NULL, '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(10, 'The Starry Night', 'Vincent van Gogh', '978-0-7148-4332-2', 'A comprehensive study of Van Gogh\'s most famous painting and his artistic techniques.', 10, 1, 1, 'Phaidon Press', 2010, NULL, '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(11, 'Dune', 'Frank Herbert', '978-0-441-17271-9', 'A science fiction epic set on the desert planet Arrakis, focusing on politics, religion, and ecology.', 3, 3, 3, 'Ace Books', 1965, NULL, '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(12, 'The Catcher in the Rye', 'J.D. Salinger', '978-0-316-76948-0', 'A coming-of-age story about teenage rebellion and alienation.', 1, 2, 2, 'Little, Brown and Company', 1951, NULL, '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(13, 'The Lord of the Rings', 'J.R.R. Tolkien', '978-0-547-92822-7', 'An epic high-fantasy novel about the quest to destroy the One Ring.', 3, 4, 4, 'Allen & Unwin', 1954, NULL, '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(14, 'Gone Girl', 'Gillian Flynn', '978-0-307-58836-4', 'A psychological thriller about a marriage gone wrong and a missing wife.', 4, 2, 2, 'Crown Publishing', 2012, NULL, '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(15, 'The Notebook', 'Nicholas Sparks', '978-0-446-60523-0', 'A romantic novel about a love story that spans decades.', 5, 2, 2, 'Warner Books', 1996, NULL, '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(16, 'Becoming', 'Michelle Obama', '978-1-5247-6313-8', 'The memoir of the former First Lady of the United States.', 6, 3, 3, 'Crown Publishing', 2018, NULL, '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(17, 'Sapiens', 'Yuval Noah Harari', '978-0-06-231609-7', 'A brief history of humankind, exploring how Homo sapiens came to dominate the world.', 2, 2, 2, 'Harper', 2011, NULL, '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(18, 'The Design of Everyday Things', 'Don Norman', '978-0-465-06710-7', 'A book about the psychology of everyday things and how design affects usability.', 9, 2, 2, 'Basic Books', 1988, NULL, '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(19, 'The Lean Startup', 'Eric Ries', '978-0-307-88789-4', 'A methodology for developing businesses and products through validated learning.', 13, 2, 2, 'Crown Business', 2011, NULL, '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(20, 'Atomic Habits', 'James Clear', '978-0-7352-1129-2', 'An easy and proven way to build good habits and break bad ones.', 14, 3, 3, 'Avery', 2018, NULL, '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(21, 'The Psychology of Money', 'Morgan Housel', '978-0-8527-2019-6', 'Timeless lessons on wealth, greed, and happiness.', 12, 2, 2, 'Harriman House', 2020, NULL, '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(22, 'Thinking, Fast and Slow', 'Daniel Kahneman', '978-0-374-53355-7', 'A comprehensive overview of the two systems that drive the way we think.', 12, 2, 2, 'Farrar, Straus and Giroux', 2011, NULL, '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(23, 'The Seven Habits of Highly Effective People', 'Stephen Covey', '978-1-9821-3736-9', 'A self-help book presenting a principle-centered approach for solving personal and professional problems.', 13, 2, 2, 'Simon & Schuster', 1989, NULL, '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(24, 'The Art of Thinking Clearly', 'Rolf Dobelli', '978-0-06-221969-5', 'A collection of 99 short chapters, each describing a common error in judgment and how to avoid it.', 11, 2, 2, 'Harper', 2013, NULL, '2024-01-01 00:00:00', '2024-01-01 00:00:00'),
(25, 'The Power of Now', 'Eckhart Tolle', '978-1-57731-480-6', 'A guide to spiritual enlightenment through living in the present moment.', 11, 2, 2, 'New World Library', 1997, NULL, '2024-01-01 00:00:00', '2024-01-01 00:00:00');

-- --------------------------------------------------------
-- Data for table `borrowings`
-- --------------------------------------------------------

INSERT INTO `borrowings` (`id`, `user_id`, `book_id`, `borrowed_date`, `due_date`, `returned_date`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 2, 1, '2024-01-10', '2024-01-24', NULL, 'borrowed', 'Regular borrowing', '2024-01-10 00:00:00', '2024-01-10 00:00:00'),
(2, 3, 3, '2024-01-12', '2024-01-26', NULL, 'borrowed', 'Regular borrowing', '2024-01-12 00:00:00', '2024-01-12 00:00:00'),
(3, 2, 8, '2024-01-05', '2024-01-19', NULL, 'overdue', 'Overdue book - needs attention', '2024-01-05 00:00:00', '2024-01-20 00:00:00'),
(4, 4, 5, '2024-01-15', '2024-01-29', NULL, 'borrowed', 'Regular borrowing', '2024-01-15 00:00:00', '2024-01-15 00:00:00'),
(5, 5, 11, '2024-01-08', '2024-01-22', '2024-01-20', 'returned', 'Returned on time', '2024-01-08 00:00:00', '2024-01-20 00:00:00'),
(6, 6, 13, '2024-01-14', '2024-01-28', NULL, 'borrowed', 'Regular borrowing', '2024-01-14 00:00:00', '2024-01-14 00:00:00'),
(7, 7, 16, '2024-01-11', '2024-01-25', NULL, 'borrowed', 'Regular borrowing', '2024-01-11 00:00:00', '2024-01-11 00:00:00'),
(8, 8, 20, '2024-01-09', '2024-01-23', '2024-01-22', 'returned', 'Returned early', '2024-01-09 00:00:00', '2024-01-22 00:00:00'),
(9, 9, 17, '2024-01-13', '2024-01-27', NULL, 'borrowed', 'Regular borrowing', '2024-01-13 00:00:00', '2024-01-13 00:00:00'),
(10, 10, 22, '2024-01-07', '2024-01-21', NULL, 'overdue', 'Overdue book - needs attention', '2024-01-07 00:00:00', '2024-01-22 00:00:00'),
(11, 2, 14, '2024-01-16', '2024-01-30', NULL, 'borrowed', 'Regular borrowing', '2024-01-16 00:00:00', '2024-01-16 00:00:00'),
(12, 3, 19, '2024-01-06', '2024-01-20', '2024-01-18', 'returned', 'Returned on time', '2024-01-06 00:00:00', '2024-01-18 00:00:00'),
(13, 4, 25, '2024-01-17', '2024-01-31', NULL, 'borrowed', 'Regular borrowing', '2024-01-17 00:00:00', '2024-01-17 00:00:00'),
(14, 5, 2, '2024-01-04', '2024-01-18', '2024-01-17', 'returned', 'Returned on time', '2024-01-04 00:00:00', '2024-01-17 00:00:00'),
(15, 6, 7, '2024-01-18', '2024-02-01', NULL, 'borrowed', 'Regular borrowing', '2024-01-18 00:00:00', '2024-01-18 00:00:00');

-- --------------------------------------------------------
-- Data for table `notifications`
-- --------------------------------------------------------

INSERT INTO `notifications` (`id`, `user_id`, `borrowing_id`, `type`, `title`, `message`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 2, 3, 'overdue', 'Book Overdue', 'Your book "Clean Code" is overdue. Please return it as soon as possible to avoid additional fees.', 0, '2024-01-20 00:00:00', '2024-01-20 00:00:00'),
(2, 10, 10, 'overdue', 'Book Overdue', 'Your book "Thinking, Fast and Slow" is overdue. Please return it as soon as possible to avoid additional fees.', 0, '2024-01-22 00:00:00', '2024-01-22 00:00:00'),
(3, 2, 1, 'reminder', 'Due Date Reminder', 'Your book "The Great Gatsby" is due in 3 days. Please plan to return it on time.', 0, '2024-01-21 00:00:00', '2024-01-21 00:00:00'),
(4, 3, 2, 'reminder', 'Due Date Reminder', 'Your book "1984" is due in 5 days. Please plan to return it on time.', 0, '2024-01-21 00:00:00', '2024-01-21 00:00:00'),
(5, 4, 4, 'reminder', 'Due Date Reminder', 'Your book "The Da Vinci Code" is due in 7 days. Please plan to return it on time.', 0, '2024-01-22 00:00:00', '2024-01-22 00:00:00'),
(6, 6, 6, 'reminder', 'Due Date Reminder', 'Your book "The Lord of the Rings" is due in 6 days. Please plan to return it on time.', 0, '2024-01-22 00:00:00', '2024-01-22 00:00:00'),
(7, 7, 7, 'reminder', 'Due Date Reminder', 'Your book "Becoming" is due in 4 days. Please plan to return it on time.', 0, '2024-01-21 00:00:00', '2024-01-21 00:00:00'),
(8, 9, 9, 'reminder', 'Due Date Reminder', 'Your book "Sapiens" is due in 5 days. Please plan to return it on time.', 0, '2024-01-22 00:00:00', '2024-01-22 00:00:00'),
(9, 2, 11, 'reminder', 'Due Date Reminder', 'Your book "Gone Girl" is due in 8 days. Please plan to return it on time.', 0, '2024-01-22 00:00:00', '2024-01-22 00:00:00'),
(10, 4, 13, 'reminder', 'Due Date Reminder', 'Your book "The Power of Now" is due in 9 days. Please plan to return it on time.', 0, '2024-01-22 00:00:00', '2024-01-22 00:00:00'),
(11, 6, 15, 'reminder', 'Due Date Reminder', 'Your book "A Brief History of Time" is due in 10 days. Please plan to return it on time.', 0, '2024-01-22 00:00:00', '2024-01-22 00:00:00'),
(12, 11, 16, 'borrowing_created', 'New Book Borrowed', 'Suresh Kumar borrowed "To Kill a Mockingbird"', 0, '2025-09-19 19:00:40', '2025-09-19 19:00:40'),
(13, 11, 17, 'borrowing_created', 'New Book Borrowed', 'Suresh Kumar borrowed "1984"', 0, '2025-09-19 19:02:29', '2025-09-19 19:02:29'),
(14, 11, 18, 'borrowing_created', 'New Book Borrowed', 'Suresh Kumar borrowed "The Da Vinci Code"', 0, '2025-09-19 19:02:39', '2025-09-19 19:02:39'),
(15, 11, 19, 'borrowing_created', 'New Book Borrowed', 'Suresh Kumar borrowed "The Great Gatsby"', 0, '2025-09-19 19:02:47', '2025-09-19 19:02:47'),
(16, 11, 20, 'borrowing_created', 'New Book Borrowed', 'Suresh Kumar borrowed "A Brief History of Time"', 0, '2025-09-19 19:02:54', '2025-09-19 19:02:54'),
(17, 11, 20, 'book_returned', 'Book Returned', 'You have successfully returned "A Brief History of Time"', 0, '2025-09-19 19:05:02', '2025-09-19 19:05:02'),
(18, 11, 19, 'book_returned', 'Book Returned', 'You have successfully returned "The Great Gatsby"', 0, '2025-09-19 19:10:22', '2025-09-19 19:10:22'),
(19, 11, 18, 'book_returned', 'Book Returned', 'You have successfully returned "The Da Vinci Code"', 0, '2025-09-19 19:10:25', '2025-09-19 19:10:25'),
(20, 11, 17, 'book_returned', 'Book Returned', 'You have successfully returned "1984"', 0, '2025-09-19 19:10:27', '2025-09-19 19:10:27'),
(21, 12, 21, 'borrowing_created', 'New Book Borrowed', 'Zara Ali borrowed "1984"', 0, '2025-09-19 19:19:16', '2025-09-19 19:19:16'),
(22, 12, 22, 'borrowing_created', 'New Book Borrowed', 'Zara Ali borrowed "The Da Vinci Code"', 0, '2025-09-19 19:19:26', '2025-09-19 19:19:26');

-- --------------------------------------------------------
-- Data for table `migrations`
-- --------------------------------------------------------

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2014_10_12_100000_create_password_resets_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2025_09_18_152104_create_categories_table', 1),
(7, '2025_09_18_152108_create_books_table', 1),
(8, '2025_09_18_152116_create_borrowings_table', 1),
(9, '2025_09_18_152121_create_notifications_table', 1),
(10, '2025_09_18_152126_add_role_to_users_table', 1);

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;

COMMIT;
