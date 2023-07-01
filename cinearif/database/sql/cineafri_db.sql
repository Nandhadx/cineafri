-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 23, 2022 at 04:05 PM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.1.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cineafri_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `casting_and_auditions`
--

DROP TABLE IF EXISTS `casting_and_auditions`;
CREATE TABLE `casting_and_auditions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(225) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `synopsis` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `details` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` int(11) NOT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` date NOT NULL,
  `contact_name` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_email` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_telephone` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `director` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_inactive` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0 = active, 1 = inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `casting_and_auditions`
--

INSERT INTO `casting_and_auditions` (`id`, `user_id`, `title`, `slug`, `description`, `synopsis`, `details`, `country`, `city`, `date`, `contact_name`, `contact_email`, `contact_telephone`, `director`, `company`, `is_inactive`, `created_at`, `updated_at`) VALUES
(1, 16, 'CASTING FOR INTERNATIONAL FEATURE (TEST POSTING - DO NOT APPLY)', 'casting-for-international-feature-test-posting-do-not-apply', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>', 7, 'Test City', '2021-10-17', 'Test User', 'test@test.com', '1234567890', 'Test Director', 'Test Company', 0, '2021-10-09 13:15:21', '2021-10-09 13:15:21'),
(2, 16, 'MANU FILMS TO HOLD PUBLIC AUDITINOS IN MAY (TEST POSTING - DO NOT APPLY)', 'manu-films-to-hold-public-auditinos-in-may-test-posting-do-not-apply', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>', 4, 'Test City', '2021-10-22', 'Test User', 'test@test.com', '1234567890', 'Test Director', NULL, 0, '2021-10-09 13:19:54', '2021-10-20 07:25:08'),
(3, 16, 'SELFDOM (TEST POSTING - DO NOT APPLY)', 'selfdom-test-posting-do-not-apply', '<p>Casting \"60 Year Old Selfie,\" a student project. The project idea revolves around what’s being lost within the digital revolution. With social media isolating us, making us interact less with the people around us and the present. The idea reflects and celebrates the genuine good times and connections between people, with face-to-face interaction between family/friends being the controlling idea of the piece.</p>', '<p>A group of older people walk into a pub, all but one of them are engaged with their phones. They sit down, cramped together, and continue texting, the sound of key clicks and notifications getting more intense. One of the group goes up to the bar, orders, and brings back some beers. As the drinks are passed around, there is a building silence around the table as the beers force the group to socialise with one another. After a few silent sips, the group start genuinely connecting with each other, yet one of the group is trying to use their phone and drink their beer at the same time. Another of the group gets out a selfie stick, taking a group snap before putting their phone away again.</p>', '<p>GLORIA: Quirky, loving character who cares deeply about the people around her. Although she can\'t resist picking up the phone and texting her eldest daughter, when she lands in a spot of bother. But when she gets the chance to meet with some of her dearest friends, she gets lost in texting her loved ones at home, rather than enjoying her time in the present. Females, aged 50 to 62 from Bristol, United Kingdom.</p><p>JANE: A loving caring character that is referred to as the mother of the group. She is very much the agony aunt for her friends. However when things get too stressful in her own life, she feels afraid to turn to the ones she loves most to ask for help. When she meets up with her dearest friends again at the local pub, she finds it difficult to start a conversation. She turns to her phone. Females, aged 52 to 62 from Bristol, United Kingdom. Minimum acting experience: Extra.</p>', 187, 'Accra', '2021-10-20', 'Joseph Michael', 'test@test.com', '1234567890', 'Joyce Lee', NULL, 0, '2021-10-09 13:21:55', '2021-10-09 13:21:55'),
(4, 12, 'Test Audition 1', 'test-audition-1', '<p><strong>Lorem ipsum dolor sit amet</strong>, consectetur adipiscing elit. Ut pulvinar libero ut felis viverra dapibus. Donec sit amet mollis sapien. Aliquam dignissim, nisi et tincidunt tincidunt, mi nunc facilisis risus, eu cursus elit turpis a nunc.</p>', '<p><strong>Lorem ipsum dolor sit amet,</strong> consectetur adipiscing elit. Ut pulvinar libero ut felis viverra dapibus. Donec sit amet mollis sapien. Aliquam dignissim, nisi et tincidunt tincidunt, mi nunc facilisis risus, eu cursus elit turpis a nunc.</p>', '<p>None</p>', 11, 'Unknown', '2022-06-23', '1234567890', 'test@test.com', '000023456789', 'John Doe', 'Test Company', 0, '2022-06-21 01:54:13', '2022-06-21 01:54:13');

-- --------------------------------------------------------

--
-- Table structure for table `collection_countries`
--

DROP TABLE IF EXISTS `collection_countries`;
CREATE TABLE `collection_countries` (
  `id` int(3) DEFAULT NULL,
  `country` varchar(32) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `collection_countries`
--

INSERT INTO `collection_countries` (`id`, `country`) VALUES
(1, 'Afghanistan'),
(2, 'Albania'),
(3, 'Algeria'),
(4, 'Andorra'),
(5, 'Angola'),
(6, 'Antigua and Barbuda'),
(7, 'Argentina'),
(8, 'Armenia'),
(9, 'Australia'),
(10, 'Austria'),
(11, 'Azerbaijan'),
(12, 'Bahamas'),
(13, 'Bahrain'),
(14, 'Bangladesh'),
(15, 'Barbados'),
(16, 'Belarus'),
(17, 'Belgium'),
(18, 'Belize'),
(19, 'Benin'),
(20, 'Bhutan'),
(21, 'Bolivia'),
(22, 'Bosnia and Herzegovina'),
(23, 'Botswana'),
(24, 'Brazil'),
(25, 'Brunei'),
(26, 'Bulgaria'),
(27, 'Burkina Faso'),
(28, 'Burundi'),
(29, 'Cabo Verde'),
(30, 'Cambodia'),
(31, 'Cameroon'),
(32, 'Canada'),
(33, 'Central African Republic (CAR)'),
(34, 'Chad'),
(35, 'Chile'),
(36, 'China'),
(37, 'Colombia'),
(38, 'Comoros'),
(39, 'Costa Rica'),
(40, 'Cote d\'Ivoire'),
(41, 'Croatia'),
(42, 'Cuba'),
(43, 'Cyprus'),
(44, 'Czech Republic'),
(45, 'Democratic Republic of the Congo'),
(46, 'Denmark'),
(47, 'Djibouti'),
(48, 'Dominica'),
(49, 'Dominican Republic'),
(50, 'Ecuador'),
(51, 'Egypt'),
(52, 'El Salvador'),
(53, 'Equatorial Guine'),
(54, 'Eritrea'),
(55, 'Estonia'),
(56, 'Ethiopia'),
(57, 'Fiji'),
(58, 'Finland'),
(59, 'France'),
(60, 'Gabon'),
(61, 'Gambia'),
(62, 'Georgia'),
(63, 'Germany'),
(64, 'Ghana'),
(65, 'Greece'),
(66, 'Grenada'),
(67, 'Guatemala'),
(68, 'Guinea'),
(69, 'Guinea-Bissau'),
(70, 'Guyana'),
(71, 'Haiti'),
(72, 'Honduras'),
(73, 'Hungary'),
(74, 'Iceland'),
(75, 'India'),
(76, 'Indonesia'),
(77, 'Iran'),
(78, 'Iraq'),
(79, 'Ireland'),
(80, 'Israel'),
(81, 'Italy'),
(82, 'Jamaica'),
(83, 'Japan'),
(84, 'Jordan'),
(85, 'Kazakhstan'),
(86, 'Kenya'),
(87, 'Kiribati'),
(88, 'Kosovo'),
(89, 'Kuwait'),
(90, 'Kyrgyzstan'),
(91, 'Laos'),
(92, 'Latvia'),
(93, 'Lebanon'),
(94, 'Lesotho'),
(95, 'Liberia'),
(96, 'Libya'),
(97, 'Liechtenstein'),
(98, 'Lithuania'),
(99, 'Luxembourg'),
(100, 'Macedonia (FYROM)'),
(101, 'Madagascar'),
(102, 'Malawi'),
(103, 'Malaysia'),
(104, 'Maldives'),
(105, 'Mali'),
(106, 'Malta'),
(107, 'Marshall Islands'),
(108, 'Mauritania'),
(109, 'Mauritius'),
(110, 'Mexico'),
(111, 'Micronesia'),
(112, 'Moldova'),
(113, 'Monaco'),
(114, 'Mongolia'),
(115, 'Montenegro'),
(116, 'Morocco'),
(117, 'Mozambique'),
(118, 'Myanmar (Burma)'),
(119, 'Namibia'),
(120, 'Nauru'),
(121, 'Nepal'),
(122, 'Netherlands'),
(123, 'New Zealand'),
(124, 'Nicaragua'),
(125, 'Niger'),
(126, 'Nigeria'),
(127, 'North Korea'),
(128, 'Norway'),
(129, 'Oman'),
(130, 'Pakistan'),
(131, 'Palau'),
(132, 'Palestine'),
(133, 'Panama'),
(134, 'Papua New Guinea'),
(135, 'Paraguay'),
(136, 'Peru'),
(137, 'Philippines'),
(138, 'Poland'),
(139, 'Portugal'),
(140, 'Qatar'),
(141, 'Republic of the Congo'),
(142, 'Romania'),
(143, 'Russia'),
(144, 'Rwanda'),
(145, 'Saint Kitts and Nevis'),
(146, 'Saint Lucia'),
(147, 'Saint Vincent and the Grenadines'),
(148, 'Samoa'),
(149, 'San Marino'),
(150, 'Sao Tome and Principe'),
(151, 'Saudi Arabia'),
(152, 'Senegal'),
(153, 'Serbia'),
(154, 'Seychelles'),
(155, 'Sierra Leone'),
(156, 'Singapore'),
(157, 'Slovakia'),
(158, 'Slovenia'),
(159, 'Solomon Islands'),
(160, 'Somalia'),
(161, 'South Africa'),
(162, 'South Korea'),
(163, 'South Sudan'),
(164, 'Spain'),
(165, 'Sri Lanka'),
(166, 'Sudan'),
(167, 'Suriname'),
(168, 'Swaziland'),
(169, 'Sweden'),
(170, 'Switzerland'),
(171, 'Syria'),
(172, 'Taiwan'),
(173, 'Tajikistan'),
(174, 'Tanzania'),
(175, 'Thailand'),
(176, 'Timor-Leste'),
(177, 'Togo'),
(178, 'Tonga'),
(179, 'Trinidad and Tobago'),
(180, 'Tunisia'),
(181, 'Turkey'),
(182, 'Turkmenistan'),
(183, 'Tuvalu'),
(184, 'Uganda'),
(185, 'Ukraine'),
(186, 'United Arab Emirates (UAE)'),
(187, 'United Kingdom (UK)'),
(188, 'United States of America (USA)'),
(189, 'Uruguay'),
(190, 'Uzbekistan'),
(191, 'Vanuatu'),
(192, 'Vatican City (Holy See)'),
(193, 'Venezuela'),
(194, 'Vietnam'),
(195, 'Yemen'),
(196, 'Zambia'),
(197, 'Zimbabwe');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

DROP TABLE IF EXISTS `comments`;
CREATE TABLE `comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `commentable_id` bigint(20) UNSIGNED NOT NULL,
  `commentable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `user_id`, `parent_id`, `comment`, `commentable_id`, `commentable_type`, `created_at`, `updated_at`) VALUES
(1, 12, NULL, 'Maybe it can bloom into cinema of sophistication.', 1, 'App\\Models\\Post\\Community', '2021-10-28 06:54:07', '2021-10-28 06:54:07');

-- --------------------------------------------------------

--
-- Table structure for table `community`
--

DROP TABLE IF EXISTS `community`;
CREATE TABLE `community` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `topic` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` tinyint(4) NOT NULL COMMENT '1 = Advice Lounge, 2 = Discourse',
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_inactive` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0 = active, 1 = inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `community`
--

INSERT INTO `community` (`id`, `user_id`, `topic`, `slug`, `category`, `description`, `is_inactive`, `created_at`, `updated_at`) VALUES
(1, 15, 'WHERE IS AFRICAN CINEMA HEADING?', 'where-is-african-cinema-heading', 2, '<p>Years of cinematic adventure in Britian have taught me something precious; that real filmmaking is about simple but [profound narratives that touch people. Iranian cinema exemplifies this fact. It has to be said that African countries like Mali have done amazing work in this vein. However, there an Africa wide trend towards the blockbuster. One hopes this is an evolutionary cycle, which will bloom into cinema of sophistication.</p>', 0, '2021-10-28 06:49:10', '2021-11-01 10:29:53');

-- --------------------------------------------------------

--
-- Table structure for table `content`
--

DROP TABLE IF EXISTS `content`;
CREATE TABLE `content` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page_name` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `page_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keywords` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body_inrto` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body_main` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `content`
--

INSERT INTO `content` (`id`, `page_name`, `page_title`, `meta_description`, `keywords`, `body_inrto`, `body_main`, `created_at`, `updated_at`) VALUES
(1, 'about', 'The  Founder', 'CineAfri was founded by Ishmael Annobil, the London-based poet, filmmaker, journalist, digital composer. Born in Accra, Ghana, in 1958, Ishmael started writing poetry at the age of 11, and entered journalism soon after high school. He has directed several keynote art documentaries, including Hornsleth: Product of Love, Kenji Yoshida: Artist of the Soul; and In the Presence of Awe: The Transvangarde.', NULL, '<p style=\"font-size: 16px;\">CINEAFRI IS A DYNAMIC NETWORK DEDICATED TO AFRICAN FILMMAKING.</p><p style=\"font-size: 16px;\">IT IS THE ULTIMATE CREATIVE HUB, WHERE FILMMAKERS AND RELATED COMPANIES REACH OUT TO EACH OTHER;</p><p style=\"font-size: 16px;\">RECRUIT AND OFFER TALENT, SKILLS AND FACILITIES; AND SHARE THEIR VIDEOS AND NEWS WITH THEIR FANS.</p><p style=\"font-size: 16px;\"><br></p><p style=\"font-size: 16px;\">CINEAFRI FILLS A HUGE GAP IN THE AFRICAN FILMMAKING WORLD — IT REFLECTS PROUDLY THE GIANTS STRIDES AFRICAN FILMMAKING IS MAKING AGAINST ALL ODDS, AND HELPS ITS MEMBERS DEVELOP A SOLID SENSE OF PLACE</p><p style=\"font-size: 16px;\">IN THIS EXCITING INDUSTRY, LOCALLY AND INTERNATIONALLY.</p><p style=\"font-size: 16px;\"><br></p><p style=\"font-size: 16px;\">MEMBERS ARE LISTED ACCORDING TO THEIR SKILLSET AND GEOGRAPHICAL LOCATION, WITH DETAILED INFO ABOUT THEIR WORK, SERVICES &amp; FACILITIES, CURRENT AND PAST PROJECTS AND ACCOMPLISHMENTS,</p><p style=\"font-size: 16px;\">AND THE KINDS OF COLLABORATION THEY ARE INTERESTED IN.</p><p style=\"font-size: 16px;\"><br></p><p style=\"font-size: 16px;\">MEMBERSHIP IS OPEN TO ANYONE WORKING IN (OR HOPING TO WORK IN) THE AFRICAN FILM AND VIDEO MAKING</p><p style=\"font-size: 16px;\">IN ANY CAPACITY, REGARDLESS OF LOCATION, NATIONALITY, EDUCATION, OR AGE.</p><p style=\"font-size: 16px;\">AFTER ALL, FILMMAKING IS THE LANGUAGE OF TOGETHERNESS.</p><p style=\"font-size: 16px;\"><br></p><p style=\"font-size: 16px;\">LIKE ALL CREATIVE COMMUNITIES, CINEAFRI ENCOURAGES ITS MEMBERS TO PLAY ACTIVE PARTS IN ITS WORK</p><p style=\"font-size: 16px;\">AND SPREAD THE WORD, AS STAKEHOLDERS IN THE DEVELOPMENT OF FILMMAKING</p><p style=\"font-size: 16px;\">ON THE MOST CREATIVE CONTINENT ON EARTH.</p><p style=\"font-size: 16px;\"><br></p><p style=\"font-size: 16px;\">MEMBERS CAN POST JOB AND CASTING ADVERTS, VIDEOS, NEWS, AND NOTICES FOR FREE!</p><p style=\"font-size: 16px;\">NON-MEMBERS AND FILM FANS CAN WATCH ALL VIDEOS, READ THE NEWS, AND BROWSE OUR JOB ADS FOR FREE!</p><p style=\"font-size: 16px;\">MEMBERSHIP IS FREE!</p><p style=\"font-size: 16px;\"><br></p><p style=\"font-size: 16px; text-align: center;\"><a href=\"https://beta.cineafri.com/join-cineafri\">JOIN NOW</a></p>', '<h1 style=\"text-align: center; \">THE FOUNDER</h1><p>CineAfric was founded by Ishmael Annobil, the London-based poet, multi-award winning filmmaker, journalist, digital composer. Born in Accra, Ghana, in 1958, Ishmael started writing poetry at the age of 11, and entered journalism soon after high school. He has directed several keynote art documentaries, including <i>Hornsleth: Product of Love</i>, <i>Kenji Yoshida: Artist of the Soul</i>; and <i>In the Presence of Awe: The Transvangarde</i>. He is currently filming <i>Linda Karshan: Choreographing the Page</i>, a definitive documentary on one of America’s greatest minimalist artists. His surreal fictional feature, <i>Salamander Walks</i>, is currently in post, and his forthcoming fictional films include <i>Icarus</i>, and <i>Drosophila</i>, a psychological thriller. He has lived in Sudan and Kenya, where he performed his acclaimed poetry show, Criers on the Thresholds of Reality. He is the founder of the Welsh poetry festival, Iolo’s Children, and Wales’ first serious arts journal, <i>Circa21 Newspaper</i>. A master photographer, and pioneer of important low-light techniques, Ishmael’s photography has been published in prominent publications, including The Independent Newspaper, and the prestigious French magazine M3. Recently anthologised in Another English (The Poetry Foundation, America), Ishmael has published two books of poetry namely Seven Horn <i>Elegy</i> and <i>Ethiop</i>, and one music album, <i>Zingliwu</i>. He is also the founder/editor of <i>Chiaroscuro Magazine</i>, the online art and design journal (www.chiaroscuromagazine.com), and Stonedog Productions, a London-based film collective. Ishmael attended Christian Methodist Secondary School (Ghana), studied Social Anthropology extramurally at Goldsmith’s College, London, and undertook a PgDip in Visual Communications at West Herts College.&nbsp;</p><p style=\"text-align: center;\">Websites: <a href=\"http://www.stonedog.info\" target=\"_blank\">www.stonedog.info</a> | <a href=\"http://www.chiaroscuromagazine.com/\" target=\"_blank\">www.chiaroscuromagazine.com</a></p><p><br></p><h1 style=\"text-align: center; \">THE DEVELOPER</h1><p><span class=\"dev\">RUZANNA HOVASAPYAN:</span> CineAfri was originally developed in Drupalby Ruzanna Hovasapyan, a developer noted for her refined aesthetics and no-nonsense, user-friendly functionality. An Armenian by birth, Ruzanna has developed most of Ishmael’s major web-based projects to date, including the renowned arts publication, Chiaroscuro Magazine. A photographer and intrepid traveller, Ruzanna fell in love with Africa during a visit to Kenya, and she views CineAfri as an opportunity to contribute something special to the continents development.</p><p><span class=\"dev\">PAWAN SHARMA (NINEXUS SOLUTIONS):</span> CineAfri was redeveloped from the bottom up in ‘Laravel’ by India-based Ninexus Solutions, led by Pawan Sharma. The redevelopment entailed a perfect replication of the original design, enhanced security, and foolproof admin and userfriendly functionalities not possible on Drupal. Pawan has an uncanny marketing nous, and a keen nose for troubleshooting, apart from his ability to simplify complex processes and matrixes forthe sake of user comfort and accessibility. He is also an organic farmer, high altitude Himalayan trekker, and photographer in his spare time.</p><p style=\"text-align: center; \"><b>Website:</b> <a href=\"https://www.ninexus.com\" target=\"_blank\">www.ninexus.com</a></p>', '2021-11-18 10:30:56', '2021-11-19 06:40:32'),
(2, 'terms', 'Usage Terms/ Privacy & Security Policies', 'Usage terms and conditions.', NULL, NULL, '<p style=\"text-align: center; \"><strong>Usage terms and conditions</strong></p>\r\n                        <p>Welcome to CINEAFRI. If you continue to browse and use this website, you are agreeing to comply with and be bound by the following terms and conditions of use, which together with our privacy policy govern CINEAFRIC’s relationship with you in relation to this website. If you disagree with any part of these terms and conditions, please do not use our website. The term \'CINEAFRI’ or ‘us’ or ‘we’ refers to the owner of the website whose registered office is 60 Swinley House, Redhill Street, London NW1 4BB. The term ‘you’ refers to the user or viewer of our website.</p>\r\n                        <p>The use of this website is subject to the following terms of use:</p>\r\n                        <ul>\r\n                            <li>The content of the pages of this website is for your general information and use only. It is subject to change without notice.</li>\r\n                            <li> Neither we nor any third parties provide any warranty or guarantee as to the accuracy, timeliness, performance, completeness or suitability of the information and materials found or offered on this website for any particular purpose. You acknowledge that such information and materials may contain inaccuracies or errors and we expressly exclude liability for any such inaccuracies or errors to the fullest extent permitted by law.</li>\r\n                            <li>Your use of any information or materials on this website is entirely at your own risk, for which we shall not be liable. It shall be your own responsibility to ensure that any products, services or information available through this website meet your specific requirements.</li>\r\n                            <li>This website contains material which is owned by or licensed to us. This material includes, but is not limited to, the design, layout, look, appearance and graphics. Reproduction is prohibited other than in accordance with the copyright notice, which forms part of these terms and conditions.</li>\r\n                            <li> All trademarks reproduced in this website, which are not the property of, or licensed to the operator, are acknowledged on the website.</li>\r\n                            <li>Unauthorised use of this website may give rise to a claim for damages and/or prosecution.</li>\r\n                            <li>From time to time, this website may also include links to other websites. These links are provided for your convenience to provide further information. They do not signify that we endorse the website(s). We have no responsibility for the content of the linked website(s).</li>\r\n                            <li>Your use of this website and any dispute arising out of such use of the website is subject to the laws of England, Northern Ireland, Scotland and Wales, and internationally ratified laws an conventions governing and pertaining to the web and the publishing at large.</li>\r\n                        </ul>\r\n                        <p style=\"text-align: center; \"><strong>Privacy Policy</strong></p>\r\n                        <p>This privacy policy sets out how CINEAFRI uses and protects any information that you give CINEAFRI when you use this website. CINEAFRI is committed to ensuring that your privacy is protected. Should we ask you to provide certain information by which you can be identified when using this website, then you can be assured that it will only be used in accordance with this privacy statement. CINEAFRI may change this policy from time to time by updating this page. You should check this page from time to time to ensure that you are happy with any changes. This policy is effective from 11 August 2010.</p>\r\n                        <p style=\"text-align: center; \"><strong>What we collect</strong></p>\r\n                        <p>We may collect the following information:</p>\r\n                        <ul>\r\n                            <li>name and job title</li>\r\n                            <li>contact information including email address</li>\r\n                            <li>demographic information such as postcode, preferences and interests</li>\r\n                            <li>\r\n                                other information relevant to newletters and customer surveys. What we do with the information we gather We require this information to understand your needs and provide you with a better service, and in particular for the following reasons:\r\n                                <ul>\r\n                                    <li>Internal record keeping.</li>\r\n                                    <li>We may use the information to improve our products and services.</li>\r\n                                    <li>We may periodically send you with your prior consent newsletters about new developments on our site, our services, and news stories related to the film industry using the email address which you have provided.</li>\r\n                                    <li>From time to time, we may also use your information to contact you for market research purposes. We may contact you by email, phone, fax or mail. We may use the information to customise the website according to your interests.</li>\r\n                                </ul>\r\n                            </li>\r\n                        </ul>\r\n                        <p style=\"text-align: center; \"><strong>Security</strong></p>\r\n                        <p>We are committed to ensuring that your information is secure. In order to prevent unauthorised access or disclosure, we have put in place suitable physical, electronic and managerial procedures to safeguard and secure the information we collect online.</p>\r\n                        <p style=\"text-align: center; \"><strong>How we use cookies</strong></p>\r\n                        <p>A cookie is a small file which asks permission to be placed on your computer\'s hard drive. Once you agree, the file is added and the cookie helps analyse web traffic or lets you know when you visit a particular site. Cookies allow web applications to respond to you as an individual. The web application can tailor its operations to your needs, likes and dislikes by gathering and remembering information about your preferences. We use traffic log cookies to identify which pages are being used. This helps us analyse data about web page traffic and improve our website in order to tailor it to customer needs. We only use this information for statistical analysis purposes and then the data is removed from the system. Overall, cookies help us provide you with a better website, by enabling us to monitor which pages you find useful and which you do not. A cookie in no way gives us access to your computer or any information about you, other than the data you choose to share with us. You can choose to accept or decline cookies. Most web browsers automatically accept cookies, but you can usually modify your browser setting to decline cookies if you prefer. This may prevent you from taking full advantage of the website.</p>\r\n                        <p style=\"text-align: center; \"><strong>Links to other websites</strong></p>\r\n                        <p>Our website may contain links to other websites of interest. However, once you have used these links to leave our site, you should note that we do not have any control over that other website. Therefore, we cannot be responsible for the protection and privacy of any information which you provide whilst visiting such sites and such sites are not governed by this privacy statement. You should exercise caution and look at the privacy statement applicable to the website in question.</p>\r\n                        <p style=\"text-align: center; \"><strong>Controlling your personal information</strong></p>\r\n                        <p>You may choose to restrict the collection or use of your personal information in the following ways:</p>\r\n                        <ul>\r\n                            <li>whenever you are asked to fill in a form on the website, look for the box that you can click to indicate that you do not want the information to be used by anybody for direct marketing purposes</li>\r\n                            <li>if you have previously agreed to us using your personal information for direct marketing purposes, you may change your mind at any time by writing to or emailing us at <a class=\"unique\" href=\"mailto:admin@cineafric.com\">admin@cineafric.com</a> We will not sell, distribute or lease your personal information to third parties. We will not use your personal information to send you promotional information about third parties.</li>\r\n                        </ul>\r\n                        <p>You may request details of personal information which we hold about you under the Data Protection Act 1998. A small fee will be payable. If you would like a copy of the information held on you please write to CINEAFRI, 60 Swinley House, Redhill Street, London NW1 4BB. If you believe that any information we are holding on you is incorrect or incomplete, please write to or email us as soon as possible, at the above address. We will promptly correct any information found to be incorrect.</p>\r\n                        <p style=\"text-align: center; \"><strong>CINEAFRI disclaimer</strong></p>\r\n                        <p>The information contained in this website is for general information purposes only. The information is provided by [business name] and while we endeavour to keep the information up to date and correct, we make no representations or warranties of any kind, express or implied, about the completeness, accuracy, reliability, suitability or availability with respect to the website or the information, products, services, or related graphics contained on the website for any purpose. Any reliance you place on such information is therefore strictly at your own risk. In no event will we be liable for any loss or damage including without limitation, indirect or consequential loss or damage, or any loss or damage whatsoever arising from loss of data or profits arising out of, or in connection with, the use of this website.</p>\r\n                        <p>Through this website you are able to link to other websites which are not under the control of [business name]. We have no control over the nature, content and availability of those sites. The inclusion of any links does not necessarily imply a recommendation or endorse the views expressed within them.</p>\r\n                        <p>Every effort is made to keep the website up and running smoothly. However, [business name] takes no responsibility for, and will not be liable for, the website being temporarily unavailable due to technical issues beyond our control.</p>', '2022-02-09 01:30:53', '2022-02-09 07:52:12');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `film_jobs`
--

DROP TABLE IF EXISTS `film_jobs`;
CREATE TABLE `film_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(225) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `synopsis` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `skill` int(11) NOT NULL,
  `country` int(11) NOT NULL,
  `location` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `duration` tinyint(4) NOT NULL COMMENT '1 = One Off, 2 = On-going, 3 = Permanent',
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `fee_type` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `contact_name` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_email` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_telephone` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `show_email` tinyint(4) NOT NULL DEFAULT 0,
  `show_tel` tinyint(4) NOT NULL DEFAULT 0,
  `director` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_inactive` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0 = active, 1 = inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `film_jobs`
--

INSERT INTO `film_jobs` (`id`, `user_id`, `title`, `slug`, `description`, `synopsis`, `skill`, `country`, `location`, `duration`, `start_date`, `end_date`, `fee_type`, `contact_name`, `contact_email`, `contact_telephone`, `show_email`, `show_tel`, `director`, `company`, `is_inactive`, `created_at`, `updated_at`) VALUES
(1, 16, 'PHOTO JOURNALIST NEEDED URGENTLY (TEST POSTING - DO NOT APPLY)', 'photo-journalist-needed-urgently-test-posting-do-not-apply', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>', 6, 10, 'XYZ City', 2, '2021-10-11', '2021-10-17', '[\"2\",\"1\"]', 'Test User', 'test@test.com', '123123', 0, 0, 'Test Director', NULL, 0, '2021-10-09 13:08:01', '2021-10-09 13:08:01'),
(2, 16, 'CAMERA OPERATOR WANTED (TEST POSTING - DO NOT APPLY)', 'camera-operator-wanted-test-posting-do-not-apply', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>', 1, 3, 'Test City', 1, '2021-10-10', '2021-10-12', '[\"1\",\"3\"]', 'Test User', 'test@test.com', '1234567890', 1, 1, NULL, NULL, 1, '2021-10-09 13:11:30', '2021-10-19 13:25:06'),
(3, 16, 'VIDEO EDITOR (TEST POSTING - DO NOT APPLY)', 'video-editor-test-posting-do-not-apply', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>', 147, 17, 'Test City', 2, '2021-10-23', '2021-10-31', '[\"2\",\"3\",\"4\"]', 'Test', 'test@test.com', '1234567890', 0, 0, NULL, NULL, 0, '2021-10-09 13:13:59', '2021-10-09 13:13:59');

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

DROP TABLE IF EXISTS `media`;
CREATE TABLE `media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `file` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `type` tinyint(4) NOT NULL COMMENT '1 = audio, 2 = graphic',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2016_06_01_000001_create_oauth_auth_codes_table', 1),
(4, '2016_06_01_000002_create_oauth_access_tokens_table', 1),
(5, '2016_06_01_000003_create_oauth_refresh_tokens_table', 1),
(6, '2016_06_01_000004_create_oauth_clients_table', 1),
(7, '2016_06_01_000005_create_oauth_personal_access_clients_table', 1),
(8, '2019_08_19_000000_create_failed_jobs_table', 1),
(9, '2021_08_17_053544_modify_users', 1),
(10, '2021_08_17_110517_create_user_detail_table', 1),
(11, '2021_08_26_065714_alter_user_detail_table', 1),
(12, '2021_08_28_102852_create_tags_table', 1),
(13, '2021_08_31_054921_create_tag_meta_table', 1),
(14, '2021_09_03_072140_alter_name_in_users_table', 1),
(15, '2021_09_06_055752_alter_country_in_users_table', 1),
(16, '2021_09_06_074053_alter_media_fields_in_details_table', 1),
(17, '2021_09_06_080254_create_media_table', 1),
(18, '2021_09_08_053224_add_new_col_in_users_table', 1),
(19, '2021_09_08_071847_add_json_cols_to_user_detail_table', 1),
(20, '2021_09_22_053809_create_film_jobs_table', 2),
(21, '2021_09_29_135150_create_casting_and_auditions_table', 3),
(22, '2021_10_06_110757_create_notices_table', 4),
(23, '2021_10_19_055053_modify_film_and_tv_table', 5),
(24, '2021_10_20_063702_modify_casting_tables', 6),
(25, '2021_10_20_081607_modify_notices_table', 7),
(26, '2021_10_21_115326_create_videos_table', 8),
(27, '2021_10_25_121808_create_community_table', 9),
(28, '2021_10_27_075927_create_comments_table', 10),
(29, '2021_11_01_082659_modify_community_table', 11),
(30, '2021_11_18_080155_create_content_table', 12),
(31, '2022_01_08_110624_modify_postalcode_column', 13),
(32, '2022_03_09_070311_create_service_set_corporate_table', 14),
(33, '2022_03_09_073002_create_skill_set_individual_table', 14);

-- --------------------------------------------------------

--
-- Table structure for table `notices`
--

DROP TABLE IF EXISTS `notices`;
CREATE TABLE `notices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `topic` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` int(11) NOT NULL,
  `country` int(11) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_email` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_inactive` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0 = active, 1 = inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notices`
--

INSERT INTO `notices` (`id`, `user_id`, `topic`, `slug`, `category`, `country`, `description`, `contact_email`, `is_inactive`, `created_at`, `updated_at`) VALUES
(1, 1, 'Test Notice', 'test-notice', 5, 5, '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin efficitur, dolor et tincidunt elementum, risus lacus imperdiet mi, sit amet sodales eros quam in elit. Nullam eleifend ullamcorper mauris nec convallis. Mauris feugiat fermentum orci, imperdiet imperdiet ex hendrerit et. Vestibulum eu aliquam neque. Interdum et malesuada fames ac ante ipsum primis in faucibus. In augue quam, aliquet vel auctor non, placerat tincidunt tortor. Donec euismod justo eget tellus malesuada luctus. Donec laoreet est ut malesuada dictum. Sed lacinia orci sit amet turpis luctus, id varius lacus accumsan. Suspendisse dapibus justo id urna finibus, non volutpat ligula accumsan. Mauris vitae mauris felis. Proin pretium lorem sit amet turpis dapibus imperdiet. Proin placerat orci quis nibh vulputate, eu pretium eros porta.</p>', 'test@TEST.TEST', 0, '2021-10-20 08:55:00', '2021-10-20 09:00:01'),
(2, 16, 'CINEMA COMES TO OSU PARK (TEST POSTING ONLY)', 'cinema-comes-to-osu-park-test-posting-only', 10, 64, '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>', 'abhishekkaushal@ninexus.com', 0, '2021-10-25 08:15:16', '2021-10-25 08:15:16');

-- --------------------------------------------------------

--
-- Table structure for table `oauth_access_tokens`
--

DROP TABLE IF EXISTS `oauth_access_tokens`;
CREATE TABLE `oauth_access_tokens` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scopes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `oauth_auth_codes`
--

DROP TABLE IF EXISTS `oauth_auth_codes`;
CREATE TABLE `oauth_auth_codes` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `scopes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `oauth_clients`
--

DROP TABLE IF EXISTS `oauth_clients`;
CREATE TABLE `oauth_clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `secret` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `redirect` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `personal_access_client` tinyint(1) NOT NULL,
  `password_client` tinyint(1) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `oauth_personal_access_clients`
--

DROP TABLE IF EXISTS `oauth_personal_access_clients`;
CREATE TABLE `oauth_personal_access_clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `oauth_refresh_tokens`
--

DROP TABLE IF EXISTS `oauth_refresh_tokens`;
CREATE TABLE `oauth_refresh_tokens` (
  `id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `access_token_id` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `service_set_corporate`
--

DROP TABLE IF EXISTS `service_set_corporate`;
CREATE TABLE `service_set_corporate` (
  `id` int(3) DEFAULT NULL,
  `services` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `service_set_corporate`
--

INSERT INTO `service_set_corporate` (`id`, `services`) VALUES
(1, '24 frame sync video services'),
(2, '3-D / Stereoscopic Production'),
(3, 'Accommodation'),
(4, 'Accountants'),
(5, 'Actors Training/Workshops'),
(6, 'Advertising Agency'),
(7, 'Aerial / Drone Cinematography'),
(8, 'Aerial Photography'),
(9, 'Agents (Actors\')'),
(10, 'Agents (Extras)'),
(11, 'Agents (Models)'),
(12, 'Agents (Technicians)'),
(13, 'Agents (Writers)'),
(14, 'Air Freight/Air Charter'),
(15, 'Animation Facilities'),
(16, 'Animatronics'),
(17, 'Archiving/Storage'),
(18, 'Audio Post / Recording Studios'),
(19, 'Audio/Communications Rental'),
(20, 'Balloons'),
(21, 'Boats'),
(22, 'Box Office Reports/Reviews'),
(23, 'Bureau Services'),
(24, 'Camera Crews - Equipped'),
(25, 'Camera Rental - Film'),
(26, 'Camera Rental - Video'),
(27, 'Cameracrew NTSC'),
(28, 'Cameracrew PAL'),
(29, 'Casting/Actors Resources'),
(30, 'Casting/Rehearsal Studios'),
(31, 'Catering/ Craft Service'),
(32, 'Cherry Pickers'),
(33, 'Child-Minders/Crèches'),
(34, 'Clearance Rights Specialists'),
(35, 'Competitions/Film Clubs'),
(36, 'Completion Guarantees'),
(37, 'Computer Services'),
(38, 'Conservation - Film/Tape'),
(39, 'Conversion & Transcoding'),
(40, 'Costume Rental'),
(41, 'Diary Services/Technicians\' Agencies'),
(42, 'Digital Cinema Mastering'),
(43, 'Digital-To-Celluloid Transfer'),
(44, 'Distributors - Film & TV'),
(45, 'Distributors - Web/Mobile'),
(46, 'Drape Hire'),
(47, 'Duplication/Standards Conversion'),
(48, 'DVD/Blu-ray Authoring'),
(49, 'Emergency Services'),
(50, 'Engineering'),
(51, 'Equipment Tradeshows'),
(52, 'Film Archives / Libraries'),
(53, 'Film Commissions & Trade Assocs.'),
(54, 'Film Festivals'),
(55, 'Film Financiers/Investors'),
(56, 'Film Projector Rental'),
(57, 'Film Schools'),
(58, 'Film Workshops'),
(59, 'Fixers'),
(60, 'Flypack - Flightcased Studios'),
(61, 'Games Developers'),
(62, 'Grant Writing'),
(63, 'Graphic Design Studios'),
(64, 'Grip Rental'),
(65, 'Insurance'),
(66, 'Journalist'),
(67, 'Labels and Packaging'),
(68, 'Laboratories - Film'),
(69, 'Large Format Cinema Resources'),
(70, 'Leasing (Financial Services)'),
(71, 'Legal Services'),
(72, 'Libraries, Music/Sound Effects'),
(73, 'Libraries, Stills Photography'),
(74, 'Libraries, Video/Movie/Stock Shots'),
(75, 'Lighting Rental'),
(76, 'Live Events/Entmt'),
(77, 'Location Services'),
(78, 'Locations'),
(79, 'Manufacturers'),
(80, 'Marine & Underwater Services'),
(81, 'Medical Services'),
(82, 'Merchandising'),
(83, 'Motion Capture'),
(84, 'Motion Control'),
(85, 'Music Publishers'),
(86, 'Neg Cutting'),
(87, 'Outside Broadcast Units'),
(88, 'Payroll Services'),
(89, 'Post Production - Celluloid'),
(90, 'Post Production - Offline'),
(91, 'Post Production - Online'),
(92, 'Product Placement'),
(93, 'Production Financing'),
(94, 'Production Offices'),
(95, 'Production Services'),
(96, 'Props Rental'),
(97, 'Publications - Print & Web'),
(98, 'Publicity'),
(99, 'Recording Studio'),
(100, 'Rostrum Camera'),
(101, 'Sales - Audio Eqpt.'),
(102, 'VFX'),
(103, 'Theatre Services/Equipment'),
(104, 'Toilet/Honeywagon Rental'),
(105, 'Tracking Equipemt'),
(106, 'Training - Short Courses'),
(107, 'Trains & Railway'),
(108, 'Transmission'),
(109, 'Transport/Location Vehicles'),
(110, 'Travel Agencies'),
(111, 'Underwater Services'),
(112, 'Vehicle (Action) Rental'),
(113, 'Vehicles - Tracking/Camera Car'),
(114, 'Video Equipment - Rental'),
(115, 'Television Stations'),
(116, 'Vision Mixers/Technical Directors'),
(117, 'Visual Effects'),
(118, 'Web/Multimedia Design'),
(119, 'Webcasting/Satellite Streaming'),
(120, 'Wildlife Cinematography'),
(121, 'Wire Effects'),
(122, 'Theatre Chains'),
(123, 'Teleprompting'),
(124, 'Sales - Consumables'),
(125, 'Signage'),
(126, 'Sales - Film/Tapestock'),
(127, 'Sales - New Film/TV Eqpt.'),
(128, 'Sales - Used Film/TV Eqpt.'),
(129, 'Sales Agents - Film/TV'),
(130, 'Satellite/Fibre-Optic Links'),
(131, 'Screening Rooms'),
(132, 'Script Consultants'),
(133, 'Security'),
(134, 'Set Construction'),
(135, 'SFX'),
(136, 'Showreel Service'),
(137, 'Software for Film/TV'),
(138, 'Telecine'),
(139, 'Sound Post'),
(140, 'Special Effects - Mechanical & Pyro'),
(141, 'Still Photography'),
(142, 'Stock Footage & Stills'),
(143, 'Studio Rental, Film Sound Stages'),
(144, 'Studio Rental, Photographic Stills'),
(145, 'Studio Rental, TV Equipped'),
(146, 'Stunt Specialists'),
(147, 'Subtitling/Captioning'),
(148, 'System Building'),
(149, 'System Servicing');

-- --------------------------------------------------------

--
-- Table structure for table `skill_set_individual`
--

DROP TABLE IF EXISTS `skill_set_individual`;
CREATE TABLE `skill_set_individual` (
  `id` int(3) DEFAULT NULL,
  `skills` varchar(33) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `skill_set_individual`
--

INSERT INTO `skill_set_individual` (`id`, `skills`) VALUES
(1, '1st Assistant Camera'),
(2, '2nd Assistant Camera'),
(3, '2nd Asst. Sound'),
(4, 'Actor'),
(5, 'Actress'),
(6, 'Additional Orchestrator'),
(7, 'Administrator/Accountant'),
(8, 'Animal Wrangler'),
(9, 'Animator'),
(10, 'Armourer'),
(11, 'Art Director'),
(12, 'Artist'),
(13, 'Assistant Director - 1st'),
(14, 'Assistant Director - 2nd'),
(15, 'Assistant Director - 3rd'),
(16, 'Assistant Producer'),
(17, 'Asst. Art Director'),
(18, 'Asst. Production Manager'),
(19, 'Audio Director'),
(20, 'AV Technician/Projectionist'),
(21, 'Best Boy / Girl'),
(22, 'Boom Operator'),
(23, 'Breakdown Artist'),
(24, 'Camera Assistant'),
(25, 'Camera Operator'),
(26, 'Cameraman/Videographer'),
(27, 'Carpenter'),
(28, 'Casting Director'),
(29, 'Caterer'),
(30, 'Character Generator (Chyron) Op'),
(31, 'Children\'s Teacher/Welfare Worker'),
(32, 'Choreographer'),
(33, 'Colourist/Grader'),
(34, 'Composer'),
(35, 'Compositor'),
(36, 'Conductor/Orchestrator'),
(37, 'Costume Designer/Costumer'),
(38, 'Counsellor/Therapist'),
(39, 'Cutter/Tailor'),
(40, 'Data Wrangler'),
(41, 'Dialogue Coach'),
(42, 'Dialogue Editor'),
(43, 'Digital Imaging Tech. (DIT)'),
(44, 'Digital Replay Operator (DVR/DDR)'),
(45, 'Director'),
(46, 'Director - 2nd Unit'),
(47, 'Director of Photography'),
(48, 'Dolly Grip'),
(49, 'Dubbing Mixer'),
(50, 'Editor'),
(51, 'Editor, Assistant'),
(52, 'Editor, Picture'),
(53, 'Electrician'),
(54, 'Engineer – Video'),
(55, 'Executive Producer'),
(56, 'Film Loader'),
(57, 'Floor Manager'),
(58, 'Foley Artist/Sound Effect'),
(59, 'Food Stylist'),
(60, 'Gaffer'),
(61, 'Games Developer/Designer'),
(62, 'Graphic Designer'),
(63, 'Greensman'),
(64, 'Grip'),
(65, 'Hair Stylist'),
(66, 'Head Carpenter'),
(67, 'Illustrator'),
(68, 'Instructor/Professor, On-Set'),
(69, 'Journalist'),
(70, 'Key Grip'),
(71, 'Key Hair'),
(72, 'Key Scenic'),
(73, 'Legal Counsel /Attorney'),
(74, 'Lighting Directors'),
(75, 'Lighting Technician'),
(76, 'Line Producer'),
(77, 'Location Manager'),
(78, 'Location Scout'),
(79, 'Make-up - SFX/Prosthetics'),
(80, 'Make-Up Artist'),
(81, 'Make-Up Supervisor'),
(82, 'Massage'),
(83, 'Matte Painter'),
(84, 'Model Maker'),
(85, 'Motion Control Tech.'),
(86, 'Muralist'),
(87, 'Music Editor'),
(88, 'Music Preparer'),
(89, 'Music Supervisor'),
(90, 'Photographer - Stills'),
(91, 'Post Production Consultan'),
(92, 'Post-Production Manager'),
(93, 'Presenter'),
(94, 'Producer'),
(95, 'Production Accountant'),
(96, 'Production Assistant'),
(97, 'Production Coordinator'),
(98, 'Production Designer'),
(99, 'Production Manager'),
(100, 'Production Manager/Supervisor'),
(101, 'Prop Maker'),
(102, 'Prop Master'),
(103, 'Puppeteer'),
(104, 'Re-recording Mixer'),
(105, 'Remote Camera Crane Operator'),
(106, 'Researcher'),
(107, 'Rigger'),
(108, 'Rotoscope Artist'),
(109, 'Runner/Newcomer'),
(110, 'Scenic Artist'),
(111, 'Score Recorder/Mixer'),
(112, 'Script Consultant'),
(113, 'Script Supervisor/Continuity'),
(114, 'Set Construction'),
(115, 'Set Decorator'),
(116, 'Set Designer'),
(117, 'Set Dresser'),
(118, 'SFX Supervisor'),
(119, 'Software Developer'),
(120, 'Sound Designer'),
(121, 'Sound Editor'),
(122, 'Sound Engineer – Studio'),
(123, 'Sound Mixer'),
(124, 'Sound Recordist - Location'),
(125, 'Special Effects Asst.'),
(126, 'Special Effects Coordinator'),
(127, 'Stage Manager'),
(128, 'Standby Art Director'),
(129, 'Steadicam Operator'),
(130, 'Storyboard Artist'),
(131, 'Student Filmmaker'),
(132, 'Stunt Coordinator'),
(133, 'Stunt Person'),
(134, 'Tape Operator'),
(135, 'Technical Advisor'),
(136, 'Telecine Operator'),
(137, 'Transcription Service'),
(138, 'Translator/Interpreter'),
(139, 'Transmission Controller'),
(140, 'Transportation Coordinator'),
(141, 'Unit Manager'),
(142, 'Unit Publicist'),
(143, 'VFX Creative Director'),
(144, 'Video Assist Operator'),
(145, 'Vision Mixer/Technical Director'),
(146, 'Visual Effects Artist'),
(147, 'Visual Effects Editor'),
(148, 'Voice-Over Artist'),
(149, 'Wardrobe Person'),
(150, 'Weapons Master'),
(151, 'Writer');

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

DROP TABLE IF EXISTS `tags`;
CREATE TABLE `tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tag_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`id`, `tag_name`, `created_at`, `updated_at`) VALUES
(3, 'africa', '2021-09-02 00:41:57', '2021-09-02 00:41:57'),
(4, '3d', '2021-09-02 00:41:57', '2021-09-02 00:41:57'),
(5, '2d', '2021-09-02 00:41:57', '2021-09-02 00:41:57'),
(6, 'artist', '2021-09-02 00:41:57', '2021-09-02 00:41:57'),
(7, 'animation', '2021-10-01 11:02:50', '2021-10-01 11:02:50'),
(8, 'dance', '2021-10-01 11:05:14', '2021-10-01 11:05:14'),
(9, 'writing', '2022-01-08 11:05:00', '2022-01-08 11:05:00');

-- --------------------------------------------------------

--
-- Table structure for table `tag_meta`
--

DROP TABLE IF EXISTS `tag_meta`;
CREATE TABLE `tag_meta` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tag_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `section` tinyint(4) DEFAULT NULL COMMENT '1 = User Profile, 2 = News',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tag_meta`
--

INSERT INTO `tag_meta` (`id`, `tag_id`, `user_id`, `section`, `created_at`, `updated_at`) VALUES
(2, 3, 16, 1, '2021-10-01 11:02:50', '2021-10-01 11:02:50'),
(3, 7, 16, 1, '2021-10-01 11:02:50', '2021-10-01 11:02:50'),
(15, 3, 18, 1, '2022-01-08 11:13:33', '2022-01-08 11:13:33'),
(16, 9, 18, 1, '2022-01-08 11:13:33', '2022-01-08 11:13:33'),
(19, 3, 12, 1, '2022-02-05 19:29:04', '2022-02-05 19:29:04'),
(20, 8, 12, 1, '2022-02-05 19:29:04', '2022-02-05 19:29:04');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` int(11) NOT NULL DEFAULT 0,
  `is_staff` int(11) NOT NULL DEFAULT 0,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_company` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0 = NO, 1 = YES',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_inactive` int(11) NOT NULL DEFAULT 0,
  `is_visible` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0 = No, 1 = Yes',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `is_admin`, `is_staff`, `email_verified_at`, `password`, `is_company`, `remember_token`, `is_inactive`, `is_visible`, `created_at`, `updated_at`) VALUES
(1, 'CineAfri Admin', 'cineAfri', 'admin@cineafri.com', 1, 1, NULL, '$2y$10$H/YutcTtZaK/64axznBhE.qzgsFj7hXT3i9u8Cptkp48lS6HY4mZe', 0, NULL, 0, 0, '2021-08-17 05:23:40', '2021-08-17 05:23:40'),
(12, 'Test User', 'testUser', 'user@ninexus.com', 0, 0, NULL, '$2y$10$I.qcZAUvTjQX.hO1MHFMi.riEbMiO8kmd8NZXVyvoV5QPzmEla7Hu', 0, NULL, 0, 1, '2021-08-23 02:15:27', '2022-02-05 19:29:04'),
(15, 'Rookie George', 'devUser', 'abhishekkaushal444@gmail.com', 0, 0, NULL, '$2y$10$ku9j9vgClw2Ed4VAKKwL5uoUlpIWKjN0hcAsRYy1RTFRP9cAp.eD6', 1, NULL, 0, 1, '2021-09-03 01:58:18', '2021-09-14 01:22:33'),
(16, 'Test Animator', 'testAnimate', 'abhishekkaushal@ninexus.com', 0, 0, NULL, '$2y$10$J9/cFxOOsA4sKsYN23eJa.HGkmhW/BH04wuC16dqy1vVNoidqgvEC', 0, NULL, 0, 1, '2021-09-14 01:24:33', '2021-10-01 11:02:50'),
(17, 'Lydia', 'lydia', 'asdf@asdf.com', 0, 0, NULL, '$2y$10$lh069qDhgAcCSAjB1Lk6YuaJ/5bcn7CJ6BRd.90g4ysCoVUF.u74W', 0, NULL, 1, 0, '2022-01-08 05:59:13', '2022-01-08 06:28:43'),
(18, 'Ishmael Annobil', 'Annobil', 'annobil@gmail.com', 0, 0, NULL, '$2y$10$..BdotTyfo9OTD9BEoEh0eYslNVO.uMd3Znq6HQHjhIliZr6Kwimi', 0, NULL, 0, 1, '2022-01-08 06:44:48', '2022-01-08 11:13:33'),
(19, 'Kofi Annobil', 'Ganyo', 'editor@chiaroscuromagazine.com', 0, 0, NULL, '$2y$10$HLnEvkiSktD0spDNGIsDXuB0ZIAG57uQuSrcr0bBkD5UlDAfRxiuC', 0, NULL, 1, 0, '2022-01-08 06:46:32', '2022-01-08 06:47:07'),
(20, 'Christine Boateng', 'Christine_Boateng', 'christine_boateng@yahoo.com', 0, 0, NULL, '$2y$10$tR5Nv5mzvGcPliewW2JG9Ovj6.HOG1DVk6MWlGNVnQ./in1K3DjSi', 0, NULL, 0, 1, '2022-01-08 06:48:31', '2022-01-08 11:21:15'),
(21, 'David A. Masterwille', 'Masterwille', 'masterwille@gmail.com', 0, 0, NULL, '$2y$10$ERQCfnplZEwaKbDXUoxLoO3R3/TXWNTH82abRHSJXPgwqchw4vbpC', 0, NULL, 0, 1, '2022-01-08 06:49:57', '2022-01-08 11:23:52'),
(22, 'nana yaa annobil', 'nana_yaa', 'yaayaa.photo@gmail.com', 0, 0, NULL, '$2y$10$Fx.KPr6sfQwtK.RiomhKc.84VoVn./XLz5NmcY.GVNJzHVgWROg5a', 0, NULL, 0, 1, '2022-01-08 06:51:25', '2022-01-08 11:27:57'),
(23, 'Nana Yaa Annobil', 'Nana_Yaa_Annobil', 'yaayaaannobil@gmail.com', 0, 0, NULL, '$2y$10$xO3rT9sQWUDM/8Ig3t/oOexpZhssDGmKYMGyTykVR4TXs4BbD6Y2m', 0, NULL, 0, 1, '2022-01-08 06:52:34', '2022-01-08 11:31:28'),
(24, 'Daddo Gyan', 'daddogyan', 'da.gyan@outlook.com', 0, 0, NULL, '$2y$10$b7CU.UGSrUJctTLvIpoNQ.6b9eGJoymkacKFYohkP4rKkU1pPGXYi', 0, NULL, 0, 1, '2022-01-08 06:53:50', '2022-01-08 11:36:30'),
(25, 'Yaw Boakye', 'jigatech', 'jigalimited@yaHOO.COM', 0, 0, NULL, '$2y$10$U8yiuuFi/zNEDpFXS9ntLec.tz/jRuOQ/NslWe3sI33CWiToe48du', 0, NULL, 0, 1, '2022-01-08 06:55:10', '2022-01-08 11:39:11'),
(26, 'LAWER AKUNOR', 'LAWER', 'lmakunor@yahoo.com', 0, 0, NULL, '$2y$10$iZ07cB1C5BwA.lIJYkF7muMQiSLSBU4cBzUXN7FWSMrhjws4fyq8u', 0, NULL, 0, 1, '2022-01-08 06:56:24', '2022-01-08 11:41:41'),
(27, 'Conrad Peters', 'DarnocDom', 'Conrad.Peters@Sky.com', 0, 0, NULL, '$2y$10$060WnN4XcMhB8gskH.Y2o..tqDctCbe78R.Yg9tOMOXbDWQ6VYyFO', 0, NULL, 0, 1, '2022-01-08 06:57:51', '2022-01-08 11:44:19'),
(28, 'Albert Boateng-Bediako', 'AlbertBB', 'albert.boatengbediako@yahoo.com', 0, 0, NULL, '$2y$10$s/VUxCdsToAOVrjN0SpIm.959Jq2Q8b7JRTLTGgFjli7q6QnxTmBm', 0, NULL, 0, 1, '2022-01-08 06:59:02', '2022-01-08 11:49:26'),
(29, 'Dorothy Asante', 'dorken', 'dollyxcape@yahoo.com', 0, 0, NULL, '$2y$10$iTIUuzYXNO2Wch0pOBf5VueSoVRrCvBKkzTKt8f6nlkLk55wauWo2', 0, NULL, 0, 1, '2022-01-08 06:59:59', '2022-01-08 11:51:45'),
(30, 'Abdoulai bah', 'Bah1462', 'bostarboss@gmail.com', 0, 0, NULL, '$2y$10$xFKE/cvuSbi1x6vJtrJWPuZ8GMQNOpUAPrLFugISxq832mRiOZjpC', 0, NULL, 0, 1, '2022-01-08 07:01:00', '2022-01-08 11:53:06'),
(31, 'Victorz', 'Total4kus', 'total4kus@gmail.com', 0, 0, NULL, '$2y$10$DKJe4e4OtQocxLc7G1wKyOiGtGwUhgqCJQacgnANmIKdEoE6qVToy', 0, NULL, 0, 1, '2022-01-08 07:08:05', '2022-01-08 11:54:13'),
(32, 'Florian Le Prevost', 'Florian_Le_Prevost', 'florian.leprevost@hotmail.com', 0, 0, NULL, '$2y$10$QkkiTD31mkFryAs4cQLgke94TBNU9w6HVcgaau0e0rVOd1n1BWR6i', 0, NULL, 0, 1, '2022-01-08 07:09:04', '2022-01-08 11:59:34'),
(33, 'RAY LEMA', 'RAY_LEMA', 'catherine.benainous@gmail.com', 0, 0, NULL, '$2y$10$mgva.BQTiP7jQOgROhILP.6rEz0F5XREOAiTBMjo.95znfxit145a', 0, NULL, 0, 1, '2022-01-08 07:09:57', '2022-01-08 12:04:14'),
(34, 'Farid bouchenafa', 'Reedfa', 'Bfareed@gmail.com', 0, 0, NULL, '$2y$10$S4HR351yL2nbTPjHfdbpTuOGXLvSAOUPo4BLwoyOGz07JxCqhxM9e', 0, NULL, 0, 1, '2022-01-08 07:10:52', '2022-01-08 12:08:30'),
(35, 'Tetteh-addo Emmanuel', 'Nanakay', 'Addtet1z@gmail.com', 0, 0, NULL, '$2y$10$uyu9R5UbNwJndbWGRwEqCeL4c.imCtvAxFTbKuFTi8agCsvz10UpS', 0, NULL, 0, 1, '2022-01-08 07:11:50', '2022-01-08 12:10:44'),
(36, 'Pawan Sharma', 'testuser11', 'test@yahoo.com', 0, 0, NULL, '$2y$10$Cyr7/k5wKalz7ghAJqk3vOpU/RTqUJd1fBIlpDUZrTYo5qlYLPzWa', 0, NULL, 0, 0, '2022-01-08 07:12:51', '2022-01-08 07:12:51'),
(37, 'Vinesh', 'vinesh09', 'vinesh@ninexus.com', 0, 0, NULL, '$2y$10$mrEQ2Pk0HqmoDSxndazMde1xy33s8jvv83Nnnr.np668ZxhP4m5Pa', 0, NULL, 0, 0, '2022-01-08 07:14:35', '2022-01-08 07:14:35'),
(38, 'Nhlanhla Makiwa', 'Obama_Blexx', 'ordhabi95@gmail.com', 0, 0, NULL, '$2y$10$3DFznPvdNTap8ibX9OofHOi0IMkeUsdWmA7/fxWHCXSRl8Vpbsw0a', 0, NULL, 0, 1, '2022-01-08 07:15:31', '2022-01-08 12:12:50'),
(39, 'balakumar jayapal', 'bala23686', 'bala23686@gmail.com', 0, 0, NULL, '$2y$10$j2QsjDkxwh57L/HsD6D2ruztELtCSNPowpquBSgH7/WMmPbXwNVJe', 0, NULL, 0, 1, '2022-01-08 07:16:27', '2022-01-08 12:18:11'),
(40, 'prabu', 'prabu', 'prabu@exciteon.com', 0, 0, NULL, '$2y$10$z.sexdqduC03hXxBL9mm5e.I.ltiVYL8bQ5HiVIF5Sz948ZHZ10N6', 0, NULL, 0, 1, '2022-01-08 07:17:25', '2022-01-08 12:19:33'),
(41, 'Oliver Safo', 'oliversafo', 'safo@ingeniusafrica.com', 0, 0, NULL, '$2y$10$faR/.muACDK.fR6v.PXlselViOnZTYaPRy2.UStxSy.1vpNewH4wO', 0, NULL, 0, 1, '2022-01-08 07:18:15', '2022-01-08 12:20:40'),
(42, 'Kenneth Annobil', 'Kenny', 'Kennethannobil30@gmail.com', 0, 0, NULL, '$2y$10$4Bt10BQ6Dso93rsVxl9oteJLG.lk04hoRxS0pelrYoNYn8ZTdBuoW', 0, NULL, 0, 1, '2022-01-08 07:19:03', '2022-01-08 12:23:22'),
(43, 'Sato Hene', 'Zenhaus', 'kofi@zenhaus.art', 0, 0, NULL, '$2y$10$x1Is9qjJm5A6xFF9n78aa.Ti/BgTvzTOc9.ecwo9bIcLx.iWDq2Ii', 0, NULL, 0, 1, '2022-01-08 07:20:16', '2022-01-08 12:24:36'),
(44, 'Ayerebi', 'Director1', 'ishmaelannobil@hotmail.com', 0, 0, NULL, '$2y$10$VII3/TN8qTs0dTX1TFIgqutxjZYdqj/CzRcLR.AROmoFeOdJsyc92', 0, NULL, 0, 1, '2022-01-08 07:21:14', '2022-01-08 12:26:03'),
(45, 'test', 'test', 'testemp@test.com', 0, 0, NULL, '$2y$10$5JGyJUgTS2jPsfadDieUeeiGKmkEmXAGQRm7eG.u54eETtwr6Vc7O', 0, NULL, 0, 0, '2022-01-08 07:22:05', '2022-01-08 07:22:05'),
(46, 'Test Test', 'testDev', 'test@t.com', 0, 0, NULL, '$2y$10$6q5HHdCdJgZT/xq10awzG.zjHqAfhH101YKzkeoyD02dKCTWn3gIC', 0, NULL, 0, 0, '2022-01-08 07:23:05', '2022-01-08 07:23:05'),
(47, 'test employee', 'testuser1', 'test1@test.com', 0, 0, NULL, '$2y$10$BbR4pF6yJOv0.mpvxjUhgOxBbnUSgBV7innKR2ib7TUXFrBDspldG', 0, NULL, 0, 0, '2022-01-08 07:24:01', '2022-01-08 07:47:37'),
(48, 'Ishmael Annobil', 'Stonedog', 'director@stonedog.com', 0, 0, NULL, '$2y$10$w1rQ5ZMLf7pIjEjcNK1r/OLgVv17ATqWk2BM2kQe3GFUd75yX6JcW', 1, NULL, 0, 1, '2022-01-08 07:59:36', '2022-01-08 13:09:55'),
(49, NULL, 'Stonedog_Productions', 'director@stonedog.info', 0, 0, NULL, '$2y$10$57RpU4HFJfqYUGk6UAob3.RV611/j6eRyoNcLuS07CS.9vRHV98MW', 1, NULL, 1, 0, '2022-01-08 08:03:36', '2022-01-08 08:04:06'),
(50, 'sugarball', 'Sugarball', 'editor@screencoyote.com', 0, 0, NULL, '$2y$10$IegQ02qykHzXpG5SSdMh4ujCScPv9xnXADV.QWOe2LOeHG6kdsb2S', 1, NULL, 0, 1, '2022-01-08 08:05:18', '2022-01-10 08:17:15'),
(51, 'DarrylDep', 'DarrylDep', 'monicalee923@yahoo.com', 0, 0, NULL, '$2y$10$LWUyNx0NGsiUBRYnZZBnCuIehs6K9wfYD6vWfBT6c3/pfQ7CiNLZS', 0, NULL, 0, 1, '2022-01-08 08:06:05', '2022-01-10 08:43:17'),
(52, 'Jamagold', 'Jamagold', 'naijabestvideos@gmail.com', 0, 0, NULL, '$2y$10$stGCiHgvgV6mNt151MrnnumoyT6AhlBfXYsoW/LsAgBg/PA6ODyga', 1, NULL, 0, 1, '2022-01-08 08:06:56', '2022-01-10 08:27:43'),
(53, 'Richard Kwabena Rhule', 'Opeerhule', 'trippleeffezstudios@gmail.com', 0, 0, NULL, '$2y$10$Bi2dW5KwKG9LZ14zKiO13e/fYuKwZCOXsCdQPNNTc9qP1CE2sVaZS', 1, NULL, 0, 1, '2022-01-08 08:07:35', '2022-01-10 08:34:10'),
(54, 'Zamrama', 'Zamrama', 'zamramarecords58@gmail.com', 0, 0, NULL, '$2y$10$4MSRCHo278EOei.I424rru/wRCKxiVAqCZ.dNO0asQ1xDWvvswwDm', 1, NULL, 0, 1, '2022-01-08 08:08:28', '2022-01-10 08:37:46'),
(55, 'Rajni', 'Rajni', 'rajnish.codedrill@gmail.com', 0, 0, NULL, '$2y$10$weoaGSUBLm7a1XvJzoLMaOXf6ZxduMqeiMDtQMfftRDYmP2qFXsCC', 1, NULL, 0, 1, '2022-01-08 08:09:18', '2022-01-10 08:40:27'),
(56, NULL, 'ninexus', 'ninexus@yahoo.com', 0, 0, NULL, '$2y$10$yAVzR/2k8hYjEHHq2dr8kO0jugqWCZ4z0lvNr5f1f015r9csOpVl2', 1, NULL, 0, 0, '2022-01-08 08:10:12', '2022-01-08 08:10:12');

-- --------------------------------------------------------

--
-- Table structure for table `user_detail`
--

DROP TABLE IF EXISTS `user_detail`;
CREATE TABLE `user_detail` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `business_name` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `skills` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '(DC2Type:json)',
  `skill_level` varchar(12) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `services` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '(DC2Type:json)',
  `resume` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `websites` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '(DC2Type:json)',
  `preferred_project_type` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '1 = Paid, 2 = Deferred, 3 = Profit Share, 4 = Low-Pay, 5 = Expenses Only(DC2Type:json)',
  `country` int(11) NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city_or_province` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `postal_code` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telephone` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `equipment` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_links` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT '(DC2Type:json)',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_detail`
--

INSERT INTO `user_detail` (`id`, `user_id`, `image`, `business_name`, `skills`, `skill_level`, `services`, `resume`, `websites`, `preferred_project_type`, `country`, `address`, `city_or_province`, `postal_code`, `telephone`, `equipment`, `video_links`, `created_at`, `updated_at`) VALUES
(7, 12, '1644089343.jpg', NULL, '[\"32\"]', 'Professional', NULL, NULL, '[null]', '[\"1\",\"2\"]', 75, NULL, 'Shimla', NULL, '1234567890', NULL, '[null]', '2021-08-23 02:15:27', '2022-02-05 19:29:04'),
(10, 15, '', 'The Best Cookie Co', NULL, NULL, '[\"1\",\"2\"]', 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Maxime cupiditate ad nam nisi laboriosam voluptas vero exercitationem ex odit facere tenetur aspernatur repellat, quisquam necessitatibus dolor porro doloribus quam vitae?', '[null]', 'null', 75, '123 Street', 'Shimla', NULL, '1234567899', 'Cameras, Lights,  Sound recording equipments', '[null]', '2021-09-03 01:58:18', '2021-09-30 11:56:54'),
(11, 16, '', NULL, '[\"9\",\"12\"]', 'Professional', NULL, NULL, '[null]', '[null]', 75, NULL, 'Shimla H.P.', NULL, '1234567890', NULL, '[null]', '2021-09-14 01:24:33', '2021-10-01 11:02:50'),
(12, 18, '1641640283.jpg', NULL, '[\"45\",\"151\",\"25\"]', 'Professional', NULL, 'Ishmael Annobil is a London-based film producer, director, screenwriter, cinematographer, poet, critic, photographer, emblemist, drummer and digital composer. Born in Accra, Ghana, in 1958, Ishmael started writing poetry at the age of eleven, and entered journalism soon after high school. He has lived in Southern Sudan and Kenya, where he performed his acclaimed poetry show, Criers on the Thresholds of Reality, for the homeless. He came to London, in 1983, as the correspondent of a Kenyan magazine. In 1987 he moved with his family to Wales, where he lived for eleven years, and founded the international poetry festival, Iolo’s Children, and Wales’ first serious arts publication, Circa21 Newspaper.', '[\"http:\\/\\/www.stonedog.info\\/\",\"http:\\/\\/www.chiaroscuromagazine.com\"]', '[\"3\"]', 187, '60 Swinley House, Redhill Street', 'London', 'NW1 4BB', '7491333424', NULL, '[\"https:\\/\\/www.youtube.com\\/watch\"]', '2022-01-08 10:55:34', '2022-01-08 11:13:33'),
(13, 20, NULL, NULL, '[\"45\"]', 'Professional', NULL, NULL, '[null]', '[null]', 64, NULL, 'Accra', NULL, '00000000', NULL, '[null]', '2022-01-08 11:21:15', '2022-01-08 11:21:15'),
(14, 21, NULL, NULL, '[\"45\",\"151\"]', 'Professional', NULL, NULL, '[null]', '[null]', 64, NULL, 'Kumasi', NULL, '000000000', NULL, '[null]', '2022-01-08 11:23:52', '2022-01-08 11:23:52'),
(15, 22, NULL, NULL, '[\"90\"]', 'Professional', NULL, NULL, '[null]', '[null]', 187, NULL, 'London', NULL, '00000000', NULL, '[null]', '2022-01-08 11:27:57', '2022-01-08 11:27:57'),
(16, 23, '1641641488.jpg', NULL, '[\"90\"]', 'Professional', NULL, NULL, '[null]', '[null]', 187, NULL, 'London', NULL, '7450181999', NULL, '[null]', '2022-01-08 11:31:28', '2022-01-08 11:31:28'),
(17, 24, '1641641790.jpg', NULL, '[\"91\",\"89\"]', 'Professional', NULL, NULL, '[null]', '[null]', 161, NULL, 'Northwest', '2745', '797888805', NULL, '[null]', '2022-01-08 11:35:23', '2022-01-08 11:36:30'),
(18, 25, NULL, NULL, '[\"94\"]', 'Professional', NULL, NULL, '[null]', '[null]', 64, NULL, 'Unknown', NULL, '000000000', NULL, '[null]', '2022-01-08 11:39:11', '2022-01-08 11:39:11'),
(19, 26, NULL, NULL, '[\"26\",\"47\"]', 'Professional', NULL, NULL, '[null]', '[null]', 64, NULL, 'Kumasi, Ashanti Region', '233', '207442020', NULL, '[null]', '2022-01-08 11:41:41', '2022-01-08 11:41:41'),
(20, 27, NULL, NULL, '[\"4\"]', 'Student', NULL, NULL, '[null]', '[null]', 187, NULL, 'London', 'CR07lE', '07877725007', NULL, '[null]', '2022-01-08 11:44:19', '2022-01-08 11:44:19'),
(21, 28, NULL, NULL, '[\"50\",\"45\",\"94\"]', 'Professional', NULL, 'Albert specializes in Documentary Filmmaking, Docu-Dramas, Infomercials and Corporate Video Productions with the ultimate desire to make more meaningful and significant contributions to the general development and growth of Ghanaian and African society. He is also a well-known voice-over artist who has helped advertise and project some of Ghana`s most iconic brands.', '[null]', '[null]', 64, '#J11/8 Jungle Close, Teshie-Nungua Estates', 'Accra', '233', '0208111522', 'Nikon D7100 Camera, NL Post Production Editing Bench with Adobe Creative Suite', '[null]', '2022-01-08 11:49:26', '2022-01-08 11:49:26'),
(22, 29, NULL, NULL, '[\"69\"]', 'Professional', NULL, NULL, '[null]', '[null]', 187, NULL, 'Unknown', NULL, '00000000', NULL, '[null]', '2022-01-08 11:51:45', '2022-01-08 11:51:45'),
(23, 30, NULL, NULL, '[\"50\"]', 'Professional', NULL, NULL, '[null]', '[null]', 187, NULL, 'Unknown', NULL, '00000000', NULL, '[null]', '2022-01-08 11:53:06', '2022-01-08 11:53:06'),
(24, 31, NULL, NULL, '[\"26\"]', 'Professional', NULL, NULL, '[null]', '[null]', 187, NULL, 'Unknown', NULL, '00000000', NULL, '[null]', '2022-01-08 11:54:13', '2022-01-08 11:54:13'),
(25, 32, '1641643174.png', NULL, '[\"94\",\"97\"]', 'Professional', NULL, NULL, '[\"http:\\/\\/imagefactory-maroc.com\\/\"]', '[null]', 116, NULL, 'Casablanca', NULL, '643591136', NULL, '[\"http:\\/\\/imagefactory-maroc.com\\/\"]', '2022-01-08 11:59:34', '2022-01-08 11:59:34'),
(26, 33, '1641643454.jpg', NULL, '[\"34\",\"12\"]', 'Professional', NULL, 'Ray Lema is born in DRC-CONGO and currently lives in Paris (France). He\'s a composer, pianist, singer and multi-instrumentist. He has released more then 20 album and has won several awards for hi career. He has signed numerous soundtracks for the cinema and the theater. His last movie tracks was for \"Bienvenue au Gondwana\" directed by Mamane. He performs worldwide on stage solo piano, with his jazz band or string quartet and is frequently invited by symphony orchestra to play his musics.', '[\"http:\\/\\/www.raylema.com\\/\"]', '[null]', 59, '25 RUE TROUSSEAU', 'Paris', '75011', '663534800', NULL, '[\"https:\\/\\/vimeo.com\\/7216324\",\"https:\\/\\/vimeo.com\\/239993940\",\"https:\\/\\/vimeo.com\\/172716470\"]', '2022-01-08 12:04:14', '2022-01-08 12:04:14'),
(27, 34, NULL, NULL, '[\"55\",\"62\",\"11\",\"45\"]', 'Professional', NULL, NULL, '[null]', '[null]', 105, NULL, 'Bamako', NULL, '56565660', NULL, '[null]', '2022-01-08 12:08:30', '2022-01-08 12:08:30'),
(28, 35, NULL, NULL, '[\"90\",\"26\"]', 'Professional', NULL, NULL, '[null]', '[null]', 64, NULL, 'Unknown', NULL, '00000000', NULL, '[null]', '2022-01-08 12:10:44', '2022-01-08 12:10:44'),
(29, 38, NULL, NULL, '[\"45\"]', 'Professional', NULL, NULL, '[null]', '[null]', 197, NULL, 'Unknown', NULL, '00000000', NULL, '[null]', '2022-01-08 12:12:50', '2022-01-08 12:12:50'),
(30, 39, NULL, NULL, '[\"137\",\"19\",\"17\"]', 'Professional', NULL, NULL, '[\"http:\\/\\/www.ggjgtkk.com\\/\"]', '[\"2\"]', 75, 'No 19B, Azad Nagar, 2nd Street, lic colony', 'Hyderabad', '620021', '9500628875', NULL, '[null]', '2022-01-08 12:18:11', '2022-01-08 12:18:11'),
(31, 40, NULL, NULL, '[\"3\"]', 'Professional', NULL, NULL, '[null]', '[null]', 75, NULL, 'Unknown', NULL, '00000000', NULL, '[null]', '2022-01-08 12:19:33', '2022-01-08 12:19:33'),
(32, 41, NULL, NULL, '[\"94\"]', 'Professional', NULL, NULL, '[null]', '[null]', 64, NULL, 'Unknown', NULL, '00000000', NULL, '[null]', '2022-01-08 12:20:40', '2022-01-08 12:20:40'),
(33, 42, '1641644602.jpg', NULL, '[\"25\"]', 'Student', NULL, NULL, '[null]', '[null]', 64, 'Kaneshie #22', 'Accra', '233', '0243211922', NULL, '[null]', '2022-01-08 12:23:22', '2022-01-08 12:23:22'),
(34, 43, NULL, NULL, '[\"12\"]', 'Student', NULL, NULL, '[null]', '[null]', 64, NULL, 'Unknown', NULL, '00000000', NULL, '[null]', '2022-01-08 12:24:36', '2022-01-08 12:24:36'),
(35, 44, NULL, NULL, '[\"45\"]', 'Professional', NULL, NULL, '[null]', '[null]', 64, NULL, 'Unknown', NULL, '00000000', NULL, '[null]', '2022-01-08 12:26:03', '2022-01-08 12:26:03'),
(36, 48, '1641646586.jpg', 'Stonedog Productions', NULL, NULL, '[\"95\",\"94\"]', NULL, '[\"http:\\/\\/www.stonedog.info\"]', 'null', 187, '60 Swinley House, Redhill Street', 'London', 'NW1 4BB', '2073884676', 'Cameras, Lights, Edit Suites, Sound Recording Equipment', '[\"https:\\/\\/www.youtube.com\\/watch?v=jCR9-q9nnrg\",\"https:\\/\\/www.youtube.com\\/watch?v=sy1vKuYT4Hs\",\"https:\\/\\/www.youtube.com\\/watch?v=AJfXi3OAnXQ&t=37s\"]', '2022-01-08 12:56:26', '2022-01-08 13:09:55'),
(37, 50, NULL, 'unknown', NULL, NULL, '[\"1\"]', NULL, '[null]', 'null', 187, NULL, 'Unknown', NULL, '00000000', NULL, '[null]', '2022-01-10 07:54:46', '2022-01-10 07:54:46'),
(38, 52, NULL, 'Jamagold movies prod.plc', NULL, NULL, '[\"95\"]', NULL, '[null]', 'null', 126, NULL, 'Unknown', NULL, '00000000', NULL, '[null]', '2022-01-10 08:27:43', '2022-01-10 08:27:43'),
(39, 53, '1641803650.jpg', 'Tripple Effez Studios', NULL, NULL, '[\"102\",\"54\",\"58\",\"106\"]', NULL, '[null]', 'null', 64, NULL, 'Accra', '23321', '541202379', NULL, '[null]', '2022-01-10 08:34:10', '2022-01-10 08:34:10'),
(40, 54, NULL, 'Zamrama Records', NULL, NULL, '[\"99\"]', NULL, '[null]', 'null', 47, NULL, 'djibouti', NULL, '09984848484', NULL, '[null]', '2022-01-10 08:37:46', '2022-01-10 08:37:46'),
(41, 55, NULL, 'Free', NULL, NULL, '[\"3\"]', NULL, '[null]', 'null', 75, NULL, 'Unknown', NULL, '00000000', NULL, '[null]', '2022-01-10 08:40:27', '2022-01-10 08:40:27'),
(42, 51, NULL, NULL, '[\"1\"]', 'Professional', NULL, NULL, '[null]', '[null]', 187, NULL, 'Unknown', NULL, '00000000', NULL, '[null]', '2022-01-10 08:43:17', '2022-01-10 08:43:17');

-- --------------------------------------------------------

--
-- Table structure for table `videos`
--

DROP TABLE IF EXISTS `videos`;
CREATE TABLE `videos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` tinyint(4) NOT NULL COMMENT '1 = Features, 2 = Music, 3 = Shorts, 4 = Trailers, 5 = Commercials',
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `writer` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `producer` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `director` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dop` date DEFAULT NULL COMMENT 'Date Of Production',
  `is_inactive` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0 = active, 1 = inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `videos`
--

INSERT INTO `videos` (`id`, `user_id`, `title`, `slug`, `type`, `description`, `url`, `writer`, `producer`, `director`, `company`, `dop`, `is_inactive`, `created_at`, `updated_at`) VALUES
(1, 16, 'SARKODIE - RUSH HOUR (OFFICIAL VIDEO)', 'sarkodie-rush-hour-official-video', 2, '<p>Music video by Sarkodie performing \'Rush Hour\'. &nbsp;<br>Video directed by Prince Dovlo.<br>Song produced by Mike Mills.<br>(C) 2018. Sarkcess Music</p><p>OfficialSarkodie:&nbsp;Premiered on 22 Dec 2018</p>', 'https://youtu.be/AvWkQVbMBic', NULL, NULL, 'Prince Dovlo', NULL, '2018-12-22', 0, '2021-10-23 08:11:59', '2021-10-23 08:11:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `casting_and_auditions`
--
ALTER TABLE `casting_and_auditions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `casting_and_auditions_slug_unique` (`slug`),
  ADD KEY `casting_and_auditions_user_id_foreign` (`user_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comments_user_id_foreign` (`user_id`),
  ADD KEY `comments_commentable_id_foreign` (`commentable_id`);

--
-- Indexes for table `community`
--
ALTER TABLE `community`
  ADD PRIMARY KEY (`id`),
  ADD KEY `community_user_id_foreign` (`user_id`);

--
-- Indexes for table `content`
--
ALTER TABLE `content`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `film_jobs`
--
ALTER TABLE `film_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `film_jobs_slug_unique` (`slug`),
  ADD KEY `film_jobs_user_id_foreign` (`user_id`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`),
  ADD KEY `media_user_id_foreign` (`user_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notices`
--
ALTER TABLE `notices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `notices_slug_unique` (`slug`),
  ADD KEY `notices_user_id_foreign` (`user_id`);

--
-- Indexes for table `oauth_access_tokens`
--
ALTER TABLE `oauth_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_access_tokens_user_id_index` (`user_id`);

--
-- Indexes for table `oauth_auth_codes`
--
ALTER TABLE `oauth_auth_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_auth_codes_user_id_index` (`user_id`);

--
-- Indexes for table `oauth_clients`
--
ALTER TABLE `oauth_clients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_clients_user_id_index` (`user_id`);

--
-- Indexes for table `oauth_personal_access_clients`
--
ALTER TABLE `oauth_personal_access_clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `oauth_refresh_tokens`
--
ALTER TABLE `oauth_refresh_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_refresh_tokens_access_token_id_index` (`access_token_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tag_meta`
--
ALTER TABLE `tag_meta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tag_meta_tag_id_foreign` (`tag_id`),
  ADD KEY `tag_meta_user_id_foreign` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- Indexes for table `user_detail`
--
ALTER TABLE `user_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_detail_user_id_foreign` (`user_id`);

--
-- Indexes for table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `videos_slug_unique` (`slug`),
  ADD KEY `videos_user_id_foreign` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `casting_and_auditions`
--
ALTER TABLE `casting_and_auditions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `community`
--
ALTER TABLE `community`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `content`
--
ALTER TABLE `content`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `film_jobs`
--
ALTER TABLE `film_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `notices`
--
ALTER TABLE `notices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `oauth_clients`
--
ALTER TABLE `oauth_clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `oauth_personal_access_clients`
--
ALTER TABLE `oauth_personal_access_clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tag_meta`
--
ALTER TABLE `tag_meta`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `user_detail`
--
ALTER TABLE `user_detail`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `videos`
--
ALTER TABLE `videos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `casting_and_auditions`
--
ALTER TABLE `casting_and_auditions`
  ADD CONSTRAINT `casting_and_auditions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_commentable_id_foreign` FOREIGN KEY (`commentable_id`) REFERENCES `community` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `community`
--
ALTER TABLE `community`
  ADD CONSTRAINT `community_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `film_jobs`
--
ALTER TABLE `film_jobs`
  ADD CONSTRAINT `film_jobs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `media`
--
ALTER TABLE `media`
  ADD CONSTRAINT `media_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notices`
--
ALTER TABLE `notices`
  ADD CONSTRAINT `notices_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tag_meta`
--
ALTER TABLE `tag_meta`
  ADD CONSTRAINT `tag_meta_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tag_meta_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_detail`
--
ALTER TABLE `user_detail`
  ADD CONSTRAINT `user_detail_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `videos`
--
ALTER TABLE `videos`
  ADD CONSTRAINT `videos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
