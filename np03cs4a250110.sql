-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 09, 2026 at 06:00 PM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250110`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `description`) VALUES
(1, 'New courses', 'New programming courses are available.'),
(2, 'Revision reminder', 'Revise your lessons regularly.');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `alt` varchar(255) DEFAULT NULL,
  `level` varchar(50) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `title`, `description`, `image`, `alt`, `level`, `duration`) VALUES
(1, 'HTML and CSS', 'Build and style responsive web pages.', 'https://images.unsplash.com/photo-1555066931-4365d14bab8c', 'Source code on a screen', 'Beginner', 6),
(2, 'Python', 'Learn programming logic and problem solving.', 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6', 'Monitor showing code', 'Beginner', 8),
(3, 'Databases', 'Learn SQL and how data is stored.', 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31', 'Rows of servers', 'Intermediate', 6),
(4, 'JavaScript', 'Make your web pages interactive.', 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97', 'Laptop with code', 'Beginner', 5),
(5, 'Java', 'Build object-oriented applications.', 'https://images.unsplash.com/photo-1498050108023-c5249f4df085', 'Laptop on a desk', 'Intermediate', 10);

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_resources`
-- (See below for the actual view)
--
CREATE TABLE `course_resources` (
`course_title` varchar(100)
,`level` varchar(50)
,`resource_title` varchar(100)
,`link` varchar(255)
);

-- --------------------------------------------------------

--
-- Table structure for table `LearningResources`
--

CREATE TABLE `LearningResources` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `LearningResources`
--

INSERT INTO `LearningResources` (`id`, `title`, `description`, `image`, `link`, `course_id`) VALUES
(1, 'Programming', 'Learn HTML, CSS, Java and PHP with clear examples.', 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3', 'https://www.w3schools.com/', 1),
(2, 'Study Materials', 'Find notes, books and revision guides.', 'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8', 'https://www.khanacademy.org/', 3),
(3, 'Online Learning', 'Improve your skills with online courses and tutorials.', 'https://images.unsplash.com/photo-1516321497487-e288fb19713f', 'https://www.coursera.org/', NULL),
(4, 'CSS Flexbox Guide', 'Layout pages using flexbox.', 'https://images.unsplash.com/photo-1555066931-4365d', 'https://css-tricks.com/snippets/css/a-guide-to-flexbox/', 1),
(5, 'Python Basics', 'Variables, loops and functions.', 'https://images.unsplash.com/photo-1461749280684-dc', 'https://docs.python.org/3/tutorial/', 2),
(6, 'SQL Tutorial', 'Practise SELECT, JOIN and GROUP BY.', 'https://images.unsplash.com/photo-1558494949-ef010', 'https://www.w3schools.com/sql/', 3),
(7, 'JavaScript Guide', 'Learn DOM and events.', 'https://images.unsplash.com/photo-1517694712202-14', 'https://developer.mozilla.org/en-US/docs/Learn/JavaScript', 4);

-- --------------------------------------------------------

--
-- Table structure for table `study_tips`
--

CREATE TABLE `study_tips` (
  `id` int(11) NOT NULL,
  `tip` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `study_tips`
--

INSERT INTO `study_tips` (`id`, `tip`) VALUES
(1, 'Make a daily plan.'),
(2, 'Take regular breaks.'),
(3, 'Practise what you learn.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`);

--
-- Indexes for table `LearningResources`
--
ALTER TABLE `LearningResources`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_resource_course` (`course_id`);

--
-- Indexes for table `study_tips`
--
ALTER TABLE `study_tips`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `LearningResources`
--
ALTER TABLE `LearningResources`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `study_tips`
--
ALTER TABLE `study_tips`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

-- --------------------------------------------------------

--
-- Structure for view `course_resources`
--
DROP TABLE IF EXISTS `course_resources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250110`@`localhost` SQL SECURITY DEFINER VIEW `course_resources`  AS SELECT `c`.`title` AS `course_title`, `c`.`level` AS `level`, `r`.`title` AS `resource_title`, `r`.`link` AS `link` FROM (`courses` `c` join `LearningResources` `r` on(`c`.`course_id` = `r`.`course_id`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `LearningResources`
--
ALTER TABLE `LearningResources`
  ADD CONSTRAINT `fk_resource_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_resources_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
