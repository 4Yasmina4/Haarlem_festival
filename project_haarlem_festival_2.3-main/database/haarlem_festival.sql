-- phpMyAdmin SQL Dump
-- version 5.1.1deb5ubuntu1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 06, 2026 at 09:31 PM
-- Server version: 8.0.45-0ubuntu0.22.04.1
-- PHP Version: 8.1.2-1ubuntu2.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `haarlem_festival`
--

-- --------------------------------------------------------

--
-- Table structure for table `ActEpisode`
--

CREATE TABLE `ActEpisode` (
  `act_episode_id` int NOT NULL,
  `act_id` int NOT NULL,
  `title` varchar(90) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `theme` varchar(255) NOT NULL,
  `description` text,
  `episode_number` varchar(10) DEFAULT NULL,
  `episode_title` varchar(100) DEFAULT NULL,
  `episode_image_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ActEpisode`
--

INSERT INTO `ActEpisode` (`act_episode_id`, `act_id`, `title`, `theme`, `description`, `episode_number`, `episode_title`, `episode_image_url`) VALUES
(1, 2, 'The struggle to let go', 'Relationship • Dependency', 'Attachment brings comfort, but holding on too tightly can create anxiety and dependency. Learning to let go makes room for healthier, more trusting connections.', '22', 'Attachment Issues', '/assets/images/stories/flip-thinking/let-it-go.png'),
(2, 2, 'The fear of failure', 'Fear • Growth', 'Fear of failure can stop people from taking risks and embracing opportunities. Facing it shows that fear is part of growth, not the end of it.', '19', 'I don’t know what I want', '/assets/images/stories/flip-thinking/failure.png'),
(3, 2, 'The Voice of Self‑Doubt', 'Insecurity • Self‑worth', 'Even when life looks successful, self‑doubt can whisper that it’s never enough. This episode explores how disbelief in compliments and achievements shapes our sense of worth.', '6', 'Not Enough', '/assets/images/stories/flip-thinking/self-doubt.png'),
(5, 11, 'The History of the Ten Boom Family', 'Theme: Courage • Resistance • Legacy', 'During WWII, the Ten Boom family risked everything to help others. Their story shows how ordinary lives became extraordinary through quiet acts of resistance.', NULL, NULL, '/assets/images/stories/ten-boom/family-picture.png');

-- --------------------------------------------------------

--
-- Table structure for table `ActImage`
--

CREATE TABLE `ActImage` (
  `act_image_id` int NOT NULL,
  `act_id` int NOT NULL,
  `image_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ActImage`
--

INSERT INTO `ActImage` (`act_image_id`, `act_id`, `image_url`) VALUES
(1, 2, '/assets/images/stories/flip-thinking/podcast-episode.png'),
(2, 2, '/assets/images/stories/flip-thinking/cover.png'),
(3, 2, '/assets/images/stories/flip-thinking/berthold-gunster.png'),
(4, 11, '/assets/images/stories/cards/ten-boom-family.png'),
(5, 11, '/assets/images/stories/ten-boom/corrie.png'),
(6, 11, '/assets/images/stories/ten-boom/museum.png');

-- --------------------------------------------------------

--
-- Table structure for table `Acts`
--

CREATE TABLE `Acts` (
  `act_id` int NOT NULL,
  `sessionId` int NOT NULL,
  `language` varchar(10) NOT NULL,
  `age_category` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `Acts`
--

INSERT INTO `Acts` (`act_id`, `sessionId`, `language`, `age_category`) VALUES
(1, 43, 'Dutch', '4+'),
(2, 44, 'Dutch', '16+'),
(3, 45, 'English', '16+'),
(4, 46, 'Dutch', '10+'),
(5, 47, 'Dutch', '12+'),
(6, 48, 'Dutch', '16+'),
(7, 49, 'English', '16+'),
(8, 50, 'Dutch', '2-102'),
(9, 51, 'English', '2-102'),
(10, 52, 'Dutch', '12+'),
(11, 53, 'Dutch', '12+'),
(12, 54, 'English', '2-102'),
(13, 55, 'Dutch', '2-102'),
(14, 56, 'English', '12+'),
(15, 57, 'English', '12+');

-- --------------------------------------------------------

--
-- Table structure for table `Event`
--

CREATE TABLE `Event` (
  `eventId` int NOT NULL,
  `eventName` varchar(32) COLLATE utf8mb4_general_ci NOT NULL,
  `eventType` enum('JAZZ','DANCE','YUMMY','HISTORY','STORIES') COLLATE utf8mb4_general_ci NOT NULL,
  `ticketType` enum('JAZZ','DANCE','YUMMY','HISTORY','STORIES') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `price` decimal(10,0) DEFAULT NULL,
  `featuredImageUrl` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `dayPassPrice` decimal(10,0) DEFAULT NULL,
  `allAccessPrice` decimal(10,0) DEFAULT NULL,
  `eventInformationId` int DEFAULT NULL,
  `eventLocationMapUrl` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `eventDescription` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Event`
--

INSERT INTO `Event` (`eventId`, `eventName`, `eventType`, `ticketType`, `price`, `featuredImageUrl`, `dayPassPrice`, `allAccessPrice`, `eventInformationId`, `eventLocationMapUrl`, `eventDescription`) VALUES
(1, 'Haarlem Jazz', 'JAZZ', 'JAZZ', NULL, NULL, '35', '80', NULL, '/assets/images/home/locations/Jazz_locaties_kaart.jpg', '6 performances at Patronaat'),
(2, 'Haarlem Dance', 'DANCE', 'DANCE', NULL, NULL, '150', '250', NULL, '/assets/images/home/locations/Dance_locaties_kaart.jpg', 'Late-night club sessions with top DJs'),
(3, 'A Stroll Through History', 'HISTORY', 'HISTORY', '18', '/assets/images/history/landingpage/hero_image.jpg', NULL, NULL, 3, '/assets/images/home/locations/History_locaties_kaart.jpg', '3 guided tours from Bravo Church'),
(4, 'Stories in Haarlem', 'STORIES', 'STORIES', NULL, NULL, NULL, NULL, NULL, '/assets/images/home/locations/Stories_locaties_kaart.jpg', '4 storytelling sessions across Haarlem');

-- --------------------------------------------------------

--
-- Table structure for table `EventInformation`
--

CREATE TABLE `EventInformation` (
  `eventInformationId` int NOT NULL,
  `name` varchar(32) COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(1024) COLLATE utf8mb4_general_ci NOT NULL,
  `location` varchar(64) COLLATE utf8mb4_general_ci NOT NULL,
  `startDate` datetime NOT NULL,
  `endDate` datetime NOT NULL,
  `featuredImageUrl` varchar(256) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `EventLocation`
--

CREATE TABLE `EventLocation` (
  `event_location_id` int NOT NULL,
  `event_id` int NOT NULL,
  `event_location_name` varchar(100) NOT NULL,
  `event_address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `EventLocation`
--

INSERT INTO `EventLocation` (`event_location_id`, `event_id`, `event_location_name`, `event_address`) VALUES
(1, 1, 'Patronaat', 'Zijlsingel 2, 2013 DN Haarlem'),
(2, 2, 'Slachthuis', 'Rockplein 6, 2033 KK Haarlem'),
(3, 2, 'Caprera Openluchttheater', 'Hoge Duin en Daalseweg 2, 2061 AG Bloemendaal'),
(4, 2, 'Jopenkerk', 'Gedempte Voldersgracht 2, 2011 WD Haarlem'),
(5, 2, 'Lichtfabriek', 'Minckelersweg 2, 2031 EM Haarlem'),
(6, 2, 'Puncher Comedy Club', 'Grote Markt 10, 2011 ED Haarlem'),
(7, 2, 'XO the Club', 'Grote Markt 8, 2011 RD Haarlem'),
(8, 3, 'Church of St. Bavo', 'Grote Markt 22, 2011 RD Haarlem'),
(9, 4, 'Verhalenhuis Haarlem', 'van Egmondstraat 7, Haarlem-North'),
(10, 4, 'De Schuur', 'Lange Begijnestraat 9, 2011 HH Haarlem'),
(11, 4, 'Kweekcafe', 'Kleverlaan 9, 2023 JC Haarlem'),
(12, 4, 'Het Corrie ten Boomhuis', 'Barteljorisstraat 19, Haarlem'),
(13, 4, 'Theater Elswout', 'Elswoutslaan 24-a, 2051 AE Overveen');

-- --------------------------------------------------------

--
-- Table structure for table `Guide`
--

CREATE TABLE `Guide` (
  `guide_id` int NOT NULL,
  `guide_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `Guide`
--

INSERT INTO `Guide` (`guide_id`, `guide_name`) VALUES
(1, 'Frederic'),
(2, 'William'),
(3, 'Deirdre'),
(4, 'Lisa'),
(5, 'Jan-Willem'),
(6, 'Annet'),
(7, 'Kim'),
(8, 'Susan');

-- --------------------------------------------------------

--
-- Table structure for table `JazzActDetail`
--

CREATE TABLE `JazzActDetail` (
  `jazzActDetailId` int NOT NULL,
  `sessionId` int NOT NULL,
  `websiteLink` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `facebookLink` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `spotifyLink` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `JazzActDetail`
--

INSERT INTO `JazzActDetail` (`jazzActDetailId`, `sessionId`, `websiteLink`, `facebookLink`, `spotifyLink`) VALUES
(1, 1, 'https://www.thegumbokings.com/', 'https://www.facebook.com/thegumbokings', 'https://open.spotify.com/artist/1j0vpirnPJTpjYHRAInw3n'),
(2, 23, 'https://www.thegumbokings.com/', 'https://www.facebook.com/thegumbokings', 'https://open.spotify.com/artist/1j0vpirnPJTpjYHRAInw3n'),
(3, 13, 'https://garedunord.eu/', 'https://www.facebook.com/garedunord/?locale=nl_NL', 'https://open.spotify.com/artist/0fvpn2k7FymYHxEx5U5FpP'),
(4, 24, 'https://garedunord.eu/', 'https://www.facebook.com/garedunord/?locale=nl_NL', 'https://open.spotify.com/artist/0fvpn2k7FymYHxEx5U5FpP'),
(5, 15, NULL, 'https://www.facebook.com/soulsixmusicband/?locale=nl_NL', NULL),
(6, 17, NULL, 'https://www.facebook.com/Nordanians/', 'https://open.spotify.com/artist/3eM1PSMY7xmZyhUuTJmdA6'),
(7, 22, NULL, 'https://www.facebook.com/Nordanians/', 'https://open.spotify.com/artist/3eM1PSMY7xmZyhUuTJmdA6');

-- --------------------------------------------------------

--
-- Table structure for table `Monument`
--

CREATE TABLE `Monument` (
  `monument_id` int NOT NULL,
  `monument_number` int NOT NULL,
  `monument_name` varchar(100) NOT NULL,
  `monument_description` text NOT NULL,
  `monument_location` varchar(255) NOT NULL,
  `monument_image_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `Monument`
--

INSERT INTO `Monument` (`monument_id`, `monument_number`, `monument_name`, `monument_description`, `monument_location`, `monument_image_url`) VALUES
(1, 1, 'Church of St. Bavo', 'A monumental Gothic church known for its soaring interior and world-famous Müller organ. A landmark at the heart of Haarlem\'s history.', 'Grote Markt 22, 2011 RD Haarlem', '/assets/images/history/monuments/Church_of_St_Bavo.jpg'),
(2, 2, 'Main Square', 'Haarlem\'s central square, surrounded by historic buildings, cafés, and weekly markets. A vibrant meeting place full of local life.', 'Grote Markt, 2011 RD/RC Haarlem', '/assets/images/history/monuments/Main_Square.jpg'),
(3, 3, 'The Halls', 'A former meat hall transformed into a cultural center. Home to the Frans Hals Museum\'s modern exhibitions and creative events.', 'Grote Markt 16, 2011 RD Haarlem', '/assets/images/history/monuments/The_Halls.jpg'),
(4, 4, 'Proveniershof', 'A peaceful hidden courtyard dating back to the 17th century. A quiet escape with charming houses and lush greenery.', 'Grote Houtstraat 140-144, 2011 SV Haarlem', '/assets/images/history/monuments/Proveniers_Courtyard.jpg'),
(5, 5, 'Jopenkerk', 'A former church turned craft brewery. Enjoy Haarlem\'s famous Jopen beers in a unique, atmospheric setting.', 'Gedempte Voldersgracht 2, 2011 WD Haarlem', '/assets/images/history/monuments/Jopen_Church_Brewery.jpg'),
(6, 6, 'Walloon Church', 'A serene 14th-century church known for its intimate interior and beautiful acoustics. Still used for concerts and services.', 'Begijnhof 28-30, 2011 HE Haarlem', '/assets/images/history/monuments/Walloon_Church.jpg'),
(7, 7, 'Adriaan Windmill', 'A striking riverside windmill rebuilt in traditional style. Offers panoramic views and insights into Haarlem\'s milling history.', 'Papentorenvest 1A, 2011 AV Haarlem', '/assets/images/history/monuments/Adriaan_Windmill.jpg'),
(8, 8, 'Amsterdam Gate', 'The last remaining city gate of Haarlem, built in the 14th century. A photogenic reminder of the city\'s medieval defenses.', 'Amsterdamse Poort 3, 2011 BZ Haarlem', '/assets/images/history/monuments/Amsterdam_Gate.jpg'),
(9, 9, 'Bakenes Courtyard', 'Haarlem\'s oldest hofje, founded in 1395. A tranquil courtyard with historic charm and beautifully maintained gardens.', 'Wijde Appelaarsteeg 11a, 2011 HB Haarlem', '/assets/images/history/monuments/Bakenes_Courtyard.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `MonumentDetail`
--

CREATE TABLE `MonumentDetail` (
  `monument_detail_id` int NOT NULL,
  `monument_id` int NOT NULL,
  `hero_image_url` varchar(255) NOT NULL,
  `intro_title` varchar(255) NOT NULL,
  `intro_text` text NOT NULL,
  `detail_image_url` varchar(255) NOT NULL,
  `location_text` text NOT NULL,
  `opening_hours` varchar(255) NOT NULL,
  `accessibility` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `entry_info` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `map_description` text NOT NULL,
  `map_image_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `MonumentDetail`
--

INSERT INTO `MonumentDetail` (`monument_detail_id`, `monument_id`, `hero_image_url`, `intro_title`, `intro_text`, `detail_image_url`, `location_text`, `opening_hours`, `accessibility`, `entry_info`, `map_description`, `map_image_url`) VALUES
(1, 1, '/assets/images/history/st-bavochurch/hero-image.jpg', 'A Gothic landmark at the heart of Haarlem', 'Rising above the Grote Markt, the Church of St. Bavo is one of Haarlem’s most iconic monuments. Its soaring tower, magnificent interior, and world‑famous Müller organ make it a place where history, culture, and music come together.', '/assets/images/history/st-bavochurch/practical_info_section_image.jpg', 'The Church of St. Bavo is located on Haarlem’s central Grote Markt, surrounded by cafés, shops, and historic buildings. Its towering presence makes it easy to find — just follow the spire.', 'Tue–Sat 10:00–17:00, Sun 12:00–17:00', 'Free entry, donations welcome', 'Wheelchair accessible, guided tours available', 'This map shows the location of the Church of St. Bavo within Haarlem’s city center. Use it to orient yourself before visiting.', '/assets/images/history/st-bavochurch/location_map.jpg'),
(2, 4, '/assets/images/history/proveniershof/hero_image.png', 'A hidden courtyard in Haarlem', 'Tucked away behind the busy streets, the Proveniershof is one of Haarlem’s quiet courtyards.\r\nBuilt in the 18th century, it offered housing for single women and still remains a peaceful retreat today.', '/assets/images/history/proveniershof/practical_info_section_image.jpg', 'The Proveniershof sits just off Haarlem’s busy shopping streets, hidden behind a modest gateway. Its quiet gardens and historic houses make it easy to miss — unless you know where to look.', 'Open during daytime (roughly 09:00-17:00)', 'Partially accessible, may be difficult for wheelchairs', 'Free entry', 'This map shows the location of the Proveniershof within Haarlem’s city center.\r\nUse it to orient yourself before visiting.', '/assets/images/history/proveniershof/location_map.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `Orders`
--

CREATE TABLE `Orders` (
  `orderId` int NOT NULL,
  `totalPrice` decimal(10,2) NOT NULL,
  `orderDate` datetime NOT NULL,
  `paymentStatus` enum('Pending','Paid','Failed','Overdue') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Pending',
  `paymentMethod` enum('ideal','card','paypal') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'ideal',
  `paymentDeadline` datetime DEFAULT NULL,
  `paymentDate` datetime DEFAULT NULL,
  `invoiceNumber` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `invoiceDate` datetime DEFAULT NULL,
  `userId` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Orders`
--

INSERT INTO `Orders` (`orderId`, `totalPrice`, `orderDate`, `paymentStatus`, `paymentMethod`, `paymentDeadline`, `paymentDate`, `invoiceNumber`, `invoiceDate`, `userId`) VALUES
(1, '15.00', '2026-03-19 12:27:09', 'Paid', 'ideal', '2026-03-26 12:27:09', '2026-04-04 11:18:10', 'INV-TEST-001', '2026-03-19 12:27:09', 1),
(2, '10.00', '2026-03-27 18:57:29', 'Paid', 'ideal', '2026-03-27 18:57:29', '2026-03-27 18:57:29', 'INV-TEST-001', '2026-03-27 18:57:29', 10),
(14, '50.00', '2026-04-04 22:09:16', 'Pending', 'ideal', NULL, NULL, '', NULL, 2),
(15, '50.00', '2026-04-04 22:25:50', 'Pending', 'ideal', NULL, NULL, '', NULL, 2),
(16, '15.00', '2026-04-04 22:26:16', 'Paid', 'ideal', NULL, '2026-04-04 22:29:01', '', NULL, 2),
(17, '15.00', '2026-04-04 22:33:46', 'Pending', 'ideal', NULL, NULL, '', NULL, 2),
(18, '15.00', '2026-04-04 22:34:07', 'Paid', 'ideal', NULL, '2026-04-04 22:34:48', '', NULL, 2),
(19, '35.00', '2026-04-05 22:57:34', 'Pending', 'ideal', NULL, NULL, '', NULL, 2),
(20, '15.00', '2026-04-06 14:25:33', 'Paid', 'ideal', NULL, '2026-04-06 14:26:21', '', NULL, 13),
(21, '80.00', '2026-04-06 17:52:55', 'Pending', 'ideal', NULL, NULL, '', NULL, 2),
(22, '80.00', '2026-04-06 17:53:02', 'Pending', 'ideal', NULL, NULL, '', NULL, 2),
(23, '80.00', '2026-04-06 17:53:07', 'Pending', 'ideal', NULL, NULL, '', NULL, 2),
(24, '80.00', '2026-04-06 17:53:14', 'Paid', 'ideal', NULL, '2026-04-06 17:53:46', '', NULL, 2),
(25, '15.00', '2026-04-06 20:25:46', 'Pending', 'ideal', NULL, NULL, '', NULL, 2),
(26, '15.00', '2026-04-06 20:25:55', 'Pending', 'ideal', NULL, NULL, '', NULL, 2),
(27, '15.00', '2026-04-06 20:26:06', 'Pending', 'ideal', NULL, NULL, '', NULL, 2),
(28, '15.00', '2026-04-06 21:25:51', 'Paid', 'ideal', NULL, '2026-04-06 21:26:14', '', NULL, 2);

-- --------------------------------------------------------

--
-- Table structure for table `ProgramSlot`
--

CREATE TABLE `ProgramSlot` (
  `program_slot_id` int NOT NULL,
  `event_id` int NOT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time DEFAULT NULL,
  `description` text NOT NULL,
  `label` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ProgramSlot`
--

INSERT INTO `ProgramSlot` (`program_slot_id`, `event_id`, `date`, `start_time`, `end_time`, `description`, `label`) VALUES
(1, 1, '2025-07-24', '18:00:00', '19:00:00', '6 performances at Patronaat', 'Haarlem Jazz'),
(2, 1, '2025-07-24', '19:30:00', '20:30:00', '6 performances at Patronaat', 'Haarlem Jazz'),
(3, 1, '2025-07-24', '21:00:00', '22:00:00', '6 performances at Patronaat', 'Haarlem Jazz'),
(4, 1, '2025-07-25', '18:00:00', '19:00:00', '6 performances at Patronaat', 'Haarlem Jazz'),
(5, 1, '2025-07-25', '19:30:00', '20:30:00', '6 performances at Patronaat', 'Haarlem Jazz'),
(6, 1, '2025-07-25', '21:00:00', '22:00:00', '6 performances at Patronaat', 'Haarlem Jazz'),
(7, 1, '2025-07-26', '18:00:00', '19:00:00', '6 performances at Patronaat', 'Haarlem Jazz'),
(8, 1, '2025-07-26', '19:30:00', '20:30:00', '6 performances at Patronaat', 'Haarlem Jazz'),
(9, 1, '2025-07-26', '21:00:00', '22:00:00', '6 performances at Patronaat', 'Haarlem Jazz'),
(10, 1, '2025-07-27', '15:00:00', '21:00:00', '6 performances at Patronaat', 'Haarlem Jazz'),
(11, 2, '2025-07-25', '20:00:00', NULL, 'Late-night club sessions with top DJs', 'DANCE!'),
(12, 2, '2025-07-25', '22:00:00', NULL, 'Late-night club sessions with top DJs', 'DANCE!'),
(13, 2, '2025-07-25', '23:00:00', NULL, 'Late-night club sessions with top DJs', 'DANCE!'),
(14, 2, '2025-07-26', '14:00:00', NULL, 'Late-night club sessions with top DJs', 'DANCE!'),
(15, 2, '2025-07-26', '21:00:00', NULL, 'Late-night club sessions with top DJs', 'DANCE!'),
(16, 2, '2025-07-26', '22:00:00', NULL, 'Late-night club sessions with top DJs', 'DANCE!'),
(17, 2, '2025-07-26', '23:00:00', NULL, 'Late-night club sessions with top DJs', 'DANCE!'),
(18, 2, '2025-07-27', '14:00:00', NULL, 'Late-night club sessions with top DJs', 'DANCE!'),
(19, 2, '2025-07-27', '18:00:00', NULL, 'Late-night club sessions with top DJs', 'DANCE!'),
(20, 2, '2025-07-27', '19:00:00', NULL, 'Late-night club sessions with top DJs', 'DANCE!'),
(21, 2, '2025-07-27', '21:00:00', NULL, 'Late-night club sessions with top DJs', 'DANCE!'),
(22, 3, '2025-07-24', '10:00:00', NULL, '3 guided tours from Bravo Church', 'History'),
(23, 3, '2025-07-24', '13:00:00', NULL, '3 guided tours from Bravo Church', 'History'),
(24, 3, '2025-07-24', '16:00:00', NULL, '3 guided tours from Bravo Church', 'History'),
(25, 3, '2025-07-25', '10:00:00', NULL, '3 guided tours from Bravo Church', 'History'),
(26, 3, '2025-07-25', '13:00:00', NULL, '3 guided tours from Bravo Church', 'History'),
(27, 3, '2025-07-25', '16:00:00', NULL, '3 guided tours from Bravo Church', 'History'),
(28, 3, '2025-07-26', '10:00:00', NULL, '3 guided tours from Bravo Church', 'History'),
(29, 3, '2025-07-26', '13:00:00', NULL, '3 guided tours from Bravo Church', 'History'),
(30, 3, '2025-07-26', '16:00:00', NULL, '3 guided tours from Bravo Church', 'History'),
(31, 3, '2025-07-27', '10:00:00', NULL, '3 guided tours from Bravo Church', 'History'),
(32, 3, '2025-07-27', '13:00:00', NULL, '3 guided tours from Bravo Church', 'History'),
(33, 3, '2025-07-27', '16:00:00', NULL, '3 guided tours from Bravo Church', 'History'),
(34, 4, '2025-07-24', '16:00:00', '17:00:00', '3 storytelling sessions across Haarlem', 'Stories'),
(35, 4, '2025-07-24', '19:00:00', '20:15:00', '3 storytelling sessions across Haarlem', 'Stories'),
(36, 4, '2025-07-24', '20:30:00', '21:45:00', '3 storytelling sessions across Haarlem', 'Stories'),
(37, 4, '2025-07-25', '16:00:00', '17:00:00', '3 storytelling sessions across Haarlem', 'Stories'),
(38, 4, '2025-07-25', '19:00:00', '20:15:00', '3 storytelling sessions across Haarlem', 'Stories'),
(39, 4, '2025-07-25', '19:00:00', '20:30:00', '3 storytelling sessions across Haarlem', 'Stories'),
(40, 4, '2025-07-25', '20:30:00', '21:45:00', '3 storytelling sessions across Haarlem', 'Stories'),
(41, 4, '2025-07-26', '10:00:00', '11:00:00', '3 storytelling sessions across Haarlem', 'Stories'),
(42, 4, '2025-07-26', '13:00:00', '14:30:00', '3 storytelling sessions across Haarlem', 'Stories'),
(43, 4, '2025-07-26', '14:00:00', '15:15:00', '3 storytelling sessions across Haarlem', 'Stories'),
(44, 4, '2025-07-26', '15:00:00', '16:00:00', '3 storytelling sessions across Haarlem', 'Stories'),
(45, 4, '2025-07-27', '10:00:00', '11:00:00', '3 storytelling sessions across Haarlem', 'Stories'),
(46, 4, '2025-07-27', '13:00:00', '14:30:00', '3 storytelling sessions across Haarlem', 'Stories'),
(47, 4, '2025-07-27', '15:00:00', '16:00:00', '3 storytelling sessions across Haarlem', 'Stories'),
(48, 4, '2025-07-27', '16:00:00', '17:30:00', '3 storytelling sessions across Haarlem', 'Stories');

-- --------------------------------------------------------

--
-- Table structure for table `Session`
--

CREATE TABLE `Session` (
  `sessionId` int NOT NULL,
  `sessionName` varchar(65) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(1024) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `startTime` datetime NOT NULL,
  `endTime` datetime NOT NULL,
  `location` varchar(64) COLLATE utf8mb4_general_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `capacity` int DEFAULT NULL,
  `eventId` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Session`
--

INSERT INTO `Session` (`sessionId`, `sessionName`, `description`, `startTime`, `endTime`, `location`, `price`, `capacity`, `eventId`) VALUES
(1, 'Gumbo Kings', 'Meet Gumbo Kings: a five-headed alligator crawlin’ straight out of the Dutch  swamps.   Ever since Gumbo Kings started out they’ve been touring relentlessly,  from bars to the biggest festivals.  Their first self-titled record was critically acclaimed in their homebase of the Netherlands, and led to a growing and loyal fanbase.  In their sound you can hear their love for  the likes of Tha Black Keys and Black Pumas. On top of that the boys come up with their very own  modern take on Soul and Rhythm \'n Blues. They\'re not affraid to throw  some 70s Soul-Funk, 80s drum computers, synth soundscapes and fuzzy  guitar in the mix too. And then there\'s that Swamp-Rock sound from the  Blues harmonica.', '2026-07-23 18:00:00', '2026-07-23 19:00:00', 'Main Hall, Patronaat', '15.00', 300, 1),
(2, 'Evolve', NULL, '2026-07-23 19:30:00', '2026-07-23 20:30:00', 'Main Hall, Patronaat', '15.00', 300, 1),
(3, 'Ntjam Rosie', NULL, '2026-07-23 21:00:00', '2026-07-23 22:00:00', 'Main Hall, Patronaat', '15.00', 300, 1),
(4, 'Wicked Jazz Sounds', NULL, '2026-07-23 18:00:00', '2026-07-23 19:00:00', 'Second Hall, Patronaat', '10.00', 200, 1),
(5, 'Wouter Hamel', NULL, '2026-07-23 19:30:00', '2026-07-23 20:30:00', 'Second Hall, Patronaat', '10.00', 200, 1),
(6, 'Jonna Frazer', NULL, '2026-07-23 21:00:00', '2026-07-23 22:00:00', 'Second Hall, Patronaat', '10.00', 200, 1),
(7, 'Karsu', NULL, '2026-07-24 18:00:00', '2026-07-24 19:00:00', 'Main Hall, Patronaat', '15.00', 300, 1),
(8, 'Uncle Sue', NULL, '2026-07-24 19:30:00', '2026-07-24 20:30:00', 'Main Hall, Patronaat', '15.00', 300, 1),
(9, 'Chris Allen', NULL, '2026-07-24 21:00:00', '2026-07-24 22:00:00', 'Main Hall, Patronaat', '15.00', 300, 1),
(10, 'Myles Sanko', NULL, '2026-07-24 18:00:00', '2026-07-24 19:00:00', 'Second Hall, Patronaat', '10.00', 200, 1),
(11, 'Isle Huizinga', NULL, '2026-07-24 19:30:00', '2026-07-24 20:30:00', 'Second Hall, Patronaat', '10.00', 200, 1),
(12, 'Eric Vloeimans en Hotspot', NULL, '2026-07-24 21:00:00', '2026-07-24 22:00:00', 'Second Hall, Patronaat', '10.00', 200, 1),
(13, 'Gare du Nord', 'Dutch/Belgian group Gare du Nord was formed in 2001 by Ferdy Lancee and Barend Fransen. Signed to Play It Again Sam, the lounge-oriented style synthesists released several albums during  their first few years, beginning with 2002\'s In Search of Excellolounge  and concluding with Sex \'n\' Jazz. They aligned with Blue Note, beginning with 2007\'s Jazz in the City, which was heavy on interpretations of the label\'s \'60s and \'70s output Duke Pearson(from \'s \"The Phantom\" to Ronni Foster\'s \"Mystic Brew\"). The same year, Italian singer Dorona Alberti (KMFDM) was added to the lineup and featured prominently. In 2001, Gare du Nord established a performing version of the group, fronted by Alberti,  while a studio-based entity remained driven by Lancee and Fransen. The Blue Note association resulted in additional releases such as 2011\'s Lilywhite Soul and 2012\'s live release Lifesexy.', '2026-07-25 18:00:00', '2026-07-25 19:00:00', 'Main Hall, Patronaat', '15.00', 300, 1),
(14, 'Rilan & The Bombardiers', NULL, '2026-07-25 19:30:00', '2026-07-25 20:30:00', 'Main Hall, Patronaat', '15.00', 300, 1),
(15, 'Soul Six', 'Soul Six is a Dutch soulband from Haarlem, lead by Erwin Benjamins.', '2026-07-25 21:00:00', '2026-07-25 22:00:00', 'Main Hall, Patronaat', '15.00', 300, 1),
(16, 'Han Bennink', NULL, '2026-07-25 18:00:00', '2026-07-25 19:00:00', 'Third Hall, Patronaat', '10.00', 150, 1),
(17, 'The Nordanians', 'When The Nordanians (Oene van Geel, Mark Tuinstra and Niti Ranjan  Biswas) played together for the first time there where immediately  fireworks, roaring u-turns and cinematic tearjerkers. Then they started  writing songs together based on traditional ragas, smashing funk and  delicate chamber music. The first The Nordanians release in 2011,  entitled Tabla Rasa, got some great reviews. According to Dutch  newspaper Volkskrant: “A three-headed monster with the lightness of a  ballerina”, and according to All About Jazz “The Nordanians made clear  that serious music could also be fun”. In the meanwhile they toured the Middle East (Cairo, Beirut and Amman), India and Taiwan, and showcased at WOMEX 2015 as well.', '2026-07-25 19:30:00', '2026-07-25 20:30:00', 'Third Hall, Patronaat', '10.00', 150, 1),
(18, 'Lilith Merlot', NULL, '2026-07-25 21:00:00', '2026-03-01 22:00:00', 'Third Hall, Patronaat', '10.00', 150, 1),
(19, 'Ruis Soundsystem', NULL, '2026-07-26 15:00:00', '2026-07-26 16:00:00', 'Grote Markt', '0.00', NULL, 1),
(20, 'Wicked Jazz Sounds', NULL, '2026-07-26 16:00:00', '2026-07-26 17:00:00', 'Grote Markt', '0.00', NULL, 1),
(21, 'Evolve', NULL, '2026-07-26 17:00:00', '2026-07-26 18:00:00', 'Grote Markt', '0.00', NULL, 1),
(22, 'The Nordanians', 'When The Nordanians (Oene van Geel, Mark Tuinstra and Niti Ranjan  Biswas) played together for the first time there where immediately  fireworks, roaring u-turns and cinematic tearjerkers. Then they started  writing songs together based on traditional ragas, smashing funk and  delicate chamber music. The first The Nordanians release in 2011,  entitled Tabla Rasa, got some great reviews. According to Dutch  newspaper Volkskrant: “A three-headed monster with the lightness of a  ballerina”, and according to All About Jazz “The Nordanians made clear  that serious music could also be fun”. In the meanwhile they toured the Middle East (Cairo, Beirut and Amman), India and Taiwan, and showcased at WOMEX 2015 as well.', '2026-07-26 18:00:00', '2026-07-26 19:00:00', 'Grote Markt', '0.00', NULL, 1),
(23, 'Gumbo Kings', 'Meet Gumbo Kings: a five-headed alligator crawlin’ straight out of the Dutch  swamps.   Ever since Gumbo Kings started out they’ve been touring relentlessly,  from bars to the biggest festivals.  Their first self-titled record was critically acclaimed in their homebase of the Netherlands, and led to a growing and loyal fanbase.  In their sound you can hear their love for  the likes of Tha Black Keys and Black Pumas. On top of that the boys come up with their very own  modern take on Soul and Rhythm \'n Blues. They\'re not affraid to throw  some 70s Soul-Funk, 80s drum computers, synth soundscapes and fuzzy  guitar in the mix too. And then there\'s that Swamp-Rock sound from the  Blues harmonica.', '2026-07-26 19:00:00', '2026-07-26 20:00:00', 'Grote Markt', '0.00', NULL, 1),
(24, 'Gare du Nord', 'Dutch/Belgian group Gare du Nord was formed in 2001 by Ferdy Lancee and Barend Fransen. Signed to Play It Again Sam, the lounge-oriented style synthesists released several albums during  their first few years, beginning with 2002\'s In Search of Excellolounge  and concluding with Sex \'n\' Jazz. They aligned with Blue Note, beginning with 2007\'s Jazz in the City, which was heavy on interpretations of the label\'s \'60s and \'70s output Duke Pearson(from \'s \"The Phantom\" to Ronni Foster\'s \"Mystic Brew\"). The same year, Italian singer Dorona Alberti (KMFDM) was added to the lineup and featured prominently. In 2001, Gare du Nord established a performing version of the group, fronted by Alberti,  while a studio-based entity remained driven by Lancee and Fransen. The Blue Note association resulted in additional releases such as 2011\'s Lilywhite Soul and 2012\'s live release Lifesexy.', '2026-07-26 20:00:00', '2026-03-01 21:00:00', 'Grote Markt', '0.00', NULL, 1),
(43, 'Winnie the Pooh (4+)', 'Winnie the Pooh is waiting in Haarlem! Join us for a heartwarming story hour full of imagination and honey-sweet fun.', '2025-07-24 16:00:00', '2025-07-24 17:00:00', 'Verhalenhuis Haarlem', '6.00', NULL, 4),
(44, 'Flip Thinking Podcast', 'A live podcast recording where everyday dilemmas are flipped into surprising opportunities with humor, insight, and audience interaction.', '2025-07-24 19:00:00', '2025-07-24 20:15:00', 'De Schuur', '12.50', NULL, 4),
(45, 'The story of Buurderij Haarlem', 'Local growers and neighbours share food and stories.\r\nFood brings the Buurderij Haarlem community together.', '2025-07-24 20:30:00', '2025-07-24 21:45:00', 'Kweekcafé', '10.00', NULL, 4),
(46, 'Corrie for children', 'Discover courage and kindness through the eyes of Corrie ten Boom. This special session retells her life in a way children can understand', '2025-07-25 16:00:00', '2025-07-25 17:00:00', 'Corrie ten Boom huis', '6.00', NULL, 4),
(47, 'Winners of storytelling competition', 'Meet the winners and hear the stories that captured our hearts.', '2025-07-25 19:00:00', '2025-07-25 20:30:00', 'Verhalenhuis Haarlem', '12.50', NULL, 4),
(48, 'The Story of the Oesterzwammerij', 'The Story of the Oesterzwammerij shares a tale of sustainability and creativity, turning coffee grounds into delicious oyster mushrooms.', '2025-07-25 19:00:00', '2025-07-25 20:15:00', 'Kweekcafé', '10.00', NULL, 4),
(49, 'Flip Thinking Podcast', 'A live podcast recording where everyday dilemmas are flipped into surprising opportunities with humor, insight, and audience interaction.', '2025-07-25 20:30:00', '2025-07-25 21:45:00', 'De Schuur', '12.50', NULL, 4),
(50, 'Mister Anansi', 'Meet Mister Anansi, the clever spider from Caribbean folklore. A playful storytelling session in English for the whole family.', '2025-07-26 10:00:00', '2025-07-26 11:00:00', 'Theater Elswout', '10.00', NULL, 4),
(51, 'Mister Anansi', 'Meet Mister Anansi, the clever spider from Caribbean folklore. A playful storytelling session in English for the whole family.', '2025-07-26 15:00:00', '2025-07-26 16:00:00', 'Theater Elswout', '10.00', NULL, 4),
(52, 'Podcastlast Haarlem Special', 'A live podcast recording that brings local voices to the stage. This special edition invites audiences to listen, reflect, and connect with stories that matter.', '2025-07-26 14:00:00', '2025-07-26 15:15:00', 'De Schuur', '12.50', NULL, 4),
(53, 'The history of the Ten Boom Family', 'Step inside the Ten Boom house and hear the moving story of a family who sheltered Jewish refugees during WWII.', '2025-07-26 13:00:00', '2025-07-26 14:30:00', 'Corrie ten boom huis', '10.00', NULL, 4),
(54, 'Mister Anansi', 'Meet Mister Anansi, the clever spider from Caribbean folklore. A playful storytelling session in English for the whole family.', '2025-07-27 10:00:00', '2025-07-27 11:00:00', 'Theater Elswout', '10.00', NULL, 4),
(55, 'Mister Anansi', 'Meet Mister Anansi, the clever spider from Caribbean folklore. A playful storytelling session in English for the whole family.', '2025-07-27 15:00:00', '2025-07-27 16:00:00', 'Theater Elswout', '10.00', NULL, 4),
(56, 'The history of the Ten Boom Family', 'Step inside the Ten Boom house and hear the moving story of a family who sheltered Jewish refugees during WWII.', '2025-07-27 13:00:00', '2025-07-27 14:30:00', 'Corrie ten Boom huis', '10.00', NULL, 4),
(57, 'Winners of storytelling competition', 'Meet the winners and hear the stories that captured our hearts.', '2025-07-27 16:00:00', '2025-07-27 17:30:00', 'Verhalenhuis Haarlem', '12.50', NULL, 4),
(58, 'Thursday access pass', 'All-access pass', '2026-07-23 18:00:00', '2026-07-23 22:00:00', 'Patronaat', '35.00', NULL, 1),
(59, 'Friday access pass', 'All-access pass', '2026-07-24 18:00:00', '2026-07-24 22:00:00', 'Patronaat', '35.00', NULL, 1),
(60, 'Saturday access pass', 'All-access pass', '2026-07-25 18:00:00', '2026-07-25 22:00:00', 'Patronaat', '35.00', NULL, 1),
(61, 'Weekend access pass', 'All-access pass', '2026-07-23 18:00:00', '2026-07-25 22:00:00', 'Patronaat', '80.00', NULL, 1),
(62, 'City Walk NL - 23 Jul 10:00', 'Guided city walk in Dutch', '2026-07-23 10:00:00', '2026-07-23 12:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(63, 'City Walk EN - 23 Jul 10:00', 'Guided city walk in English', '2026-07-23 10:00:00', '2026-07-23 12:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(64, 'City Walk CN - 23 Jul 10:00', 'Guided city walk in Chinese', '2026-07-23 10:00:00', '2026-07-23 12:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(65, 'City Walk NL - 23 Jul 13:00', 'Guided city walk in Dutch', '2026-07-23 13:00:00', '2026-07-23 15:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(66, 'City Walk EN - 23 Jul 13:00', 'Guided city walk in English', '2026-07-23 13:00:00', '2026-07-23 15:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(67, 'City Walk CN - 23 Jul 13:00', 'Guided city walk in Chinese', '2026-07-23 13:00:00', '2026-07-23 15:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(68, 'City Walk NL - 23 Jul 16:00', 'Guided city walk in Dutch', '2026-07-23 16:00:00', '2026-07-23 18:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(69, 'City Walk EN - 23 Jul 16:00', 'Guided city walk in English', '2026-07-23 16:00:00', '2026-07-23 18:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(70, 'City Walk CN - 23 Jul 16:00', 'Guided city walk in Chinese', '2026-07-23 16:00:00', '2026-07-23 18:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(71, 'City Walk NL - 24 Jul 10:00', 'Guided city walk in Dutch', '2026-07-24 10:00:00', '2026-07-24 12:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(72, 'City Walk EN - 24 Jul 10:00', 'Guided city walk in English', '2026-07-24 10:00:00', '2026-07-24 12:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(73, 'City Walk CN - 24 Jul 10:00', 'Guided city walk in Chinese', '2026-07-24 10:00:00', '2026-07-24 12:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(74, 'City Walk NL - 24 Jul 13:00', 'Guided city walk in Dutch', '2026-07-24 13:00:00', '2026-07-24 15:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(75, 'City Walk EN - 24 Jul 13:00', 'Guided city walk in English', '2026-07-24 13:00:00', '2026-07-24 15:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(76, 'City Walk CN - 24 Jul 13:00', 'Guided city walk in Chinese', '2026-07-24 13:00:00', '2026-07-24 15:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(77, 'City Walk NL - 24 Jul 16:00', 'Guided city walk in Dutch', '2026-07-24 16:00:00', '2026-07-24 18:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(78, 'City Walk EN - 24 Jul 16:00', 'Guided city walk in English', '2026-07-24 16:00:00', '2026-07-24 18:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(79, 'City Walk CN - 24 Jul 16:00', 'Guided city walk in Chinese', '2026-07-24 16:00:00', '2026-07-24 18:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(80, 'City Walk NL - 25 Jul 10:00', 'Guided city walk in Dutch', '2026-07-25 10:00:00', '2026-07-25 12:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(81, 'City Walk EN - 25 Jul 10:00', 'Guided city walk in English', '2026-07-25 10:00:00', '2026-07-25 12:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(82, 'City Walk CN - 25 Jul 10:00', 'Guided city walk in Chinese', '2026-07-25 10:00:00', '2026-07-25 12:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(83, 'City Walk NL - 25 Jul 13:00', 'Guided city walk in Dutch', '2026-07-25 13:00:00', '2026-07-25 15:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(84, 'City Walk EN - 25 Jul 13:00', 'Guided city walk in English', '2026-07-25 13:00:00', '2026-07-25 15:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(85, 'City Walk CN - 25 Jul 13:00', 'Guided city walk in Chinese', '2026-07-25 13:00:00', '2026-07-25 15:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(86, 'City Walk NL - 25 Jul 16:00', 'Guided city walk in Dutch', '2026-07-25 16:00:00', '2026-07-25 18:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(87, 'City Walk EN - 25 Jul 16:00', 'Guided city walk in English', '2026-07-25 16:00:00', '2026-07-25 18:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(88, 'City Walk CN - 25 Jul 16:00', 'Guided city walk in Chinese', '2026-07-25 16:00:00', '2026-07-25 18:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(89, 'City Walk NL - 26 Jul 10:00', 'Guided city walk in Dutch', '2026-07-26 10:00:00', '2026-07-26 12:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(90, 'City Walk EN - 26 Jul 10:00', 'Guided city walk in English', '2026-07-26 10:00:00', '2026-07-26 12:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(91, 'City Walk CN - 26 Jul 10:00', 'Guided city walk in Chinese', '2026-07-26 10:00:00', '2026-07-26 12:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(92, 'City Walk NL - 26 Jul 13:00', 'Guided city walk in Dutch', '2026-07-26 13:00:00', '2026-07-26 15:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(93, 'City Walk EN - 26 Jul 13:00', 'Guided city walk in English', '2026-07-26 13:00:00', '2026-07-26 15:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(94, 'City Walk CN - 26 Jul 13:00', 'Guided city walk in Chinese', '2026-07-26 13:00:00', '2026-07-26 15:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(95, 'City Walk NL - 26 Jul 16:00', 'Guided city walk in Dutch', '2026-07-26 16:00:00', '2026-07-26 18:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(96, 'City Walk EN - 26 Jul 16:00', 'Guided city walk in English', '2026-07-26 16:00:00', '2026-07-26 18:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(97, 'City Walk CN - 26 Jul 16:00', 'Guided city walk in Chinese', '2026-07-26 16:00:00', '2026-07-26 18:30:00', 'Church of St. Bavo, Grote Markt 22', '17.50', 12, 3),
(98, 'Nicky Romero', NULL, '2026-07-24 20:00:00', '2026-07-25 02:00:00', 'Lichtfabriek', '75.00', 1500, 2),
(99, 'Afrojack', NULL, '2026-07-24 20:00:00', '2026-07-25 02:00:00', 'Lichtfabriek', '75.00', 1500, 2),
(100, 'Tiesto', NULL, '2026-07-24 22:00:00', '2026-07-24 23:30:00', 'Slachthuis', '60.00', 200, 2),
(101, 'Hardwell', 'Hardwell is a world-renowned Dutch DJ and music producer, widely recognized for his high-energy performances and impactful festival anthems. A two-time DJ Mag World No. 1, he has headlined the world’s biggest stages and founded the influential Revealed Recordings label, playing a key role in shaping and evolving the global electronic dance music scene.', '2026-07-24 23:00:00', '2026-07-25 00:30:00', 'Jopenkerk', '60.00', 300, 2),
(102, 'Armin van Buuren', 'Armin van Buuren is a legendary Dutch DJ and producer, widely regarded as one of the most influential figures in trance music. A five-time DJ Mag World No. 1, he is known for his emotional, uplifting sound, long-running radio show A State of Trance, and his lasting impact on the global electronic music scene.', '2026-07-24 22:00:00', '2026-07-24 23:30:00', 'XO the Club', '60.00', 200, 2),
(103, 'Martin Garrix', 'Martin Garrix is a world-famous Dutch DJ and music producer, known for his energetic sound and global hit records. Rising to fame at a young age, he has headlined the world’s biggest festivals, collaborated with top artists across genres, and built his own label, STMPD RCRDS, becoming one of the most influential figures in modern electronic music.', '2026-07-24 22:00:00', '2026-07-24 23:30:00', 'Puncher Comedy Club', '60.00', 200, 2),
(104, 'Hardwell', 'Hardwell is a world-renowned Dutch DJ and music producer, widely recognized for his high-energy performances and impactful festival anthems. A two-time DJ Mag World No. 1, he has headlined the world’s biggest stages and founded the influential Revealed Recordings label, playing a key role in shaping and evolving the global electronic dance music scene.', '2026-07-25 14:00:00', '2026-07-25 23:00:00', 'Caprera Openluchttheater', '110.00', 2000, 2),
(105, 'Martin Garrix', 'Martin Garrix is a world-famous Dutch DJ and music producer, known for his energetic sound and global hit records. Rising to fame at a young age, he has headlined the world’s biggest festivals, collaborated with top artists across genres, and built his own label, STMPD RCRDS, becoming one of the most influential figures in modern electronic music.', '2026-07-25 14:00:00', '2026-07-25 23:00:00', 'Caprera Openluchttheater', '110.00', 2000, 2),
(106, 'Armin van Buuren', 'Armin van Buuren is a legendary Dutch DJ and producer, widely regarded as one of the most influential figures in trance music. A five-time DJ Mag World No. 1, he is known for his emotional, uplifting sound, long-running radio show A State of Trance, and his lasting impact on the global electronic music scene.', '2026-07-25 14:00:00', '2026-07-25 23:00:00', 'Caprera Openluchttheater', '110.00', 2000, 2),
(107, 'Afrojack', NULL, '2026-07-25 22:00:00', '2026-07-25 23:30:00', 'Jopenkerk', '60.00', 300, 2),
(108, 'Tiesto', NULL, '2026-07-25 21:00:00', '2026-07-26 01:00:00', 'Lichtfabriek', '75.00', 1500, 2),
(109, 'Nicky Romero', NULL, '2026-07-25 23:00:00', '2026-07-26 00:30:00', 'Slachthuis', '60.00', 200, 2),
(110, 'Afrojack', NULL, '2026-07-26 14:00:00', '2026-07-26 23:00:00', 'Caprera Openluchttheater', '110.00', 2000, 2),
(111, 'Tiesto', NULL, '2026-07-26 14:00:00', '2026-07-26 23:00:00', 'Caprera Openluchttheater', '110.00', 2000, 2),
(112, 'Nicky Romero', 'Armin van Buuren is a legendary Dutch DJ and producer, widely regarded as one of the most influential figures in trance music. A five-time DJ Mag World No. 1, he is known for his emotional, uplifting sound, long-running radio show A State of Trance, and his lasting impact on the global electronic music scene.', '2026-07-26 14:00:00', '2026-07-26 23:00:00', 'Caprera Openluchttheater', '110.00', 2000, 2),
(113, 'Armin van Buuren', NULL, '2026-07-26 19:00:00', '2026-07-26 20:30:00', 'Jopenkerk', '60.00', 300, 2),
(114, 'Hardwell', 'Hardwell is a world-renowned Dutch DJ and music producer, widely recognized for his high-energy performances and impactful festival anthems. A two-time DJ Mag World No. 1, he has headlined the world’s biggest stages and founded the influential Revealed Recordings label, playing a key role in shaping and evolving the global electronic dance music scene.', '2026-07-26 21:00:00', '2026-07-26 22:30:00', 'XO the Club', '90.00', 1500, 2),
(115, 'Martin Garrix', 'Martin Garrix is a world-famous Dutch DJ and music producer, known for his energetic sound and global hit records. Rising to fame at a young age, he has headlined the world’s biggest festivals, collaborated with top artists across genres, and built his own label, STMPD RCRDS, becoming one of the most influential figures in modern electronic music.', '2026-07-26 18:00:00', '2026-07-26 19:30:00', 'Slachthuis', '60.00', 200, 2),
(116, 'Friday access pass', 'All-access pass', '2026-07-24 00:00:00', '2026-07-25 00:00:00', 'XO the Club', '125.00', NULL, 2),
(117, 'Saturday access pass', 'All-access pass', '2026-07-25 00:00:00', '2026-07-26 00:00:00', 'XO the Club', '150.00', NULL, 2),
(118, 'Sunday access pass', 'All-access pass', '2026-07-26 00:00:00', '2026-07-27 00:00:00', 'XO the Club', '150.00', NULL, 2),
(119, 'Weekend access pass', 'All-access pass', '2026-07-24 00:00:00', '2026-07-27 00:00:00', 'XO the Club', '250.00', NULL, 2);

-- --------------------------------------------------------

--
-- Table structure for table `SessionDetail`
--

CREATE TABLE `SessionDetail` (
  `session_detail_id` int NOT NULL,
  `session_id` int NOT NULL,
  `intro_text` text,
  `detail_image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `SessionDetail`
--

INSERT INTO `SessionDetail` (`session_detail_id`, `session_id`, `intro_text`, `detail_image_url`) VALUES
(1, 44, 'The Flip Thinking Podcast, created and hosted by Berthold Gunster, explores how problems can be turned into opportunities. Each episode invites listeners to look at everyday dilemmas from a new angle, blending humor, insight, and practical wisdom to inspire fresh ways of thinking.', '/assets/images/stories/cards/flip-thinking.png'),
(2, 43, '', '/assets/images/stories/cards/winnie-the-pooh.png'),
(3, 45, '', '/assets/images/stories/cards/buurderij.png'),
(4, 46, '', '/assets/images/stories/cards/corrie-ten-boom.png'),
(5, 47, '', '/assets/images/stories/cards/stories-winners.png'),
(6, 48, '', '/assets/images/stories/cards/oesterzwammerij.png'),
(7, 49, '', '/assets/images/stories/cards/flip-thinking.png'),
(8, 50, '', '/assets/images/stories/cards/mister-anasi.png'),
(9, 51, '', '/assets/images/stories/cards/mister-anasi.png'),
(10, 52, '', '/assets/images/stories/cards/podcastlast.png'),
(11, 53, 'The story of the Ten Boom family is about a household that helped others during a difficult time. From their home in Haarlem, they hid people in danger during the Second World War, taking great risks to keep them safe. Their actions became a form of resistance and show how their decisions left a lasting impact.', '/assets/images/stories/cards/ten-boom-family.png'),
(12, 54, '', '/assets/images/stories/cards/mister-anasi.png'),
(13, 55, '', '/assets/images/stories/cards/mister-anasi.png'),
(14, 56, 'The story of the Ten Boom family is about a household that helped others during a difficult time. From their home in Haarlem, they hid people in danger during the Second World War, taking great risks to keep them safe. Their actions became a form of resistance and show how their decisions left a lasting impact.', '/assets/images/stories/cards/ten-boom-family.png'),
(15, 57, '', '/assets/images/stories/cards/stories-winners.png');

-- --------------------------------------------------------

--
-- Table structure for table `Ticket`
--

CREATE TABLE `Ticket` (
  `ticketId` int NOT NULL,
  `ticketType` enum('JAZZ','DANCE','YUMMY','HISTORY','STORIES') COLLATE utf8mb4_general_ci NOT NULL,
  `qrCode` varchar(256) COLLATE utf8mb4_general_ci NOT NULL,
  `price` decimal(10,0) NOT NULL,
  `ticketStatus` enum('VALID','USED','CANCELLED') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'VALID',
  `scannedAt` datetime DEFAULT NULL,
  `capacity` int NOT NULL,
  `orderId` int DEFAULT NULL,
  `customerId` int NOT NULL,
  `sessionId` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Ticket`
--

INSERT INTO `Ticket` (`ticketId`, `ticketType`, `qrCode`, `price`, `ticketStatus`, `scannedAt`, `capacity`, `orderId`, `customerId`, `sessionId`) VALUES
(2, 'HISTORY', 'test-qr-code-3', '12', 'VALID', '2026-03-25 10:24:48', 12, 2, 2, 2),
(3, 'STORIES', 'test-qr-code-4', '10', 'VALID', NULL, 1, 2, 10, 27),
(4, 'HISTORY', '79a801ec890a5b8063f4cef71801ca17', '18', 'VALID', NULL, 1, 0, 0, 74),
(5, 'HISTORY', 'e7a3322800966715b4aa0407fe9e07cd', '18', 'VALID', NULL, 1, 0, 0, 66),
(6, 'HISTORY', '859f1b58d97a40c385034ccfdf7b5873', '18', 'VALID', NULL, 1, 0, 0, 65),
(7, 'HISTORY', 'd6343199f5c70b267ebab9fbaddc1d97', '18', 'VALID', NULL, 1, 0, 0, 65),
(8, 'HISTORY', 'd3499eddf2dcc86fd0493d17a74848d6', '60', 'VALID', NULL, 1, 0, 0, 65),
(9, 'HISTORY', '62f494f982e2fb8433202550c41ef256', '60', 'VALID', NULL, 1, 0, 0, 65),
(38, 'JAZZ', '3c6e6b19fec89b358d525e694b4ad094', '15', 'VALID', NULL, 1, 18, 2, 1),
(39, 'JAZZ', 'be6b3770ee569c44b41b7614b754e752', '15', 'VALID', NULL, 1, NULL, 10, 1),
(40, 'HISTORY', '51d6db29528a43649bfb1ea2d858b424', '18', 'VALID', NULL, 1, 0, 0, 67),
(41, 'HISTORY', '9c71256299adf1c40598af7569b66e53', '18', 'VALID', NULL, 1, 0, 0, 67),
(42, 'HISTORY', 'c71a627bffea0c639c0f4e265d80b617', '18', 'VALID', NULL, 1, 0, 0, 75),
(43, 'HISTORY', '2a2be1eeddd5d07b43cc5a14b0309c6c', '18', 'VALID', NULL, 1, 0, 0, 75),
(44, 'HISTORY', 'af5ffe933a50a424f90a727b1a513f1a', '60', 'VALID', NULL, 1, 0, 10, 84),
(45, 'JAZZ', 'ec3c8ed257353cc463b2cf147e3f9a51', '35', 'VALID', NULL, 1, 19, 2, 58),
(47, 'HISTORY', 'd6400ae30d571f863dd1e949f0edc03a', '18', 'VALID', NULL, 1, 0, 0, 74),
(48, 'HISTORY', '0a6e04a5d02c16baffea51ae5801ae26', '18', 'VALID', NULL, 1, 0, 0, 74),
(49, 'HISTORY', '6ff3b8b4add279b793e9593c364161ae', '60', 'VALID', NULL, 1, 0, 0, 66),
(50, 'HISTORY', '7310538811b82e272750cefcf4a56c37', '18', 'VALID', NULL, 1, 0, 0, 74),
(51, 'HISTORY', '0fa3fe6cb30e9c13f277185a355cf425', '18', 'VALID', NULL, 1, 0, 0, 74),
(52, 'HISTORY', '9f36ff9182927ef84309895de8e54f7d', '60', 'VALID', NULL, 1, 0, 0, 83),
(53, 'HISTORY', '228406cea0b86ea02c7d5520548b0442', '18', 'VALID', NULL, 1, 0, 0, 78),
(54, 'HISTORY', '24767620b900fc2676a20c502aa32059', '18', 'VALID', NULL, 1, 0, 0, 78),
(55, 'HISTORY', '66ea68d8221a608a8bd9952443421655', '60', 'VALID', NULL, 1, 0, 0, 75),
(56, 'HISTORY', '1e4368c8a02848a9c657917c5f588e8d', '18', 'VALID', NULL, 1, 0, 0, 86),
(57, 'JAZZ', 'deb2689c50de8706c2bcb7e86c0e53ad', '35', 'VALID', NULL, 1, NULL, 2, 58),
(58, 'JAZZ', 'db5712a64c6f6433b1f5a29843b76b65', '35', 'VALID', NULL, 1, NULL, 2, 58),
(59, 'STORIES', 'd9f2f2dc0eb4eca4ed0be3b5b8060036', '6', 'VALID', NULL, 1, 0, 10, 43),
(60, 'STORIES', '0261b6f6ca4d66c19626b796759ec256', '6', 'VALID', NULL, 1, 0, 10, 43),
(61, 'STORIES', '5dd55c5fec8ee40f83194325bc0d2425', '10', 'VALID', NULL, 1, 0, 10, 56),
(62, 'STORIES', '814248f2b35f1ac826512a230e2f8825', '10', 'VALID', NULL, 1, 0, 10, 56),
(63, 'STORIES', '632eb82c00a3774ca07f76dbf51734bd', '10', 'VALID', NULL, 1, 0, 10, 56),
(64, 'JAZZ', '10f0df3fc4deb82ffd7af5cde8ccc930', '15', 'VALID', NULL, 1, 20, 13, 1),
(65, 'STORIES', '44874397252d650e841a16f8cdfd93e5', '13', 'VALID', NULL, 1, 0, 10, 44),
(66, 'STORIES', '20ed26f36209ec5ec197898e702f5dfc', '13', 'VALID', NULL, 1, 0, 10, 44),
(67, 'STORIES', '805e0387d19c3daa1182ef629cea1233', '10', 'VALID', NULL, 1, 0, 10, 45),
(68, 'STORIES', 'a0c83fa18d18053dcb97b71ca20115b2', '10', 'VALID', NULL, 1, 0, 10, 45),
(69, 'STORIES', '5c901dcb1ead08d63efa23f4fb24e08a', '13', 'VALID', NULL, 1, 0, 10, 47),
(70, 'STORIES', 'c68eacf7670393ccf4d6aec9efc146c7', '13', 'VALID', NULL, 1, 0, 10, 52),
(71, 'JAZZ', '2115d801a3f6224caadea81907386091', '15', 'VALID', NULL, 1, NULL, 2, 1),
(72, 'DANCE', '69931f6646a77afe6fa37bd10649aeb1', '75', 'VALID', NULL, 1, NULL, 13, 98),
(73, 'DANCE', 'c291227bb5cd70dde341028f01df89e3', '125', 'VALID', NULL, 1, NULL, 13, 116),
(74, 'DANCE', '6672c279ed022ef06f25be19dd94c38d', '75', 'VALID', NULL, 1, NULL, 13, 98),
(75, 'JAZZ', '0f757720bfdf5ce2435d5ddbdb5b4e62', '80', 'VALID', NULL, 1, 24, 2, 61),
(76, 'JAZZ', '2e37f3bf3b8144daa12173b5c95778e9', '35', 'VALID', NULL, 1, NULL, 2, 58),
(77, 'STORIES', 'f1b7c6e81b8837a53986f4cf38c57278', '10', 'VALID', NULL, 1, 0, 10, 45),
(78, 'HISTORY', '0158c2d1f05e6acbccf6fc4eb4fceb43', '18', 'VALID', NULL, 1, 0, 10, 79),
(79, 'HISTORY', 'f6bd30e7122f33986f945fe069197432', '18', 'VALID', NULL, 1, 0, 10, 79),
(80, 'HISTORY', '30615b09d27553746870e46e9b7c98d1', '18', 'VALID', NULL, 1, 0, 0, 75),
(81, 'HISTORY', '2521487033b06004a58211622ef167ad', '18', 'VALID', NULL, 1, 0, 0, 75),
(82, 'HISTORY', 'e4fe0683c6102745f5450bccbce4c0e6', '60', 'VALID', NULL, 1, 0, 0, 74),
(83, 'STORIES', '3387728512c898d1ebda138e46df1b05', '10', 'VALID', NULL, 1, 0, 10, 45),
(84, 'STORIES', '751b02f6bd4289c5b396bf4f218bf27d', '10', 'VALID', NULL, 1, 0, 0, 45),
(85, 'STORIES', '1f7270e039ad9d5e5735bec38c00334c', '10', 'VALID', NULL, 1, 0, 0, 45),
(86, 'STORIES', '04cf2327d59b412956f5bbf7108d050c', '6', 'VALID', NULL, 1, 0, 0, 46),
(87, 'STORIES', '22a31adbb145f99d8e180b29ebc2a508', '6', 'VALID', NULL, 1, 0, 0, 46),
(88, 'STORIES', '5d238bbe33cf58e5bbc81ab08c901043', '6', 'VALID', NULL, 1, 0, 0, 46),
(89, 'STORIES', 'a70e6869be8b2a466aec25d127d7c73c', '6', 'VALID', NULL, 1, 0, 0, 46),
(90, 'STORIES', '39c4ec16f975718adc560011c517736f', '6', 'VALID', NULL, 1, 0, 0, 46),
(91, 'STORIES', '1a7295cb50fd87b3360c57e69bbfa3a9', '6', 'VALID', NULL, 1, 0, 0, 46),
(92, 'STORIES', '89d06dfb8928dba2d07e0c410970cc61', '6', 'VALID', NULL, 1, 0, 10, 43),
(93, 'STORIES', '48dbebf3ea7f9f271cc2ae038a255734', '6', 'VALID', NULL, 1, 0, 10, 43),
(94, 'STORIES', 'daee1f0f2c29e17a5d23c856e9184e60', '6', 'VALID', NULL, 1, 0, 10, 43),
(95, 'STORIES', '30c78bdcbe30bceb7faa8cdcb25de942', '6', 'VALID', NULL, 1, 0, 10, 43),
(96, 'STORIES', '31bed24615eb93226037f0e37596d117', '6', 'VALID', NULL, 1, 0, 10, 43),
(97, 'JAZZ', 'bfadf055b665582ab13858954483c5be', '15', 'VALID', NULL, 1, NULL, 2, 1),
(98, 'JAZZ', '6981b4274abf7318cda80af57e854c09', '15', 'VALID', NULL, 1, 27, 2, 13),
(99, 'JAZZ', 'db12de6adbcc605e7f00a0c475342ce4', '15', 'VALID', NULL, 1, NULL, 2, 1),
(100, 'STORIES', '13024a9747afb6c9084fbba9b8e47eb7', '6', 'VALID', NULL, 1, 0, 10, 46),
(101, 'STORIES', '9bb244cd5ef63b2bfa6849ea18ee845a', '6', 'VALID', NULL, 1, 0, 10, 46),
(102, 'HISTORY', 'e5e26149bc34eedd52dc3bedf204de82', '18', 'VALID', NULL, 1, 0, 10, 84),
(103, 'HISTORY', '9ad441ff090dc413cdfa58792c46e95a', '18', 'VALID', NULL, 1, 0, 10, 84),
(104, 'HISTORY', '06be98894ea89f5977e3b028f8941e70', '18', 'VALID', NULL, 1, 0, 0, 83),
(105, 'STORIES', '28c6ce0f5d03cf82bbad238d08e95f60', '13', 'VALID', NULL, 1, 0, 10, 49),
(106, 'HISTORY', '402875a0c3e7c1c38b11d2a0112ef015', '18', 'VALID', NULL, 1, 0, 0, 74),
(107, 'HISTORY', '29b9d38117e9bf8dc0056e2419accf10', '18', 'VALID', NULL, 1, 0, 0, 74),
(108, 'HISTORY', 'd132aa1747e430fc08226d25e10f241a', '18', 'VALID', NULL, 1, 0, 0, 74),
(109, 'HISTORY', 'ce6f1ea5885bce71f7646b7c02d75734', '18', 'VALID', NULL, 1, 0, 0, 74),
(110, 'HISTORY', 'f074348591a1528c67598584798257a2', '18', 'VALID', NULL, 1, 0, 0, 74),
(111, 'STORIES', '8687bebfd9c063d2508ca2ee7fd67678', '13', 'VALID', NULL, 1, 0, 10, 49),
(112, 'JAZZ', 'c493021ae338ce1c12d3c25a85232c97', '15', 'VALID', NULL, 1, 28, 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `TimeSlot`
--

CREATE TABLE `TimeSlot` (
  `timeslot_id` int NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `TimeSlot`
--

INSERT INTO `TimeSlot` (`timeslot_id`, `start_time`, `end_time`) VALUES
(1, '10:00:00', '14:00:00'),
(2, '13:00:00', '15:00:00'),
(3, '16:00:00', '18:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `Tour`
--

CREATE TABLE `Tour` (
  `tour_id` int NOT NULL,
  `tour_date` date NOT NULL,
  `tour_language_id` int NOT NULL,
  `guide_id` int NOT NULL,
  `timeslot_id` int NOT NULL,
  `regular_price` decimal(6,2) NOT NULL,
  `family_price` decimal(6,2) NOT NULL,
  `seats` int NOT NULL,
  `restrictions` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `Tour`
--

INSERT INTO `Tour` (`tour_id`, `tour_date`, `tour_language_id`, `guide_id`, `timeslot_id`, `regular_price`, `family_price`, `seats`, `restrictions`) VALUES
(1, '2026-07-23', 1, 1, 1, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(2, '2026-07-23', 2, 5, 1, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(3, '2026-07-23', 1, 1, 2, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(4, '2026-07-23', 2, 5, 2, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(5, '2026-07-23', 1, 1, 3, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(6, '2026-07-23', 2, 5, 3, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(7, '2026-07-24', 1, 2, 1, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(8, '2026-07-24', 2, 6, 1, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(9, '2026-07-24', 1, 2, 2, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(10, '2026-07-24', 2, 6, 2, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(11, '2026-07-24', 3, 7, 2, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(12, '2026-07-24', 1, 2, 3, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(13, '2026-07-24', 2, 6, 3, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(14, '2026-07-25', 1, 1, 1, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(15, '2026-07-25', 1, 2, 1, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(16, '2026-07-25', 2, 6, 1, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(17, '2026-07-25', 2, 5, 1, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(18, '2026-07-25', 1, 1, 2, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(19, '2026-07-25', 1, 2, 2, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(20, '2026-07-25', 2, 6, 2, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(21, '2026-07-25', 2, 5, 2, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(22, '2026-07-25', 3, 7, 2, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(23, '2026-07-25', 1, 1, 3, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(24, '2026-07-25', 2, 6, 3, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(25, '2026-07-25', 3, 7, 3, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(26, '2026-07-26', 1, 3, 1, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(27, '2026-07-26', 1, 1, 1, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(28, '2026-07-26', 1, 2, 1, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(29, '2026-07-26', 2, 4, 1, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(30, '2026-07-26', 2, 6, 1, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(31, '2026-07-26', 2, 5, 1, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(32, '2026-07-26', 3, 7, 1, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(33, '2026-07-26', 3, 8, 1, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(34, '2026-07-26', 1, 3, 2, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(35, '2026-07-26', 1, 1, 2, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(36, '2026-07-26', 1, 2, 2, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(37, '2026-07-26', 2, 4, 2, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(38, '2026-07-26', 2, 6, 2, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(39, '2026-07-26', 2, 5, 2, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(40, '2026-07-26', 3, 7, 2, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(41, '2026-07-26', 3, 8, 2, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(42, '2026-07-26', 1, 3, 3, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.'),
(43, '2026-07-26', 2, 4, 3, '17.50', '60.00', 12, 'Reservation mandatory. Minimum age 12. No strollers allowed.');

-- --------------------------------------------------------

--
-- Table structure for table `TourLanguage`
--

CREATE TABLE `TourLanguage` (
  `tour_language_id` int NOT NULL,
  `tour_language_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `TourLanguage`
--

INSERT INTO `TourLanguage` (`tour_language_id`, `tour_language_name`) VALUES
(1, 'English'),
(2, 'Dutch'),
(3, 'Chinese');

-- --------------------------------------------------------

--
-- Table structure for table `User`
--

CREATE TABLE `User` (
  `userId` int NOT NULL,
  `userRole` enum('Administrator','Customer','Visitor','Employee') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Customer',
  `email` varchar(64) COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(32) COLLATE utf8mb4_general_ci NOT NULL,
  `passwordHash` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `firstName` varchar(32) COLLATE utf8mb4_general_ci NOT NULL,
  `lastName` varchar(32) COLLATE utf8mb4_general_ci NOT NULL,
  `address` varchar(64) COLLATE utf8mb4_general_ci NOT NULL,
  `phoneNumber` varchar(16) COLLATE utf8mb4_general_ci NOT NULL,
  `registrationDate` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `emailVerified` tinyint(1) NOT NULL DEFAULT '0',
  `profilePictureUrl` varchar(256) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `passwordResetToken` varchar(16) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `passwordResetExpiration` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `User`
--

INSERT INTO `User` (`userId`, `userRole`, `email`, `username`, `passwordHash`, `firstName`, `lastName`, `address`, `phoneNumber`, `registrationDate`, `emailVerified`, `profilePictureUrl`, `passwordResetToken`, `passwordResetExpiration`) VALUES
(1, 'Employee', 'Berend@gmail.com', 'Berend', '$2y$12$BOc89Tc46id1QowpP4yVounZe4ijbRbrVisTXY8bqeV3P7uE/fnUi', 'Berend', 'Kuiper', '', '', '2026-02-24 14:31:07', 0, NULL, NULL, NULL),
(2, 'Administrator', 'Admin@admin.nl', 'Admin', '$2y$12$F3ekKNk5XTL9MhdfXqu4xeAjgNcaF3f/zozNzQTi5aR2BaAoGUv/S', 'Admin', 'Admin', 'Admin 123', '12345678', '2026-03-04 10:54:57', 0, NULL, NULL, NULL),
(3, 'Administrator', 'TestAdministrator@gmail.com', 'TestAdmin3', '$2y$12$eSjsKVSFNgAnpNBgT1cJV.m3guHB/f9TF7S1xvNA7cegSck/QwGuy', 'Test', 'Administrator', 'Grote Markt 1, Haarlem', '06 12345678', '2026-03-07 23:15:41', 1, NULL, NULL, NULL),
(7, 'Administrator', 'nehoj74605@soco7.com', 'Dion', '$2y$12$lE.vxx70h3wbIG2xAW.0Z./3PpoD/ZInef3Kjuo4/4d5PHJiLuCsO', 'Dion', 'Verhoef', 'Grote Markt 8, Haarlem', '06 12345678', '2026-03-10 10:55:55', 0, 'https://avatarfiles.alphacoders.com/374/thumb-350-374586.webp', NULL, NULL),
(9, 'Visitor', 'Emily7Rose@gmail.com', 'Rosilily', '$2y$12$PM0Hd6CKSuxspilIuD.7R.QAY62BJlIxMjhmXoo4XwmssoV35SwSG', 'Emily', 'Rose', 'Zijlstraat 10, Haarlem', '06 74839291', '2026-03-12 14:52:36', 1, NULL, NULL, NULL),
(10, 'Customer', 'SterreHuis@gmail.com', 'Ster', '$2y$12$ZHM5CHWp0nrDthNRTmDQ4ePUCH2D6mP1aH90VQ9UweNVzO0RwuHv.', 'Sterre', 'Huis', '', '', '2026-03-25 11:25:53', 0, NULL, NULL, NULL),
(11, 'Administrator', 'Alice47@gmail.com', 'Alice_898', '$2y$12$N5DOoaBCHeu.El4EcJ2Zve4FmoOjBMx5Q5ccUTKDwWt/cOiC1jy/m', 'Alice', 'GreenWood', 'Grote Markt 8, Haarlem', '06 12345678', '2026-04-05 10:57:31', 1, '', NULL, NULL),
(13, 'Customer', 'a@a.c', 'DionV', '$2y$12$nKuOKaZeEVcJ.hAblW4k3Owdw2iHO0Cx7Rbf0kRU9mipL9m5pjtai', '', '', '', '', '2026-04-06 14:23:54', 0, 'https://preview.redd.it/horn-point-chopper-fanart-v0-ukqo3ia85bed1.jpeg?width=640&crop=smart&auto=webp&s=39706d96c735206984028983a9a52e2b0498e330', NULL, NULL),
(15, 'Employee', 'Employee@Employee.nl', 'Employee', '$2y$12$x6WfTi0g3WTSY0DEUeQbmeRwQfOooUq9YvFQLUzYxkhyXueJak43m', 'Employee', 'Employee', '', '', '2026-04-06 18:26:56', 0, '', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ActEpisode`
--
ALTER TABLE `ActEpisode`
  ADD PRIMARY KEY (`act_episode_id`),
  ADD KEY `act_id` (`act_id`);

--
-- Indexes for table `ActImage`
--
ALTER TABLE `ActImage`
  ADD PRIMARY KEY (`act_image_id`),
  ADD KEY `act_id` (`act_id`);

--
-- Indexes for table `Acts`
--
ALTER TABLE `Acts`
  ADD PRIMARY KEY (`act_id`),
  ADD KEY `sessionId` (`sessionId`);

--
-- Indexes for table `Event`
--
ALTER TABLE `Event`
  ADD PRIMARY KEY (`eventId`);

--
-- Indexes for table `EventInformation`
--
ALTER TABLE `EventInformation`
  ADD PRIMARY KEY (`eventInformationId`);

--
-- Indexes for table `EventLocation`
--
ALTER TABLE `EventLocation`
  ADD PRIMARY KEY (`event_location_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `Guide`
--
ALTER TABLE `Guide`
  ADD PRIMARY KEY (`guide_id`);

--
-- Indexes for table `JazzActDetail`
--
ALTER TABLE `JazzActDetail`
  ADD PRIMARY KEY (`jazzActDetailId`);

--
-- Indexes for table `Monument`
--
ALTER TABLE `Monument`
  ADD PRIMARY KEY (`monument_id`);

--
-- Indexes for table `MonumentDetail`
--
ALTER TABLE `MonumentDetail`
  ADD PRIMARY KEY (`monument_detail_id`),
  ADD KEY `monument_id` (`monument_id`);

--
-- Indexes for table `Orders`
--
ALTER TABLE `Orders`
  ADD PRIMARY KEY (`orderId`);

--
-- Indexes for table `ProgramSlot`
--
ALTER TABLE `ProgramSlot`
  ADD PRIMARY KEY (`program_slot_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `Session`
--
ALTER TABLE `Session`
  ADD PRIMARY KEY (`sessionId`),
  ADD KEY `eventId` (`eventId`);

--
-- Indexes for table `SessionDetail`
--
ALTER TABLE `SessionDetail`
  ADD PRIMARY KEY (`session_detail_id`),
  ADD KEY `session_id` (`session_id`);

--
-- Indexes for table `Ticket`
--
ALTER TABLE `Ticket`
  ADD PRIMARY KEY (`ticketId`);

--
-- Indexes for table `TimeSlot`
--
ALTER TABLE `TimeSlot`
  ADD PRIMARY KEY (`timeslot_id`);

--
-- Indexes for table `Tour`
--
ALTER TABLE `Tour`
  ADD PRIMARY KEY (`tour_id`),
  ADD KEY `tour_language_id` (`tour_language_id`),
  ADD KEY `guide_id` (`guide_id`),
  ADD KEY `timeslot_id` (`timeslot_id`);

--
-- Indexes for table `TourLanguage`
--
ALTER TABLE `TourLanguage`
  ADD PRIMARY KEY (`tour_language_id`);

--
-- Indexes for table `User`
--
ALTER TABLE `User`
  ADD PRIMARY KEY (`userId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ActEpisode`
--
ALTER TABLE `ActEpisode`
  MODIFY `act_episode_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ActImage`
--
ALTER TABLE `ActImage`
  MODIFY `act_image_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `Acts`
--
ALTER TABLE `Acts`
  MODIFY `act_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `Event`
--
ALTER TABLE `Event`
  MODIFY `eventId` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `EventInformation`
--
ALTER TABLE `EventInformation`
  MODIFY `eventInformationId` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `EventLocation`
--
ALTER TABLE `EventLocation`
  MODIFY `event_location_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `Guide`
--
ALTER TABLE `Guide`
  MODIFY `guide_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `JazzActDetail`
--
ALTER TABLE `JazzActDetail`
  MODIFY `jazzActDetailId` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `Monument`
--
ALTER TABLE `Monument`
  MODIFY `monument_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `MonumentDetail`
--
ALTER TABLE `MonumentDetail`
  MODIFY `monument_detail_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `Orders`
--
ALTER TABLE `Orders`
  MODIFY `orderId` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `ProgramSlot`
--
ALTER TABLE `ProgramSlot`
  MODIFY `program_slot_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `Session`
--
ALTER TABLE `Session`
  MODIFY `sessionId` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=120;

--
-- AUTO_INCREMENT for table `SessionDetail`
--
ALTER TABLE `SessionDetail`
  MODIFY `session_detail_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `Ticket`
--
ALTER TABLE `Ticket`
  MODIFY `ticketId` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=113;

--
-- AUTO_INCREMENT for table `TimeSlot`
--
ALTER TABLE `TimeSlot`
  MODIFY `timeslot_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Tour`
--
ALTER TABLE `Tour`
  MODIFY `tour_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `TourLanguage`
--
ALTER TABLE `TourLanguage`
  MODIFY `tour_language_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `User`
--
ALTER TABLE `User`
  MODIFY `userId` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ActEpisode`
--
ALTER TABLE `ActEpisode`
  ADD CONSTRAINT `ActEpisode_ibfk_1` FOREIGN KEY (`act_id`) REFERENCES `Acts` (`act_id`);

--
-- Constraints for table `ActImage`
--
ALTER TABLE `ActImage`
  ADD CONSTRAINT `ActImage_ibfk_1` FOREIGN KEY (`act_id`) REFERENCES `Acts` (`act_id`);

--
-- Constraints for table `Acts`
--
ALTER TABLE `Acts`
  ADD CONSTRAINT `Acts_ibfk_1` FOREIGN KEY (`sessionId`) REFERENCES `Session` (`sessionId`);

--
-- Constraints for table `EventLocation`
--
ALTER TABLE `EventLocation`
  ADD CONSTRAINT `EventLocation_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `Event` (`eventId`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `MonumentDetail`
--
ALTER TABLE `MonumentDetail`
  ADD CONSTRAINT `MonumentDetail_ibfk_1` FOREIGN KEY (`monument_id`) REFERENCES `Monument` (`monument_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `ProgramSlot`
--
ALTER TABLE `ProgramSlot`
  ADD CONSTRAINT `ProgramSlot_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `Event` (`eventId`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `Session`
--
ALTER TABLE `Session`
  ADD CONSTRAINT `Session_ibfk_1` FOREIGN KEY (`eventId`) REFERENCES `Event` (`eventId`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `SessionDetail`
--
ALTER TABLE `SessionDetail`
  ADD CONSTRAINT `SessionDetail_ibfk_1` FOREIGN KEY (`session_id`) REFERENCES `Session` (`sessionId`);

--
-- Constraints for table `Tour`
--
ALTER TABLE `Tour`
  ADD CONSTRAINT `Tour_ibfk_1` FOREIGN KEY (`tour_language_id`) REFERENCES `TourLanguage` (`tour_language_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `Tour_ibfk_2` FOREIGN KEY (`guide_id`) REFERENCES `Guide` (`guide_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `Tour_ibfk_3` FOREIGN KEY (`timeslot_id`) REFERENCES `TimeSlot` (`timeslot_id`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
