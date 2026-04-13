-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 13, 2026 at 06:18 AM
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
-- Database: `toeic_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `streak_tracker`
--

CREATE TABLE `streak_tracker` (
  `user_id` int(11) NOT NULL,
  `last_study_date` date DEFAULT NULL,
  `streak_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `streak_tracker`
--

INSERT INTO `streak_tracker` (`user_id`, `last_study_date`, `streak_count`) VALUES
(1, NULL, 0),
(2, '2026-04-13', 1),
(5, '2026-04-13', 1);

-- --------------------------------------------------------

--
-- Table structure for table `toeic_vocab`
--

CREATE TABLE `toeic_vocab` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `word` varchar(100) NOT NULL,
  `meaning` varchar(255) NOT NULL,
  `part_of_speech` varchar(50) DEFAULT NULL,
  `phonetics` varchar(100) DEFAULT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `example_sentence` text DEFAULT NULL,
  `topic` varchar(50) DEFAULT 'Chung',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `toeic_vocab`
--

INSERT INTO `toeic_vocab` (`id`, `user_id`, `word`, `meaning`, `part_of_speech`, `phonetics`, `image_url`, `example_sentence`, `topic`, `created_at`) VALUES
(1, 2, 'dog', 'chó', 'noun', '', 'https://imgs.search.brave.com/XgzeALTZDbWcO-A9uiETEoo-VXhpYvunCsMJAU8y6dM/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly9ob2Fu/Z2hhbW9iaWxlLmNv/bS90aW4tdHVjL3dw/LWNvbnRlbnQvdXBs/b2Fkcy8yMDI0LzA0/L2FuaC1jb24tY2hv/LTkuanBn', 'a dog is cute', 'Chung', '2026-04-12 16:51:27'),
(2, 5, 'happy', 'hạnh phúc', 'adj', '', 'https://imgs.search.brave.com/4p5z6_58_TYXmoLenHA6TRARUC4POiKrdL3OPlNjGkY/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly90b3Bh/bmguY29tL3dwLWNv/bnRlbnQvdXBsb2Fk/cy8yMDI0LzAxL0hp/bmgtYW5oLW9uZy1i/YS1oYW5oLXBodWMt/MTAuanBn', 'i\'m happy to be here with you', 'Chung', '2026-04-13 02:27:45'),
(3, 5, 'bird', 'chim', 'n', '/bɜd/', NULL, NULL, 'Chung', '2026-04-13 03:23:57'),
(4, 5, 'fish', 'cá', 'n', '/fɪʃ/', 'https://imgs.search.brave.com/ZwW-ZMmDvGp2dBlA17drEbFjdi8gntiI4azo55cePJw/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly90ZXBi/YWMuY29tL3VwbG9h/ZC9uZXdzL2dlX2lt/YWdlLzIwMjUvMDUv/SCVDMyVBQ25oMSgx/KV8xNzQ4NzAwNzE5/LmpwZw', 'the fish is delicous', 'Chung', '2026-04-13 03:27:08'),
(5, 2, 'happy', 'hạnh phúc', 'n', '/ˈhæpiː/', 'https://imgs.search.brave.com/4p5z6_58_TYXmoLenHA6TRARUC4POiKrdL3OPlNjGkY/rs:fit:500:0:1:0/g:ce/aHR0cHM6Ly90b3Bh/bmguY29tL3dwLWNv/bnRlbnQvdXBsb2Fk/cy8yMDI0LzAxL0hp/bmgtYW5oLW9uZy1i/YS1oYW5oLXBodWMt/MTAuanBn', 'i\'m happy to be here to you', 'Chung', '2026-04-13 03:39:07');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$tZbeUfB3m7U9m3O9rY9SDeoH3S6S4Kj8NfGvL.8O5y/QxG.5C.Z2S', 'admin', '2026-04-12 16:36:40'),
(2, 'phucadmin', '$2y$10$myTHKIBML81Vv1tYPmPbZOPaJ1JYLZC65uEGJ9aweKfSX9nTlFJt6', 'admin', '2026-04-12 16:40:17'),
(4, 'duy', '$2y$10$j4fitCqm/Fn26j05XdLNauwK4/.qrDHlcvwva6r9hMepD2ZfSvJYK', 'user', '2026-04-12 16:52:29'),
(5, 'phuc', '$2y$10$Wiu.TeNcFtNULyK6lhNscO//vvrNZwdXWkg8JrwEWtfaAVWBmYKR.', 'user', '2026-04-13 02:26:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `streak_tracker`
--
ALTER TABLE `streak_tracker`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `toeic_vocab`
--
ALTER TABLE `toeic_vocab`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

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
-- AUTO_INCREMENT for table `toeic_vocab`
--
ALTER TABLE `toeic_vocab`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `streak_tracker`
--
ALTER TABLE `streak_tracker`
  ADD CONSTRAINT `streak_tracker_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `toeic_vocab`
--
ALTER TABLE `toeic_vocab`
  ADD CONSTRAINT `toeic_vocab_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
