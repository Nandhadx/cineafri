-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Хост: localhost:3306
-- Время создания: Июн 16 2023 г., 11:59
-- Версия сервера: 10.3.38-MariaDB-0ubuntu0.20.04.1
-- Версия PHP: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `cineafri_beta_db`
--

-- --------------------------------------------------------

--
-- Структура таблицы `advertisement`
--

CREATE TABLE `advertisement` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(20) NOT NULL,
  `image` varchar(20) DEFAULT NULL,
  `page` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT '0 = Film & Tv Jobs, 1 = Casting Calls & Auditions, 2 = Notices, 3 = Community/Discourse, 4 = Community/Advice lounge',
  `position` varchar(15) DEFAULT NULL,
  `is_inactive` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0 = inactive , 1= active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `advertisement`
--

INSERT INTO `advertisement` (`id`, `title`, `image`, `page`, `position`, `is_inactive`, `created_at`, `updated_at`) VALUES
(1, 'Test Ad', '1679127623.jpg', '[\"0\",\"1\"]', 'top', 0, '2023-03-18 08:20:24', '2023-03-18 08:20:24'),
(2, 'Test Ad 2', '1679127859.jpg', '[\"0\",\"1\",\"2\",\"3\",\"4\"]', 'top', 0, '2023-03-18 08:24:19', '2023-03-18 08:24:19');

-- --------------------------------------------------------

--
-- Структура таблицы `casting_and_auditions`
--

CREATE TABLE `casting_and_auditions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(225) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `synopsis` text DEFAULT NULL,
  `details` text DEFAULT NULL,
  `country` int(11) NOT NULL,
  `city` varchar(100) NOT NULL,
  `date` date NOT NULL,
  `contact_name` varchar(40) NOT NULL,
  `contact_email` varchar(60) NOT NULL,
  `contact_telephone` varchar(15) NOT NULL,
  `director` varchar(40) NOT NULL,
  `company` varchar(50) DEFAULT NULL,
  `is_inactive` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0 = active, 1 = inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `casting_and_auditions`
--

INSERT INTO `casting_and_auditions` (`id`, `user_id`, `title`, `slug`, `description`, `synopsis`, `details`, `country`, `city`, `date`, `contact_name`, `contact_email`, `contact_telephone`, `director`, `company`, `is_inactive`, `created_at`, `updated_at`) VALUES
(4, 1, 'ACTOR MUSICIAN WANTED', 'actor-musician-wanted', '<p>The Actor-Musician will play the part of the Narrator during the show. Candidates must be available to attend four days of R+D in Ipswich from Tuesday 24th to Friday 28th October, plus three sharings ...</p>', '<p>Magical Honey is a 45-minute multicultural, participatory dance theatre piece for family audiences. It has originally composed music and a script developed by a talented writer, and uses spoken word, beautiful classical Indian choreography, and magic, to engage the audience with the story as it unfolds. The story revolves around Maya and her meeting with the celestial being Saraswati, who helps her to discover her own magic to overcome a rather frightening foe. The piece has a cast of four people: three dancers and an actor-musician, who plays the violin and plays the part of the Narrator.</p>', '<p>White / European Descent, Black / African Descent, Latino / Hispanic, Asian, South Asian / Indian, Indigenous Peoples, Middle Eastern, Southeast Asian / Pacific Islander, Ethnically Ambiguous / Multiracial</p>', 64, 'Accra', '2022-06-30', 'MR ISHMAEL A ANNOBIL', 'director@stonedog.info', '02073880025', 'Jo Nuew', 'Stonedog Productions', 0, '2022-06-17 11:09:55', '2022-06-17 11:09:55'),
(5, 1, 'DANCING DOLLS', 'dancing-dolls', '<p>Casting \"Drunken Idols,\" a feature film. Original soundtracks for this film are composed and produced by celebrated and well-known musicians in the music industry.&nbsp;<br>&nbsp;</p>', '<p>An aspiring K-pop singer from NYC who considers herself a Nietzschean Überfrau, gets signed onto a major record label headed by a mysterious president. Her life slowly begins to unravel when her dreams are overwhelmed with a series of hideously beautiful and poetic nightmares.</p>', '<p><strong>LOUIE: </strong>Lead, Female, 18-29An attractive and spirited singer who considers herself a Nietzschean Überfrau gets casted by a top Entertainment agency, only to find her life slowly unraveling when the hypnotic realm of Shamanism creeps into her world. Applicant must be able to speak American English. To clarify, Lou is from NYC and must sound like she is from New York.</p><p><strong>Ethnicity:</strong> Asian</p><p>Required Media: Headshot/Photo, Video Reel, Cover Letter<br><strong>Required Skills:</strong> Accents/Dialects: American - General<br>&nbsp;</p><p><strong>MR BANNY: </strong>Supporting, Male, 28-45The director of the record label, Moira Entertainment. He faithfully carries out the orders of the label\'s mysterious president, Mr. X.</p><p>Ethnicity: Asian</p><p>Required Skills: Accents/Dialects: American - General</p><p><strong>IMPORTANT NOTICE: THIS AD IS ONLY FOR TESTING THE SITE. DO NOT APPLY.</strong></p>', 126, 'Lagos', '2022-06-28', 'MR ISHMAEL A ANNOBIL', 'director@stonedog.info', '02073880025', 'Jake Bing', 'Stonedog Productions', 0, '2022-06-17 12:03:26', '2022-06-17 12:03:26'),
(6, 1, 'MOSHEY', 'moshey', '<p>Casting \"Moishe,\" a short film. The film is currently in the final stages of production after a week shooting in Ireland with only a few scenes left to film. We\'re looking for actors to join the current amazing cast. We actively encourage actors from Jewish heritage to apply but it is not essential.</p>', '<p>This film follows the true story of Moishe Gralnick as he is kidnapped from his family and taken from rural Ukraine to a Russian Cantonist institution. He, along with his friends, are tortured in an attempt to force them to convert to Christianity. Despite this, Moishe manages to keep his faith and stay true to his Jewish beliefs. The film explores themes of perseverance, faith and resistance in the face of immense hardship.</p>', '<p><strong><u>Priest: </u></strong><u>Supporting, Male, 30-80</u></p><p>Stern and cold character, the Priest represents the harsh reality of the position that the boys have found themselves in. He\'s a devout Christian, spent his life with the church and believes that without converting to Christianity, the young boys he\'s preaching to, will be damned. While not as violent as the soldiers that surround the boys the Priest comes across as a scary figure. A contrast to our introduction to the Rabbi in early scenes of the film, who presents as dedicated but with a warm smile. Historically, these religious leaders had the highest status in the institutions that the boys were sent to. One day will be spent at a lake, the actor will have to wade into the lake so please only apply if you are a confident swimmer, no swimming required but for health and safety reasons we need someone who is comfortable in water. Second day will be in a church.</p><p>Ethnicity: White / European Descent<br>Required Media: Headshot/Photo</p><p><strong><u>Soldier: </u></strong><u>Background / Extra, Male, 18-40</u></p><p>The soldier roles in our film are incredibly important. Though they are non-speaking roles there is a lot of screen-time. The soldiers are young men of the Russian Empire tasked with training these young Jewish boys for the military. Historically, in the 19th Century, Jews were seen as the lowest rank in society and were constant targets of violence. This shows with our soldiers in silent contempt and hatred. The scenes we are shooting are very intense, they are heavily emotional as the climax of the film. You will be working with child actors so health, safety and mental wellbeing are the foremost concerns. The scene includes some wading into water so please only apply if you are comfortable and able to swim. Equity pay for \'supporting artist\' wages.</p><p>Ethnicity: White / European Descent<br>Required Media: Headshot/Photo<br><br>IMPORTANT NOTICE: THIS AD IS ONLY FOR TESTING THE SITE. DO NOT APPLY.</p>', 82, 'Kingston', '2022-07-22', 'MR ISHMAEL A ANNOBIL', 'director@stonedog.info', '02073880025', 'Nigel Ways', 'Stonedog Productions', 0, '2022-06-17 12:21:03', '2022-06-17 12:21:03'),
(7, 1, 'ILLUSION', 'illusion', '<p><strong>Production Description</strong></p><p>Casting \"Illusion,\" a student film. Production states: \"The overall style of this project is soft sci-fi suspense and the story is roughly about Kevin who has been taking a drug called TR03 due to mental problems. At the same time, he is happily celebrating his third wedding anniversary with his wife Maria. Then, with the appearance of a text message, he begins to suspect that his wife is cheating on him. As he sets out to investigate, he gradually discovers that everything is hidden behind a huge conspiracy. This project will be followed by a number of film festivals.</p><p>IMPORTANT NOTICE: THIS AD IS ONLY FOR TESTING THE SITE. DO NOT APPLY.</p>', '<p>&nbsp;Kevin who has been taking a drug called TR03 due to mental problems, is happily celebrating his third wedding anniversary with his wife Maria, when a text message causes him to suspect that his wife is cheating on him. As he sets out to investigate, he gradually discovers that everything is hidden behind a huge conspiracy</p>', '<p><u>Kevin:&nbsp;Lead, Male, 27-39</u><br>Tough guy type, but with a family man feel.</p><p>Ethnicity:&nbsp;White / European Descent<br>Required Media:&nbsp;Headshot/Photo, Audio or Video Reel<br>&nbsp;<br><u>Maria:&nbsp;Lead, Female, 27-39</u></p><p>Reference to the role of Nicole Kidman\'s Stepford wife.</p><p>Ethnicity:&nbsp;White / European Descent<br><br><u>Mrs. Jones:&nbsp;Lead, All Genders, 35-45</u></p><p>Ethnicity:&nbsp;White / European Descent<br>Required Media:&nbsp;Headshot/Photo, Audio or Video Reel<br><br><u>Yuki:&nbsp;Lead, All Genders, 18+</u></p><p>Ethnicity:&nbsp;White / European Descent<br>Required Media:&nbsp;Headshot/Photo, Audio or Video Reel</p><p>&nbsp;</p><p>IMPORTANT NOTICE: THIS AD IS ONLY FOR TESTING THE SITE. DO NOT APPLY.</p>', 36, 'Shangai', '2022-08-03', 'MR ISHMAEL A ANNOBIL', 'director@stonedog.info', '02073880025', 'Patrick Yo', 'Stonedog Productions', 0, '2022-06-17 12:41:00', '2022-06-17 12:41:00');

-- --------------------------------------------------------

--
-- Структура таблицы `collection_countries`
--

CREATE TABLE `collection_countries` (
  `id` int(3) DEFAULT NULL,
  `country` varchar(32) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Дамп данных таблицы `collection_countries`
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
-- Структура таблицы `collection_notice_category`
--

CREATE TABLE `collection_notice_category` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `categoryName` varchar(33) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `collection_notice_category`
--

INSERT INTO `collection_notice_category` (`id`, `categoryName`) VALUES
(1, 'Collaboration'),
(2, 'Competitions'),
(3, 'Courses'),
(4, 'Festivals'),
(5, 'For Sale & Wanted'),
(6, 'MasterClasses'),
(7, 'Opportunities'),
(8, 'Outreach / Charity'),
(9, 'Premieres'),
(10, 'Screenings'),
(11, 'Workshop'),
(12, 'Conferences'),
(13, 'Seminars');

-- --------------------------------------------------------

--
-- Структура таблицы `collection_video_types`
--

CREATE TABLE `collection_video_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `typeName` varchar(33) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `collection_video_types`
--

INSERT INTO `collection_video_types` (`id`, `typeName`) VALUES
(1, 'Fiction Feature'),
(2, 'Fiction Short'),
(3, 'Documentary Feature'),
(4, 'Documentary Short'),
(5, 'Media Art /Installation'),
(6, 'Music Video'),
(7, 'Commercial'),
(8, 'Public Information'),
(9, 'Trailer');

-- --------------------------------------------------------

--
-- Структура таблицы `comments`
--

CREATE TABLE `comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `comment` text NOT NULL,
  `commentable_id` bigint(20) UNSIGNED NOT NULL,
  `commentable_type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `community`
--

CREATE TABLE `community` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `topic` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category` tinyint(4) NOT NULL COMMENT '1 = Advice Lounge, 2 = Discourse',
  `description` text NOT NULL,
  `is_inactive` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0 = active, 1 = inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `community`
--

INSERT INTO `community` (`id`, `user_id`, `topic`, `slug`, `category`, `description`, `is_inactive`, `created_at`, `updated_at`) VALUES
(2, 1, 'WOMEN IN THE FILM INDUSTRY', 'women-in-the-film-industry', 2, '<p>Are African women being sidelined in the burgeoning African film renaissance??</p>', 0, '2022-07-06 01:43:26', '2022-07-16 13:04:03');

-- --------------------------------------------------------

--
-- Структура таблицы `content`
--

CREATE TABLE `content` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page_name` varchar(60) NOT NULL,
  `page_title` varchar(255) NOT NULL,
  `meta_description` text DEFAULT NULL,
  `keywords` text DEFAULT NULL,
  `body_intro` text DEFAULT NULL,
  `body_main` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `content`
--

INSERT INTO `content` (`id`, `page_name`, `page_title`, `meta_description`, `keywords`, `body_intro`, `body_main`, `created_at`, `updated_at`) VALUES
(1, 'about', 'The  Founder', 'CineAfri was founded by Ishmael Annobil, the London-based poet, filmmaker, journalist, digital composer. Born in Accra, Ghana, in 1958, Ishmael started writing poetry at the age of 11, and entered journalism soon after high school. He has directed several keynote art documentaries, including Hornsleth: Product of Love, Kenji Yoshida: Artist of the Soul; and In the Presence of Awe: The Transvangarde.', NULL, '<p style=\"font-size: 16px;\">CINEAFRI IS A DYNAMIC NETWORK DEDICATED TO AFRICAN FILMMAKING.</p><p style=\"font-size: 16px;\">IT IS THE ULTIMATE CREATIVE HUB, WHERE FILMMAKERS AND RELATED COMPANIES REACH OUT TO EACH OTHER;</p><p style=\"font-size: 16px;\">RECRUIT AND OFFER TALENT, SKILLS AND FACILITIES; AND SHARE THEIR VIDEOS AND NEWS WITH THEIR FANS.</p><p style=\"font-size: 16px;\"><br></p><p style=\"font-size: 16px;\">CINEAFRI FILLS A HUGE GAP IN THE AFRICAN FILMMAKING WORLD — IT REFLECTS PROUDLY THE GIANTS STRIDES AFRICAN FILMMAKING IS MAKING AGAINST ALL ODDS, AND HELPS ITS MEMBERS DEVELOP A SOLID SENSE OF PLACE</p><p style=\"font-size: 16px;\">IN THIS EXCITING INDUSTRY, LOCALLY AND INTERNATIONALLY.</p><p style=\"font-size: 16px;\"><br></p><p style=\"font-size: 16px;\">MEMBERS ARE LISTED ACCORDING TO THEIR SKILLSET AND GEOGRAPHICAL LOCATION, WITH DETAILED INFO ABOUT THEIR WORK, SERVICES &amp; FACILITIES, CURRENT AND PAST PROJECTS AND ACCOMPLISHMENTS,</p><p style=\"font-size: 16px;\">AND THE KINDS OF COLLABORATION THEY ARE INTERESTED IN.</p><p style=\"font-size: 16px;\"><br></p><p style=\"font-size: 16px;\">MEMBERSHIP IS OPEN TO ANYONE WORKING IN (OR HOPING TO WORK IN) THE AFRICAN FILM AND VIDEO MAKING</p><p style=\"font-size: 16px;\">IN ANY CAPACITY, REGARDLESS OF LOCATION, NATIONALITY, EDUCATION, OR AGE.</p><p style=\"font-size: 16px;\">AFTER ALL, FILMMAKING IS THE LANGUAGE OF TOGETHERNESS.</p><p style=\"font-size: 16px;\"><br></p><p style=\"font-size: 16px;\">LIKE ALL CREATIVE COMMUNITIES, CINEAFRI ENCOURAGES ITS MEMBERS TO PLAY ACTIVE PARTS IN ITS WORK</p><p style=\"font-size: 16px;\">AND SPREAD THE WORD, AS STAKEHOLDERS IN THE DEVELOPMENT OF FILMMAKING</p><p style=\"font-size: 16px;\">ON THE MOST CREATIVE CONTINENT ON EARTH.</p><p style=\"font-size: 16px;\"><br></p><p style=\"font-size: 16px;\">MEMBERS CAN POST JOB AND CASTING ADVERTS, VIDEOS, NEWS, AND NOTICES FOR FREE!</p><p style=\"font-size: 16px;\">NON-MEMBERS AND FILM FANS CAN WATCH ALL VIDEOS, READ THE NEWS, AND BROWSE OUR JOB ADS FOR FREE!</p><p style=\"font-size: 16px;\">MEMBERSHIP IS FREE!</p><p style=\"font-size: 16px;\"><br></p><p style=\"font-size: 16px; text-align: center;\"><a href=\"https://beta.cineafri.com/join-cineafri\">JOIN NOW</a></p>', '<h1 style=\"text-align: center; \">THE FOUNDER</h1><p>CineAfric was founded by Ishmael Annobil, the London-based poet, multi-award winning filmmaker, journalist, digital composer. Born in Accra, Ghana, in 1958, Ishmael started writing poetry at the age of 11, and entered journalism soon after high school. He has directed several keynote art documentaries, including <i>Hornsleth: Product of Love</i>, <i>Kenji Yoshida: Artist of the Soul</i>; and <i>In the Presence of Awe: The Transvangarde</i>. He is currently filming <i>Linda Karshan: Choreographing the Page</i>, a definitive documentary on one of America’s greatest minimalist artists. His surreal fictional feature, <i>Salamander Walks</i>, is currently in post, and his forthcoming fictional films include <i>Icarus</i>, and <i>Drosophila</i>, a psychological thriller. He has lived in Sudan and Kenya, where he performed his acclaimed poetry show, Criers on the Thresholds of Reality. He is the founder of the Welsh poetry festival, Iolo’s Children, and Wales’ first serious arts journal, <i>Circa21 Newspaper</i>. A master photographer, and pioneer of important low-light techniques, Ishmael’s photography has been published in prominent publications, including The Independent Newspaper, and the prestigious French magazine M3. Recently anthologised in Another English (The Poetry Foundation, America), Ishmael has published two books of poetry namely Seven Horn <i>Elegy</i> and <i>Ethiop</i>, and one music album, <i>Zingliwu</i>. He is also the founder/editor of <i>Chiaroscuro Magazine</i>, the online art and design journal (www.chiaroscuromagazine.com), and Stonedog Productions, a London-based film collective. Ishmael attended Christian Methodist Secondary School (Ghana), studied Social Anthropology extramurally at Goldsmith’s College, London, and undertook a PgDip in Visual Communications at West Herts College.<b><br></b><a href=\"http://www.stonedog.info\" target=\"_blank\" style=\"font-size: 1rem; font-weight: 400; text-align: center; font-family: sans-serif; background-color: rgb(255, 255, 255);\">www.stonedog.info</a><span style=\"font-size: 1rem; text-align: center;\"> | </span><a href=\"https://covid19conversation.info/\" target=\"_blank\">covid19conversation.info</a><a href=\"http://www.chiaroscuromagazine.com/\" target=\"_blank\" style=\"font-size: 1rem; font-weight: 400; text-align: center; font-family: sans-serif; background-color: rgb(255, 255, 255);\"></a>&nbsp;<span style=\"font-size: 1rem; text-align: center;\">|&nbsp;</span><a href=\"http://www.chiaroscuromagazine.com/\" target=\"_blank\" style=\"font-family: sans-serif; font-size: 1rem; font-weight: 400; background-color: rgb(255, 255, 255); text-align: center;\">www.chiaroscuromagazine.com</a></p><p><br></p><h1 style=\"text-align: center; \">THE DEVELOPER</h1><p><span class=\"dev\">RUZANNA HOVASAPYAN:</span> CineAfri was originally developed in Drupalby Ruzanna Hovasapyan, a developer noted for her refined aesthetics and no-nonsense, user-friendly functionality. An Armenian by birth, Ruzanna has developed most of Ishmael’s major web-based projects to date, including the renowned arts publication, Chiaroscuro Magazine. A photographer and intrepid traveller, Ruzanna fell in love with Africa during a visit to Kenya, and she views CineAfri as an opportunity to contribute something special to the continents development.</p><p><span class=\"dev\">PAWAN SHARMA (NINEXUS SOLUTIONS):</span> CineAfri was redeveloped from the bottom up in ‘Laravel’ by India-based Ninexus Solutions, led by Pawan Sharma. The redevelopment entailed a perfect replication of the original design, enhanced security, and foolproof admin and userfriendly functionalities not possible on Drupal. Pawan has an uncanny marketing nous, and a keen nose for troubleshooting, apart from his ability to simplify complex processes and matrixes forthe sake of user comfort and accessibility. He is also an organic farmer, high altitude Himalayan trekker, and photographer in his spare time.<br><a href=\"https://www.ninexus.com\" target=\"_blank\" style=\"font-size: 1rem; font-weight: 400; text-align: center; font-family: sans-serif; background-color: rgb(255, 255, 255);\">www.ninexus.com</a></p>', '2021-11-18 10:30:56', '2023-02-07 13:43:40'),
(2, 'terms', 'Usage Terms/ Privacy & Security Policies', 'Usage terms and conditions.', NULL, NULL, '<p style=\"text-align: center; \"><strong>Usage terms and conditions</strong></p>\r\n                        <p>Welcome to CINEAFRI. If you continue to browse and use this website, you are agreeing to comply with and be bound by the following terms and conditions of use, which together with our privacy policy govern CINEAFRI’s relationship with you in relation to this website. If you disagree with any part of these terms and conditions, please do not use our website. The term \'CINEAFRI’ or ‘us’ or ‘we’ refers to the owner of the website whose registered office is 60 Swinley House, Redhill Street, London NW1 4BB. The term ‘you’ refers to the user or viewer of our website.</p>\r\n                        <p><b>The use of this website is subject to the following terms of use:</b></p><ul><li>You agree to never publish in any part of Cineafri&nbsp;<span id=\"docs-internal-guid-9905df47-7fff-f99b-1991-d693c9ad54ba\"><span style=\"font-variant-numeric: normal; font-variant-east-asian: normal; vertical-align: baseline;\">pornographic material, ads for pornography or production of the same, prostitution, lewd and salacious content; racist, misogynistic, ageist and discriminatory material of any sort; anything that glorifies the exploitation and physical or financial and psychological abuse of fellow humans or any life form; libel, slander, abuse, and extreme political views, and trolling.</span></span></li><li>Child actors and artists cannot join or apply for Film &amp; TV Jobs, Casting Calls and Auditions, Notices, or engage in Community activity without the supervision of a Guardian, who will also be responsible for the verification of the child\'s Cineafri Membership application. Any advertisement for child practitioners MUST insist on the physical presence, supervision and agency of a Guardian during every part of the production process in which the child is or will be engaged.&nbsp;</li><li>The content of the pages of this website is for your general information and use only. It is subject to change without notice.</li>\r\n                            <li> Neither we nor any third parties provide any warranty or guarantee as to the accuracy, timeliness, performance, completeness or suitability of the information and materials found or offered on this website for any particular purpose. You acknowledge that such information and materials may contain inaccuracies or errors and we expressly exclude liability for any such inaccuracies or errors to the fullest extent permitted by law.</li>\r\n                            <li>Your use of any information or materials on this website is entirely at your own risk, for which we shall not be liable. It shall be your own responsibility to ensure that any products, services or information available through this website meet your specific requirements.</li>\r\n                            <li>This website contains material which is owned by or licensed to us. This material includes, but is not limited to the design, layout, look, appearance and graphics. Reproduction is prohibited other than in accordance with the copyright notice, which forms part of these terms and conditions.</li>\r\n                            <li> All trademarks reproduced in this website, which are not the property of, or licensed to the operator, are acknowledged on the website.</li>\r\n                            <li>Unauthorised use of this website may give rise to a claim for damages and/or prosecution.</li>\r\n                            <li>From time to time, this website may also include links to other websites. These links are provided for your convenience to provide further information. They do not signify that we endorse the website(s). We have no responsibility for the content of the linked website(s).</li>\r\n                            <li>Your use of this website and any dispute arising out of such use of the website is subject to the laws of England, Northern Ireland, Scotland and Wales, and internationally ratified laws an conventions governing and pertaining to the web and the publishing at large.</li>\r\n                        </ul>\r\n                        <p style=\"text-align: center; \"><strong>Privacy Policy</strong></p>\r\n                        <p>This privacy policy sets out how CINEAFRI uses and protects any information that you give CINEAFRI when you use this website. CINEAFRI is committed to ensuring that your privacy is protected. Should we ask you to provide certain information by which you can be identified when using this website, then you can be assured that it will only be used in accordance with this privacy statement. CINEAFRI may change this policy from time to time by updating this page. You should check this page from time to time to ensure that you are happy with any changes. This policy is effective from 11 August 2010.</p>\r\n                        <p style=\"text-align: center; \"><strong>What we collect</strong></p>\r\n                        <p>We may collect the following information:</p>\r\n                        <ul>\r\n                            <li>name and job title</li>\r\n                            <li>contact information including email address</li>\r\n                            <li>demographic information such as postcode, preferences and interests</li>\r\n                            <li>\r\n                                other information relevant to newsletters and customer surveys. What we do with the information we gather We require this information to understand your needs and provide you with a better service, and in particular for the following reasons:\r\n                                <ul>\r\n                                    <li>Internal record keeping.</li>\r\n                                    <li>We may use the information to improve our products and services.</li>\r\n                                    <li>We may periodically send you with your prior consent newsletters about new developments on our site, our services, and news stories related to the film industry using the email address which you have provided.</li>\r\n                                    <li>From time to time, we may also use your information to contact you for market research purposes. We may contact you by email, phone, fax or mail. We may use the information to customise the website according to your interests.</li>\r\n                                </ul>\r\n                            </li>\r\n                        </ul>\r\n                        <p style=\"text-align: center; \"><strong>Security</strong></p>\r\n                        <p>We are committed to ensuring that your information is secure. In order to prevent unauthorised access or disclosure, we have put in place suitable physical, electronic and managerial procedures to safeguard and secure the information we collect online.</p>\r\n                        <p style=\"text-align: center; \"><strong>How we use cookies</strong></p>\r\n                        <p>A cookie is a small file which asks permission to be placed on your computer\'s hard drive. Once you agree, the file is added and the cookie helps analyse web traffic or lets you know when you visit a particular site. Cookies allow web applications to respond to you as an individual. The web application can tailor its operations to your needs, likes and dislikes by gathering and remembering information about your preferences. We use traffic log cookies to identify which pages are being used. This helps us analyse data about web page traffic and improve our website in order to tailor it to customer needs. We only use this information for statistical analysis purposes and then the data is removed from the system. Overall, cookies help us provide you with a better website, by enabling us to monitor which pages you find useful and which you do not. A cookie in no way gives us access to your computer or any information about you, other than the data you choose to share with us. You can choose to accept or decline cookies. Most web browsers automatically accept cookies, but you can usually modify your browser setting to decline cookies if you prefer. This may prevent you from taking full advantage of the website.</p>\r\n                        <p style=\"text-align: center; \"><strong>Links to other websites</strong></p>\r\n                        <p>Our website may contain links to other websites of interest. However, once you have used these links to leave our site, you should note that we do not have any control over that other website. Therefore, we cannot be responsible for the protection and privacy of any information which you provide whilst visiting such sites and such sites are not governed by this privacy statement. You should exercise caution and look at the privacy statement applicable to the website in question.</p>\r\n                        <p style=\"text-align: center; \"><strong>Controlling your personal information</strong></p>\r\n                        <p>You may choose to restrict the collection or use of your personal information in the following ways:</p>\r\n                        <ul>\r\n                            <li>whenever you are asked to fill in a form on the website, look for the box that you can click to indicate that you do not want the information to be used by anybody for direct marketing purposes</li>\r\n                            <li>if you have previously agreed to us using your personal information for direct marketing purposes, you may change your mind at any time by writing to or emailing us at <a class=\"unique\" href=\"mailto:admin@cineafric.com\">admin@cineafric.com</a> We will not sell, distribute or lease your personal information to third parties. We will not use your personal information to send you promotional information about third parties.</li>\r\n                        </ul>\r\n                        <p>You may request details of personal information which we hold about you under the Data Protection Act 1998. A small fee will be payable. If you would like a copy of the information held on you please write to CINEAFRI, 60 Swinley House, Redhill Street, London NW1 4BB. If you believe that any information we are holding on you is incorrect or incomplete, please write to or email us as soon as possible, at the above address. We will promptly correct any information found to be incorrect.</p>\r\n                        <p style=\"text-align: center; \"><strong>CINEAFRI disclaimer</strong></p>\r\n                        <p>The information contained in this website is for general information purposes only. The information is provided by Cineafri and while we endeavour to keep the information up to date and correct, we make no representations or warranties of any kind, express or implied, about the completeness, accuracy, reliability, suitability or availability with respect to the website or the information, products, services, or related graphics contained on the website for any purpose. Any reliance you place on such information is therefore strictly at your own risk. In no event will we be liable for any loss or damage including without limitation, indirect or consequential loss or damage, or any loss or damage whatsoever arising from loss of data or profits arising out of, or in connection with, the use of this website.</p>\r\n                        <p>Through this website you are able to link to other websites which are not under the control of Cineafri. We have no control over the nature, content and availability of those sites. The inclusion of any links does not necessarily imply a recommendation or endorse the views expressed within them.</p>\r\n                        <p>Every effort is made to keep the website up and running smoothly. However, Cineafri takes no responsibility for, and will not be liable for, the website being temporarily unavailable due to technical issues beyond our control.</p>', '2022-02-09 01:30:53', '2022-08-07 02:27:42');

-- --------------------------------------------------------

--
-- Структура таблицы `failed_jobs`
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
-- Структура таблицы `film_jobs`
--

CREATE TABLE `film_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(225) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `synopsis` text NOT NULL,
  `skill` int(11) NOT NULL,
  `other_skill_name` varchar(33) DEFAULT NULL,
  `country` int(11) NOT NULL,
  `location` varchar(100) NOT NULL,
  `duration` tinyint(4) NOT NULL COMMENT '1 = One Off, 2 = On-going, 3 = Permanent',
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `fee_type` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `contact_name` varchar(40) NOT NULL,
  `contact_email` varchar(60) NOT NULL,
  `contact_telephone` varchar(15) NOT NULL,
  `show_email` tinyint(4) NOT NULL DEFAULT 0,
  `show_tel` tinyint(4) NOT NULL DEFAULT 0,
  `director` varchar(40) DEFAULT NULL,
  `company` varchar(50) DEFAULT NULL,
  `is_inactive` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0 = active, 1 = inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `film_jobs`
--

INSERT INTO `film_jobs` (`id`, `user_id`, `title`, `slug`, `description`, `synopsis`, `skill`, `other_skill_name`, `country`, `location`, `duration`, `start_date`, `end_date`, `fee_type`, `contact_name`, `contact_email`, `contact_telephone`, `show_email`, `show_tel`, `director`, `company`, `is_inactive`, `created_at`, `updated_at`) VALUES
(4, 1, 'STUDIO ASSISTANT - TV FILM', 'studio-assistant-tv-film-2', '<p><br><strong>(IMPORTANT NOTICE: THIS AD IS ONLY FOR TESTING THE SITE. DO NOT APPLY.)</strong></p><p>This is a great opportunity to develop your career working in archive television and film. This position would suit someone already experienced working in a similar role, keen to learn new skills and build on your existing skill set. You will be joining a small in-house post-production team where creativeness and talent is recognised and rewarded.</p><p>Priding themselves on delivering the best customer experience possible, because some of the projects they work on are so much more than DVD or Blu-ray – they are nostalgia, creating memories etc.</p><p>Being part of a small studio team also means you will get involved in many things, like being trained in First Aid or helping in other areas of the business, as and when needed.</p><p>As our client enters their 25th year as an independent media label, now really is an exciting time to join their company, so if you have as much passion for film as these guys do, they would love to hear from you.<br><br>You will need a minimum of 12 months’ experience in video/audio quality control</p><p>Working experience and knowledge of Abode CC, including Photoshop, Premiere and Audition – would be an advantage</p><p>Possess excellent attention to detail – able to spot issues quickly</p><p>Have good understanding of TV formats and standards</p><p>Able to work as part of a team and on your own initiative – willing to muck in</p><p>Willing and keen to learn</p><p>Able and interested in keeping an eye on new technologies in this industry</p><p><strong>What the role involves:</strong></p><p>The role will involve a mix of duties which fall into two areas, as outlined below:<br><br><strong>Primary:</strong></p><p>* &nbsp;Visual and audio quality control and subtitle material<br>* &nbsp;Testing menu and navigation for DVD and Blu-ray discs<br>* &nbsp;Detail reporting of errors and anomalies<br>* &nbsp;Capturing video from a multitude of different tape formats<br>* &nbsp;Uploading video files to Amazon, iTunes, and VoD platforms as well as distributors with the specific pre-sets<br>* &nbsp;Administration of tape and file library including logging of material</p>', '<p>As our client enters their 25th year as an independent media label, now really is an exciting time to join their company, so if you have as much passion for film as these guys do, they would love to hear from you.</p>', 18, NULL, 42, 'Havana', 3, '2022-06-30', NULL, '[\"1\"]', 'Ishmael Annobil', 'director@stonedog.info', '02073884676', 0, 1, 'Hans Freidman', 'TV Sport Ltd', 0, '2022-06-17 20:46:44', '2022-07-13 12:59:39'),
(5, 1, 'FILM PRODUCER INTERNSHIP', 'film-producer-internship', '<p>&nbsp;</p><p><strong>(IMPORTANT NOTICE: THIS AD IS ONLY FOR TESTING THE SITE. DO NOT APPLY.)</strong></p><p>We are looking for talents to join us in our creative and film department.</p><p><strong>Responsibilities:</strong><br><br>* Propose, research, and draft video concepts for our social media accounts and brand partnerships</p><p>* Produce and edit a variety of videos across our YouTube Channel and platform</p><p>* Work with PR and Content/Community teams to brainstorm fresh and creative video ideas for improved engagement</p><p>* Video production workflow for to promote best practices and standards</p><p>Video/Film Production On-set management and assistant</p><p><strong>Desired Skills and Experience:</strong><br><br><strong>* </strong>Diploma in Media and Communications, or equivalent work experience in video or film production</p><p>* Experience with creative software (Adobe effects, Photoshop and illustrator)</p><p>* Able to edit on Adobe Premiere Pro</p><p>* Experience with basic audio editing is a plus (Adobe Audition)</p><p>* Strong work ethics, discipline, and willingness to learn</p>', '<p>This is a great opportunity to develop your career working in archive television and film. This position would suit someone already experienced working in a similar role, keen to learn new skills and build on your existing skill set. You will be joining a small in-house post-production team where creativeness and talent is recognised and rewarded.</p><p>Priding themselves on delivering the best customer experience possible, because some of the projects they work on are so much more than DVD or Blu-ray – they are nostalgia, creating memories etc.</p><p>Being part of a small studio team also means you will get involved in many things, like being trained in First Aid or helping in other areas of the business, as and when needed.</p><p>As our client enters their 25th year as an independent media label, now really is an exciting time to join their company, so if you have as much passion for film as these guys do, they would love to hear from you.</p><p><br>&nbsp;</p>', 96, NULL, 13, 'Manama', 2, '2022-07-25', NULL, '[\"1\"]', 'Ishmael Annobil', 'director@stonedog.info', '02073884676', 1, 0, 'Joseph Mann', 'Stonedog Productions', 0, '2022-06-17 21:01:04', '2022-06-17 21:01:04'),
(6, 1, 'VIDEOGRAPHER', 'videographer', '<p>&nbsp;</p><p>IMPORTANT NOTICE: THIS AD IS ONLY FOR TESTING THE SITE. DO NOT APPLY.</p><p>GANS are looking for an in-house videographer to produce content for ONQOR and our clients. We are looking for someone to produce regular video content about the company &amp; the people in it to document our journey over time &amp; to showcase all the services we offer as a company. The job would require experience in video production and editing, with experience using the full Adobe video editing suite.</p><p><br><strong>The Role</strong><br><br>Record work GANS Media to produce video content for clients based on specific content style</p><p>Be able to film and edit creatively and turn around work at a good rate</p><p>Bring new content ideas to the table to help promote the business</p><p>Film events &amp; talks the company perform across the country</p><p>Work closely with GANS Marketing to produce creative content &amp; various short form content to promote video work across social platforms.</p><p>Use Rev.com to produce subtitles for every video</p><p>Become an integral member of the GANS team</p><p><strong>Key Requirements</strong></p><p>Experienced in video production &amp; editing (at least 1 years experience in video production)</p><p>*An excellent communicator<br>*Hardworking and committed<br>*Persistent<br>*Willing to learn &amp; develop skillsets over and above existing skillsets<br>*Driven and ambitious<br>*Fluent in English; written and spoken<br>*Able to speak in front of crowds or the camera (or both!)<br>*Creative<br>*A Team Player<br>*Organised</p><p><strong>If you are looking for an exciting, engaging and highly varied role, please apply for consideration - we look forward to speaking with you!</strong></p>', '<p>GANS are looking for an in-house videographer to produce content for ONQOR and our clients.&nbsp;</p>', 26, NULL, 179, 'Arima', 3, '2022-07-30', NULL, '[\"1\"]', 'MR ISHMAEL A ANNOBIL', 'director@stonedog.info', '02073880025', 1, 0, 'Ishmael Annobil', 'Stonedog Productions', 0, '2022-06-18 11:15:46', '2022-06-18 11:15:46');

-- --------------------------------------------------------

--
-- Структура таблицы `follow_users`
--

CREATE TABLE `follow_users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `follower_id` bigint(20) UNSIGNED NOT NULL,
  `following_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `follow_users`
--

INSERT INTO `follow_users` (`id`, `follower_id`, `following_id`, `created_at`, `updated_at`) VALUES
(1, 12, 18, '2022-12-30 13:44:49', '2022-12-30 13:44:49'),
(3, 1, 48, '2023-01-02 02:43:29', '2023-01-02 02:43:29'),
(4, 1, 42, '2023-01-02 02:53:32', '2023-01-02 02:53:32');

-- --------------------------------------------------------

--
-- Структура таблицы `footers`
--

CREATE TABLE `footers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `upper_body` text NOT NULL,
  `lower_body` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `footers`
--

INSERT INTO `footers` (`id`, `upper_body`, `lower_body`, `created_at`, `updated_at`) VALUES
(1, '<h2 style=\"text-align: center; \">SERVING THE MOST CREATIVE CONTINENT ON EARTH</h2>', '<p></p><div style=\"text-align: center;\"><span style=\"font-size: 1rem;\"><b>SNAIL MAIL ADDRESS &amp; PHONE NUMBERS</b></span></div><div style=\"text-align: center;\"><span style=\"font-size: 1rem;\">CINEAFRI, 60 SWINLEY HOUSE, REDHILL STREET, LONDON, UNITED KINGDOM KW1 4BB</span></div><div style=\"text-align: center;\"><span style=\"font-size: 1rem;\">TEL: </span><a href=\"tel:+442073884676\" style=\"font-size: 1rem; font-weight: 400; font-family: sans-serif; background-color: rgb(255, 255, 255);\">+ 44 207 3884676</a><span style=\"font-size: 1rem;\"> / </span><a href=\"tel:+447491333424\" style=\"font-size: 1rem; font-weight: 400; font-family: sans-serif; background-color: rgb(255, 255, 255);\">+ 44 7491 333424</a></div><p></p>', '2022-07-29 12:33:45', '2022-07-29 12:33:45');

-- --------------------------------------------------------

--
-- Структура таблицы `media`
--

CREATE TABLE `media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `file` varchar(100) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `type` tinyint(4) NOT NULL COMMENT '1 = audio, 2 = graphic',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `media`
--

INSERT INTO `media` (`id`, `file`, `user_id`, `type`, `created_at`, `updated_at`) VALUES
(1, 'DIRECTORS_STATEMENT_BY_ISHMAEL_FIIFI_ANNOBIL.docx', 18, 2, '2022-09-28 08:27:44', '2022-09-28 08:27:44'),
(2, 'tum-puakr.mp3', 12, 1, '2022-09-30 14:37:10', '2022-09-30 14:37:10'),
(5, 'CINEAFRI_JOB_DESCRIPTION.docx', 12, 2, '2022-10-11 12:18:41', '2022-10-11 12:18:41'),
(6, 'CINEAFRI_JOB_DESCRIPTION (copy 1).docx', 12, 2, '2022-10-11 12:18:41', '2022-10-11 12:18:41'),
(7, 'F34E0FDE-6DFA-481F-8822-55CB2DF3DF73.jpeg', 89, 2, '2023-02-06 17:24:34', '2023-02-06 17:24:34');

-- --------------------------------------------------------

--
-- Структура таблицы `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `migrations`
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
(33, '2022_03_09_073002_create_skill_set_individual_table', 14),
(34, '2022_06_25_070614_create_collection_video_types', 15),
(35, '2022_06_30_130039_modify_videos_table', 16),
(36, '2022_07_02_072420_create_collection_notice_category_table', 17),
(37, '2022_07_11_061611_add_city_for_notice', 18),
(38, '2022_07_19_135208_modify_content_table', 19),
(39, '2022_07_27_111614_modify_user_detail_table', 20),
(40, '2022_07_29_104355_create_footers_table', 21),
(41, '2022_07_30_075939_modify_jobs_table', 22),
(42, '2022_08_06_115711_modify_video_table', 23),
(43, '2022_08_10_134550_modify_user_detail', 24),
(45, '2022_08_22_074208_modify_user_detail_again', 25),
(46, '2022_09_26_115610_add_new_social_media_fields_for_users', 26),
(47, '2022_10_12_103550_add_new_col_in_user_detail', 27),
(48, '2022_10_19_063918_modify_country_col', 28),
(49, '2019_12_14_000001_create_personal_access_tokens_table', 29),
(50, '2022_12_15_103739_create_follow_users_table', 29),
(51, '2022_12_20_113123_modify_user_follow', 29),
(52, '2023_01_26_123847_create_advertisement_table', 30);

-- --------------------------------------------------------

--
-- Структура таблицы `notices`
--

CREATE TABLE `notices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `topic` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category` int(11) NOT NULL,
  `country` int(11) NOT NULL,
  `city_or_province` varchar(50) DEFAULT NULL,
  `description` text NOT NULL,
  `contact_email` varchar(60) NOT NULL,
  `is_inactive` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0 = active, 1 = inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `notices`
--

INSERT INTO `notices` (`id`, `user_id`, `topic`, `slug`, `category`, `country`, `city_or_province`, `description`, `contact_email`, `is_inactive`, `created_at`, `updated_at`) VALUES
(1, 1, 'Test Notice', 'test-notice', 5, 5, NULL, '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin efficitur, dolor et tincidunt elementum, risus lacus imperdiet mi, sit amet sodales eros quam in elit. Nullam eleifend ullamcorper mauris nec convallis. Mauris feugiat fermentum orci, imperdiet imperdiet ex hendrerit et. Vestibulum eu aliquam neque. Interdum et malesuada fames ac ante ipsum primis in faucibus. In augue quam, aliquet vel auctor non, placerat tincidunt tortor. Donec euismod justo eget tellus malesuada luctus. Donec laoreet est ut malesuada dictum. Sed lacinia orci sit amet turpis luctus, id varius lacus accumsan. Suspendisse dapibus justo id urna finibus, non volutpat ligula accumsan. Mauris vitae mauris felis. Proin pretium lorem sit amet turpis dapibus imperdiet. Proin placerat orci quis nibh vulputate, eu pretium eros porta.</p>', 'test@TEST.TEST', 0, '2021-10-20 08:55:00', '2021-10-20 09:00:01'),
(3, 12, 'Test Notice [11-07-2022]', 'test-notice-11-07-2022', 1, 75, 'Solan', '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec auctor consequat neque a luctus. Praesent a tellus velit. Proin sagittis justo eget orci pharetra vulputate. Nullam eget dolor eget erat lobortis rhoncus ut vel ex. Vivamus non pretium nisl. Etiam risus nibh, vehicula quis gravida ac, bibendum ut purus. Ut placerat pellentesque pellentesque. Etiam suscipit ultricies tortor, quis placerat nisl porta a. Fusce sit amet neque semper, sollicitudin lorem ac, congue ante. Vestibulum convallis mauris metus, ut commodo velit dapibus a.</p>', 'test@test.test', 0, '2022-07-11 07:08:58', '2022-07-11 07:08:58');

-- --------------------------------------------------------

--
-- Структура таблицы `oauth_access_tokens`
--

CREATE TABLE `oauth_access_tokens` (
  `id` varchar(100) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `scopes` text DEFAULT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `oauth_access_tokens`
--

INSERT INTO `oauth_access_tokens` (`id`, `user_id`, `client_id`, `name`, `scopes`, `revoked`, `created_at`, `updated_at`, `expires_at`) VALUES
('0009c25c8d08f425d0e203f73b30e855e65f47b21ef4afd896e613a2182dd7ed18cce1241a5b60a8', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-28 12:19:19', '2023-02-28 12:19:19', '2024-02-28 12:19:19'),
('00b0e5e342011b6176823504bdcd8d7544dd5a8226754bc5bbf056550cf4a82fd9ffeebf70792632', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-29 14:06:34', '2022-09-29 14:06:34', '2023-09-29 14:06:34'),
('00c41b5b616382a79b4f2b4dd295179592455f925e44c8faa9060c886bf162b76c8d13a6409e802f', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-28 12:22:23', '2023-02-28 12:22:23', '2024-02-28 12:22:23'),
('029bfb6749732c896573911bf35a937eba0ae4df9c1680fbee269d9d398f46173c0cf9451c007b67', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-01 09:08:14', '2022-10-01 09:08:14', '2023-10-01 09:08:14'),
('035d96b1ab7716e163863413d7483e8fd4f3777295e6d01fa41c0a6a8aaaf323d8a65a3a649333af', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-23 15:34:54', '2023-01-23 15:34:54', '2024-01-23 15:34:54'),
('06bcce253da36ba85c2a97c561c6c71c8aa862a3bc8a1713ff0d2fc23d3ca008d1d9e361af7189a6', 79, 1, 'CINEAFRI_BETA', '[]', 0, '2022-12-29 13:31:58', '2022-12-29 13:31:58', '2023-12-29 13:31:58'),
('097430cc16f545c2297f4a3c2b111661240bdc0a0454c78051b56e2a82ad022eadcc1af06fb07a32', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-19 07:51:44', '2022-10-19 07:51:44', '2023-10-19 07:51:44'),
('0a1dd7d8c477cb75347a678f10514e037aae1a246c6d42fcfd6f38472e2cd704d8a372b8deaede53', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-20 06:42:54', '2023-02-20 06:42:54', '2024-02-20 06:42:54'),
('0b14487e6753a69f325dd5aba96a122e73e50a073ff7e3a07f4e6e9df81bc2f7bc0a486a94dbc604', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-05 10:21:20', '2022-10-05 10:21:20', '2023-10-05 10:21:20'),
('0b36ed5a367804263ca2e605cb5267ea5f5c79a787d8d629c1a3dc52be1c2aac6239105bd4cb059a', 79, 1, 'CINEAFRI_BETA', '[]', 0, '2022-12-29 13:29:40', '2022-12-29 13:29:40', '2023-12-29 13:29:40'),
('0c3ceeba5fc9caeb0666d1d9ceb8f579ebfab2afd35ae21f0edba5fd7f2d492b3ca1a57c2da5ef74', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-04-04 10:06:58', '2023-04-04 10:06:58', '2024-04-04 10:06:58'),
('105774e592ad5e049995b3ee2cd0ed7eb9a33153c776c787b4d41adf6df55fe99f600cddb0f94dd0', 89, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-06 17:05:28', '2023-02-06 17:05:28', '2024-02-06 17:05:28'),
('10b8be55d8f34e0dba7dda23d11f85f57ed153277b81c6dc6b31a262d7d974bbf1b24641879e492d', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-17 10:56:59', '2022-10-17 10:56:59', '2023-10-17 10:56:59'),
('141d7eeb7d7bf6b23ab86109ebccf3b193813cdd1c4f946180d0f37b7d3b2c6fa2c9ebf046389c25', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-30 14:51:04', '2022-09-30 14:51:04', '2023-09-30 14:51:04'),
('14679602e5ed474e4932d3d47e8c5f6c4d94be0152724062f485b30fdf804f9e6a1d509388958925', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-30 14:03:38', '2022-09-30 14:03:38', '2023-09-30 14:03:38'),
('14d93fdb2e8bfdf6856cb7c833308deb9bd0f2888cb934645c7fe1c0fa0d5a199ab8ed5011c2de38', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-29 13:55:13', '2022-09-29 13:55:13', '2023-09-29 13:55:13'),
('168727d2245b626b17ecf4cf10dc2f5cc19415f2bf6e52742c82ccac70edfe087dfbc0c82c51cc31', 102, 1, 'CINEAFRI_BETA', '[]', 0, '2023-03-03 13:06:30', '2023-03-03 13:06:30', '2024-03-03 13:06:30'),
('17fae7e333e9de7ad0a2e4dad0f80ab2c8a153ab37ddc7a28ac14b023f37879a0fe198d0ee06bf87', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2023-03-02 13:03:40', '2023-03-02 13:03:40', '2024-03-02 13:03:40'),
('181907cc5dc937048fee4a7b5a83c670f513134f3bf36dde9896335185099157ccd340ebd31876ec', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-01 10:57:28', '2023-02-01 10:57:28', '2024-02-01 10:57:28'),
('187f28aab3f0e1a27d899996e0054d45a7542e0b0a1b8e5eb75db1252d9ff079ed295935405f9a12', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-01 10:45:51', '2023-02-01 10:45:51', '2024-02-01 10:45:51'),
('19acad65f7635cb82cd41850747ae766147c46638e39d7552386cbc592d1e80fd0b46197fd51066a', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-04-04 10:07:05', '2023-04-04 10:07:05', '2024-04-04 10:07:05'),
('19fbdc56c69c6a7782e4710a599717f703a1109c157494a12f5848020931b2266336ed38a898f325', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-30 14:30:18', '2022-09-30 14:30:18', '2023-09-30 14:30:18'),
('1c95095fd286f6d8a83a984af7db1c2ffa64df04142a6ea4d00559b75b95af13daeee02a9c029075', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-21 14:12:03', '2023-02-21 14:12:03', '2024-02-21 14:12:03'),
('1cabad8717888e89ed66a3f2b07a1f5c44b8a97de5772babb01b9169117707e7e40214c5ced31699', 85, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-30 01:17:39', '2023-01-30 01:17:39', '2024-01-30 01:17:39'),
('1cd819c8a3e95c5c64938d78d414fe3f111b94d61c9076f71c07f3a398c7b00371eb730a626e75c5', 79, 1, 'CINEAFRI_BETA', '[]', 0, '2022-12-29 13:28:17', '2022-12-29 13:28:17', '2023-12-29 13:28:17'),
('2141f0078ce8d4391a6849c1e99978310a905a612b68a320c1bb25b605f67b83eb9acbd91f7d3eed', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-20 06:42:49', '2023-02-20 06:42:49', '2024-02-20 06:42:49'),
('22c96f39080fd7ee8bdeba8d1dfbb300e4b108636ca2ae9f95b44b03b9e0e183445ff0610021f050', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-23 15:35:16', '2023-01-23 15:35:16', '2024-01-23 15:35:16'),
('23e6d56302b13479da132aa37cc866a73de4071a5fe50c41e708c4b4226389d6bb94f9d4a42b2191', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-01 06:27:37', '2022-10-01 06:27:37', '2023-10-01 06:27:37'),
('26f5861e17acc4e5f9d44cf3828b02c10d0b046d6a3d0fb88fccc9c4a300dae2211a1370e6922ac0', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-29 14:04:38', '2022-09-29 14:04:38', '2023-09-29 14:04:38'),
('272037be93b6a00b622e5dc2a7a5d4c943bbc79435f27b1969e100b6c409a854f2056f461354b68b', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-17 14:09:30', '2022-10-17 14:09:30', '2023-10-17 14:09:30'),
('27692b86dbb1eb7f53726ea995bf63879142e6c086c8a9def2a3bcfd2edfc976d600d9d8b2d6291d', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-21 10:24:15', '2022-10-21 10:24:15', '2023-10-21 10:24:15'),
('27838b9cb5b22d413461f9eff0fdfc74397d56951b3bd4c7aae2e0c2db09892f9d004d9bf789624d', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-12-30 13:44:49', '2022-12-30 13:44:49', '2023-12-30 13:44:49'),
('28fb379e043d7386611656ce9f6a3f1c82ce0cd0b0ebbb129f492e775d5335889754eb6b7e09bbfe', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-06 07:36:37', '2022-10-06 07:36:37', '2023-10-06 07:36:37'),
('291dc9e9d793cc02b597a6f16ce3089e3b25d4684b2d33f0958be2e46aba18db3645cc11fe4669a7', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-21 11:00:25', '2022-10-21 11:00:25', '2023-10-21 11:00:25'),
('2981b319b803a1f853ad2e238ec2bd762d4489b3ffa5569c0975d7ca8ac9bcac623e9d84dcf95e87', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-11 12:17:56', '2022-10-11 12:17:56', '2023-10-11 12:17:56'),
('2a4b12bd8367abddd5154e43fcac4f8a6c1b43be8875473a2c96efeab7234b51d15553b6144603ce', 85, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-30 01:28:12', '2023-01-30 01:28:12', '2024-01-30 01:28:12'),
('2a9fe570795b34adb268c99e5528bc0dcd82d347c0cc6b82ce753bf0e4ebb12ff3e9b7ddb20cad02', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-03-02 10:59:38', '2023-03-02 10:59:38', '2024-03-02 10:59:38'),
('2b586bd0ea96978d2721b1ffafa31043035e5db983312ddab4e672e4e10058c536d215896bb2d8af', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-29 23:47:24', '2022-09-29 23:47:24', '2023-09-29 23:47:24'),
('2c030cf3ceb86d2b2c41f109acc828fca933d6d4f0450f801604fc7c61b29eb9684eb15848049f48', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-05 11:42:01', '2022-10-05 11:42:01', '2023-10-05 11:42:01'),
('2d362f5b5ab2d93b7f88258a056938cfd59765ddd0fa9136b5b1c6d0f96397009d6ff9be84cf5c08', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-30 15:12:56', '2022-09-30 15:12:56', '2023-09-30 15:12:56'),
('2de4139eed2f7bce795d7a2c64821d1ff6f9cdebd114468d5b82b0b0450c411a590e5237e770938d', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-30 13:55:17', '2022-09-30 13:55:17', '2023-09-30 13:55:17'),
('2f3bbf2a02f2b0511803a59eb1bd6a59dc04985465f2e73a4d19abea0398ab02b1de6e66bdcdbf5f', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-17 11:18:38', '2022-10-17 11:18:38', '2023-10-17 11:18:38'),
('2fbaf16dd80cf7680e65774df52fa8e1b464385a31a08f75520fadc17216ba1964f4f30115fb6163', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-03 12:40:12', '2022-10-03 12:40:12', '2023-10-03 12:40:12'),
('30f11b4107555bd59d69ac3c6f0f3e85e49ad530bd85fcfaa68f8a67daf244d40b086e969b80bbdd', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-11 08:33:05', '2023-02-11 08:33:05', '2024-02-11 08:33:05'),
('32b45d85aa5c6460e63fc64f5a6ff2f678552e9eb73b4f0bf75b70100c75f13693504d7a518e879e', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-15 01:07:36', '2022-10-15 01:07:36', '2023-10-15 01:07:36'),
('33783097fc425af2b3e0739a0ac4f836bee72d21e31cade9be51a6feeb643c53966758bb9be53cc6', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-21 11:24:22', '2023-01-21 11:24:22', '2024-01-21 11:24:22'),
('35e06e4a955d2c13ef430dfd97b49a4b97db9ad17633e2957f3d0df08e25ce47da31bea89e883193', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-03-03 12:44:14', '2023-03-03 12:44:14', '2024-03-03 12:44:14'),
('35f57c8716570f124b620f0515c87d12083620a92ac8d1ec38605842c93b42afd34a3e1d3d9cb238', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-03-03 12:45:21', '2023-03-03 12:45:21', '2024-03-03 12:45:21'),
('3719cb6a30ae75535df5100ba2f8035fd3cc8dfa366afae21ff09a89a838be94e9abeff4c32ff3c1', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-31 13:12:58', '2023-01-31 13:12:58', '2024-01-31 13:12:58'),
('37c716a934ccdc273d53ea2c7c727a46f6ddd41d9a884958f49a50df40bdc97cd074dd4312a08056', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-30 14:36:34', '2022-09-30 14:36:34', '2023-09-30 14:36:34'),
('3b2de0753ef5a4f9905f07aa629635cdeec22204e398e5cd555bdb05e43c4f9d7ce795aceb6a52b3', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-02 02:42:49', '2023-01-02 02:42:49', '2024-01-02 02:42:49'),
('3c62d7cdae0ff3e48258a2b1cc39fe9dc3b0406ea829b0c2d9c74b9600ecbc2bba1d6853eea51bf4', 79, 1, 'CINEAFRI_BETA', '[]', 0, '2022-12-29 13:25:32', '2022-12-29 13:25:32', '2023-12-29 13:25:32'),
('40f97debf1fa08a5972a5030cefcfbcda80455f8482749dc14b05014e24df27c18956cbfe989255e', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-01 06:51:18', '2022-10-01 06:51:18', '2023-10-01 06:51:18'),
('420b1c54b04d0f17131922e2b56b3516bef70e1c6657ca5a52298cd86fd52a97024ad4894aa6d1ed', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-30 14:11:58', '2022-09-30 14:11:58', '2023-09-30 14:11:58'),
('4391ac6732ccc502eb93a3027855ed70c83819567cfba610fcc7845efcd9c341da45c5ebe3cbf436', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-21 10:25:16', '2022-10-21 10:25:16', '2023-10-21 10:25:16'),
('4433da6b71fb013180316d77e86afc9befd330a75b68212f2468137aa824d9eb09e1dca9c52aa24a', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-02 02:53:32', '2023-01-02 02:53:32', '2024-01-02 02:53:32'),
('489ebed06ee17ea634de61e05fe3a2b3e1d9f72aa4a7d060c04c23d8c5601e6142f70c5e0dfda2b7', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-02 02:43:26', '2023-01-02 02:43:26', '2024-01-02 02:43:26'),
('49f5551fa452ab2bf156a4051803c83bec1081425be271347c6b9ffc61a469cac8f2e11ab6c033df', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-29 23:48:02', '2022-09-29 23:48:02', '2023-09-29 23:48:02'),
('4b2ebece9a94658f8b2c753fa0356337038ab227f15cc03128a106b09860b19234185aa2405e876e', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-20 06:54:07', '2023-02-20 06:54:07', '2024-02-20 06:54:07'),
('4c663340f54945c3177c9f68f29319387007321a0c15df72ed6a69e1f7c7b26de2d88102bdd37d2d', 79, 1, 'CINEAFRI_BETA', '[]', 0, '2022-12-29 13:39:18', '2022-12-29 13:39:18', '2023-12-29 13:39:18'),
('4c739b703ba839d28b66abae344e9f479ec5368f05c0677a791900ee191ed9a8acbe7f1db584c3fd', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-01 02:02:55', '2022-10-01 02:02:55', '2023-10-01 02:02:55'),
('4ed73af9ebeea7d96221990f9eb535bb37a4cf140323f75f89924696cda60b7a6760af0070c00267', 86, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-01 08:20:47', '2023-02-01 08:20:47', '2024-02-01 08:20:47'),
('5037611ffae73089380706e371c09acfe8d48100dbaef64a07eac2b3227666d284202f48c6c983b9', 102, 1, 'CINEAFRI_BETA', '[]', 0, '2023-03-02 13:04:04', '2023-03-02 13:04:04', '2024-03-02 13:04:04'),
('516f25a083a6e752a4ef7b3afcb7ccde3eb8ebee6183c9ec1939641b3d8c02a6bccc8ec7a9c8b735', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-21 14:18:20', '2023-02-21 14:18:20', '2024-02-21 14:18:20'),
('518283f93f19ad3d364377d7e810c7568edf1f5a42fd1404184309a97eab7fb086feff66d752a631', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-19 07:51:25', '2022-10-19 07:51:25', '2023-10-19 07:51:25'),
('52586f4cc75e46a3fd481ab7d0c8f2c40298dbdc855ed2821808adc59649477287ea28a7f9dfb612', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-06 11:22:17', '2022-10-06 11:22:17', '2023-10-06 11:22:17'),
('5571805955c9701b5efc519ff04cce6a92962125a7c3a9bd9417a82ac88aef513be0c007cd9b7fa1', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-20 06:53:54', '2023-02-20 06:53:54', '2024-02-20 06:53:54'),
('55bb7fd42724b5fab841893334c6a6d00262a7867d03652537b019297ef385b933a4842217d27381', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-19 08:01:42', '2022-10-19 08:01:42', '2023-10-19 08:01:42'),
('55d3f0fe5790811d49f674c7e3d1bf534d46a879e856ff1c9891dce239d39afe175d9cd50e3a941b', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-11 08:29:44', '2023-02-11 08:29:44', '2024-02-11 08:29:44'),
('572d8cb5e27a1ae79f309a87310a72b33c17d9ae26712f6b1f4c60d2fd25a8bce0270614361d7902', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-05 12:20:44', '2022-10-05 12:20:44', '2023-10-05 12:20:44'),
('575c3bf9c611eaffc461e9a45d93468ba78a809a867a83d9342ce6e9b382f70c9138be0ad9357886', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-01 10:41:01', '2023-02-01 10:41:01', '2024-02-01 10:41:01'),
('57db36d2b44eeed3fa6265caed153efc6558822d7c16219985f52c3b5082c8f627e603dfc219faed', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-21 14:18:59', '2023-02-21 14:18:59', '2024-02-21 14:18:59'),
('5f17637c7adf2b49c886a2cb8d4b72a013f5176ac61763e7158b86d2b93ff505066712b9fc0eb8dd', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-11-04 12:47:27', '2022-11-04 12:47:27', '2023-11-04 12:47:27'),
('60617d1ebb400298f400ec99f7bb314b5e51f60a260ba86d6194773c03d90dfdb24e60c087516834', 86, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-01 10:09:11', '2023-02-01 10:09:11', '2024-02-01 10:09:11'),
('6080c9d93497b952077fb5848f6f923547cd4eb36bc94d96550528e97b077f4360e6dff2a1a64372', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-06 11:19:02', '2022-10-06 11:19:02', '2023-10-06 11:19:02'),
('622dec0741629e4964d1251532d00fce6ea7470ed014729c55ce7825d82de9c36d450e7b044ee3e3', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-03 12:41:48', '2022-10-03 12:41:48', '2023-10-03 12:41:48'),
('62a242419db3b3e3e23dcc95ea51560aa6ddf9bb016efd5d48fc5c028bf9bd7fd044629581248536', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-30 14:11:30', '2022-09-30 14:11:30', '2023-09-30 14:11:30'),
('66e4bac4dd0fde7eb9294ead92b6cc073b84586959c6cf38149ca5d648e37d8440762151123f6bd3', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-11 08:19:41', '2023-02-11 08:19:41', '2024-02-11 08:19:41'),
('671206146cacf7294d7b93db5d7355515c271363f373ff4231e56c9374b9067b823732ccf7b55748', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-21 14:12:21', '2023-02-21 14:12:21', '2024-02-21 14:12:21'),
('68364c0731830bc78e6552f580d7efa5648f6d1bd02e51f590e1b29d30268c5d3d25624bae08fe6a', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-02 02:44:20', '2023-01-02 02:44:20', '2024-01-02 02:44:20'),
('6889f48ef8750140b294b7140d86682ba927b347a9d7e0b1847b54cd8e2482fcc96945c7aa322efe', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-23 15:35:33', '2023-01-23 15:35:33', '2024-01-23 15:35:33'),
('68ae32f9c866d659262d587ca3469ceaf313d369e38f090f6b2b12a48f3f9e63b551af38906d1a06', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-21 11:24:52', '2023-01-21 11:24:52', '2024-01-21 11:24:52'),
('69222026178623cb98c9b8eb918179ef39ac0ff7268f7dbceebacb7bfc61dcaa259b7fd0268ee508', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-30 14:50:44', '2022-09-30 14:50:44', '2023-09-30 14:50:44'),
('6a59479eb53cae6c388e3673881c833b002c4e920c8b59b5d047e67a612f84cda25aaba1518cad5a', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-21 10:24:38', '2022-10-21 10:24:38', '2023-10-21 10:24:38'),
('6aa68717eb51e3da85f35cd2ebc775dc76e8a313788bdbe860625d1d4331ef36fbd761df6eb989f6', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-04-04 10:05:43', '2023-04-04 10:05:43', '2024-04-04 10:05:43'),
('6beea6a9546db45db009d6d2741622586ebca727de87fcc142b2d8efa8e15dd8f1b16d4c5fc02314', 86, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-01 08:22:08', '2023-02-01 08:22:08', '2024-02-01 08:22:08'),
('6d7f1ddd005aa318d325815de7c2a51285f8c078c1152381a0ecedc66377a09d68171fc167f6d574', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-31 13:23:04', '2023-01-31 13:23:04', '2024-01-31 13:23:04'),
('6efe0ab23e08ddd3008cb2c468ba8d300010d37e1108eea8c612b8516b9acaeb7850c36b641c4fef', 85, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-30 01:17:19', '2023-01-30 01:17:19', '2024-01-30 01:17:19'),
('6f439e64697f262e83380f12361994f33aafafff39656356892ba9112491bb450b67c9394a468714', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-21 11:24:11', '2023-01-21 11:24:11', '2024-01-21 11:24:11'),
('6fb50cb25c813e5b7ec485662c6e4afe92bc701a5f1614ba2f18a1a299f99ed8d5ab8e8dda2fc96d', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-31 13:17:34', '2023-01-31 13:17:34', '2024-01-31 13:17:34'),
('6fe5e9e56f13e07edb02c08aea72b1a3072f7293ed36830c34e39132af38e1ae643726afe5b8c2d4', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-23 15:36:15', '2023-01-23 15:36:15', '2024-01-23 15:36:15'),
('721da1f2f05cf1a7dd127c9ee1a6fe55c0d56b0893f91119d45fa939cd02da5720fca0634331f52a', 89, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-06 17:12:09', '2023-02-06 17:12:09', '2024-02-06 17:12:09'),
('742591f33279efdd598a3ba1e63ac38f50d3557ecfed5d1fb497088e26759ae29b9445a250d0553b', 79, 1, 'CINEAFRI_BETA', '[]', 0, '2022-12-29 13:34:59', '2022-12-29 13:34:59', '2023-12-29 13:34:59'),
('74b599f05203ea1e71f451a28c91939b88c519a4a33e7efdc0c2b36f8c802483351c6d9226685455', 86, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-01 08:21:26', '2023-02-01 08:21:26', '2024-02-01 08:21:26'),
('7627960acfbfd899c9767c677a24c1c142613146c2958d7050597563598b6d8c8b2db5c7c5799ab1', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-30 14:56:59', '2022-09-30 14:56:59', '2023-09-30 14:56:59'),
('7632fb543e4edc82ea374e7cf860586d210284473a47c22c59d0f384ae7f0cf802381613da0e2847', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-23 15:35:38', '2023-01-23 15:35:38', '2024-01-23 15:35:38'),
('76f8726fc412caf839834e0f135b9930c33e7328379116848a744869cf15e12d7f80e8e1cbffc6ee', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-29 14:04:29', '2022-09-29 14:04:29', '2023-09-29 14:04:29'),
('7810dd0a29d458e8e9e687f5f6509dfab310217e79cbd1b17d395b0d9e308507be4b3aa7f07b9857', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-30 11:13:00', '2023-01-30 11:13:00', '2024-01-30 11:13:00'),
('7879ea49d3acc7de84fa08c5d62ba369544f41475450402bfa7332fe619f81dc1378b0e04bd49991', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-21 10:53:13', '2022-10-21 10:53:13', '2023-10-21 10:53:13'),
('79922f050fc277d399264564da6385b95503c942e0337339c317c050ac3eca7998b70601271a2eca', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-29 14:01:58', '2022-09-29 14:01:58', '2023-09-29 14:01:58'),
('79de377a4137190203cec86c6359121f1439c67563c8c799c925b7c0fb05c8c353bdfdea1c1f0df1', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-04-04 10:06:36', '2023-04-04 10:06:36', '2024-04-04 10:06:36'),
('7e3718797620eb88c240819d9e3300a8d5896d463f26870834b53b60cc3d99331930c8d86a1b6363', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-30 12:50:31', '2022-09-30 12:50:31', '2023-09-30 12:50:31'),
('7fa57c4083d3c66febf7e794e7bc195fb4e36285ee1906ece5ed3718e8d3240cb236d618bf5bd225', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-29 23:56:35', '2022-09-29 23:56:35', '2023-09-29 23:56:35'),
('801facab950da7d5ba668c48a2cb346e669dcabd3f8cf3ec78b05bd66644f58e989e6dcdc636c30c', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-04-04 10:07:10', '2023-04-04 10:07:10', '2024-04-04 10:07:10'),
('80390e60f3cecda85f8e744bbda901c05ca988af28cbb840f059e116a9468a9a33c340efa3a7d5c4', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-11 08:34:56', '2023-02-11 08:34:56', '2024-02-11 08:34:56'),
('805c74b73a2aab60cc0658a58b63d8a5b2c5a177c1987ee8960098f7748190d224f5e7bda24d4aed', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-17 13:43:22', '2022-10-17 13:43:22', '2023-10-17 13:43:22'),
('8097ade26fb1dd219dba458af2366d621f351bce6415d2ffd4d369f45f026ea8bf9465ed0521ff57', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-17 05:36:19', '2022-10-17 05:36:19', '2023-10-17 05:36:19'),
('823ffa7c26ef1d62d792ab90c0cc4e044306fba763e9d9fbe7a2ba073e82a618caca1385284ecd36', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-03-02 10:22:36', '2023-03-02 10:22:36', '2024-03-02 10:22:36'),
('82460634e5a3a00140008fe174ff46cf9865288dd52f1f8dd38f66eeda7659bb7bf5357a8de0d70b', 86, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-01 10:14:34', '2023-02-01 10:14:34', '2024-02-01 10:14:34'),
('831415ac587f6742f3326fa3b7b4d28f087284f97fb54cd7675e2c60bb9f41d67dbe12fe48ecf2b3', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-02 02:42:52', '2023-01-02 02:42:52', '2024-01-02 02:42:52'),
('8328fbc3bf429adc0ae918f288049ffbc604d80324cfdbeed0871e1d87d0946c04c742f2c822b4f1', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-21 10:53:02', '2022-10-21 10:53:02', '2023-10-21 10:53:02'),
('85d7a0d86b8e0e4ad3361a5c4e8fed762401db9c1a561d541f65b7a63891a65bee0f7f1738bd2b24', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-29 14:04:16', '2022-09-29 14:04:16', '2023-09-29 14:04:16'),
('8603c4ad181d1a84b82344ec45221a65430d81ca9eaadda41868a0d176a97ad03412d176b0129e87', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-17 10:51:22', '2022-10-17 10:51:22', '2023-10-17 10:51:22'),
('87df2b2e5418e1d4f38230a3759c5bccf5ee04e3223e4e219763745bd1f07793dd9bd9bb3ccdf7aa', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-12-30 13:44:19', '2022-12-30 13:44:19', '2023-12-30 13:44:19'),
('8897532ae27ab42a5df546274b28bfb602ba4e5937a50cee236bc8489f40c3488db31892ea422799', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-01 11:53:40', '2023-02-01 11:53:40', '2024-02-01 11:53:40'),
('8ce54c64be661885b64410681babeadddae6841c5a02035e85b140c868fbd97f34fc85a5748bd805', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-13 10:17:31', '2022-10-13 10:17:31', '2023-10-13 10:17:31'),
('8d6f59a732081337c29a3c0b0f6e14b1d60b594a33f2a0e9b5f9a7599a46a944dd37bb6018118445', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-07 17:26:38', '2022-10-07 17:26:38', '2023-10-07 17:26:38'),
('92e671e7a5770d4d0a8ade9bd70318c3fa406d35ae4443380b49ae0e0e2655cf7d022d0864c4ca0e', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-12-30 13:44:44', '2022-12-30 13:44:44', '2023-12-30 13:44:44'),
('96c0a9f87032629d8373f47da08897c1d38285c11095ecf4b8b218cd35bf816a49e02f95555161b1', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-29 13:59:17', '2022-09-29 13:59:17', '2023-09-29 13:59:17'),
('99ba8de8c9bae5bafbe77ef21f8ceb9b1843a4c67bb0fd86dc06e876b1632deb7c77e3da692b5480', 79, 1, 'CINEAFRI_BETA', '[]', 0, '2022-12-29 13:35:45', '2022-12-29 13:35:45', '2023-12-29 13:35:45'),
('9c183ba0b7bade8a8665167d4561e86d90f795ef6dfbd82e0684655f62c6c8801cb8f0c71b6ce4d7', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-04-04 10:06:53', '2023-04-04 10:06:53', '2024-04-04 10:06:53'),
('9c8d014420cfad9ba734ab044ea29d100c47e09512da441dcc62ebf254b720038c45f2927ddbbfaa', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-28 12:19:57', '2023-02-28 12:19:57', '2024-02-28 12:19:57'),
('9cd9a4ec480d3e219f742cb64b0fb8c64ab6d95c98fb9768440aef73f70b160c510e2f05195ceef3', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-21 10:28:09', '2022-10-21 10:28:09', '2023-10-21 10:28:09'),
('9da9b8c18dfd96b23d468c933496bc6fd087e3e8cd27618157a7ef3513ce1565684f8582b4d2d4e0', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-04-04 10:06:46', '2023-04-04 10:06:46', '2024-04-04 10:06:46'),
('9dfedbc434ee4d6c0f77a038e55243f187a22c0fa701b54cdc43b2854fddc96ab996aadb1716ced4', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-23 15:34:08', '2023-01-23 15:34:08', '2024-01-23 15:34:08'),
('a29733e969eedf777160f0b543c4f8af67a126b3f68603cd8d860ed8703d5da43cf9159070225ba7', 89, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-06 17:04:15', '2023-02-06 17:04:15', '2024-02-06 17:04:15'),
('a80b876e404a9f287ea20c7b40bb792341d7a36715d1371d306f22b6a291cef40d6d678adb9b14eb', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-23 06:21:33', '2023-01-23 06:21:34', '2024-01-23 06:21:33'),
('a86a1d60ead10d1b57b2e8107cb0e927c913d47c529465629bbe5064ff1f402ed106f79c230cec5d', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-01 10:40:27', '2023-02-01 10:40:27', '2024-02-01 10:40:27'),
('a97c62247be0c0918af1c716f9c36e481bddad02523a290ee3dd5410b668872ccbad37313ed14230', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-28 12:24:59', '2023-02-28 12:24:59', '2024-02-28 12:24:59'),
('aa3b7457b1ee0f46de51af6d068f3d40a07b7319944396ec951416cec91118f7c23560262d5e1eb6', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-03-02 10:23:58', '2023-03-02 10:23:58', '2024-03-02 10:23:58'),
('aa50031f59fec350ebd981bb15b5f8c3c7befe17fa5144046b167d0cb6b7232805b780c12165786b', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-23 06:21:43', '2023-01-23 06:21:43', '2024-01-23 06:21:43'),
('aa92e150e9086230e914176d13677075ecdd11ae0b20eb6b4a9e0b4ea9fda618a2997b0bd58646e5', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-05 11:42:18', '2022-10-05 11:42:18', '2023-10-05 11:42:18'),
('ac78b1f4f1f3939c759752c1dc8875b638dd0d3d01ef6d79f703b8ebb98e7a2dd8eb21fbd23f4c1f', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-30 14:02:08', '2022-09-30 14:02:08', '2023-09-30 14:02:08'),
('ad2737786d432bab2e575fd675128287cf0cf8898f85a4b69d27ea5c2d2b1a6885c90b345de1d5fd', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-30 14:51:36', '2022-09-30 14:51:36', '2023-09-30 14:51:36'),
('ad83393c9a590a397ebf786ef1c026ee9d39700c0cdd0baa47de7465d03a14c9542c2fd061505c3a', 79, 1, 'CINEAFRI_BETA', '[]', 0, '2022-12-29 13:34:02', '2022-12-29 13:34:02', '2023-12-29 13:34:02'),
('add3a817b07cba1c6a11f07c31049d18d7955ba839dd01ad10607aea371cd72ca244cbeacbc24054', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-12-20 07:23:09', '2022-12-20 07:23:09', '2023-12-20 07:23:09'),
('af43e05b951d1bbad1e9be1aa39992cab575cee0fcb57c8845cfd90583ba5f8b3b4ef551f1b771ea', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-03 11:33:19', '2022-10-03 11:33:19', '2023-10-03 11:33:19'),
('b0250d53cf51038183f13c5fdc1a390efd575d04c95c64e9d87540b8b52272a35221a6bd92d7ca70', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-17 10:51:03', '2022-10-17 10:51:03', '2023-10-17 10:51:03'),
('b119c924f9ad5609c8c98475c1aed0f2ffed38b9ec0181ca8b3e7795411fc66cfa729216eb334b17', 102, 1, 'CINEAFRI_BETA', '[]', 0, '2023-03-02 13:04:12', '2023-03-02 13:04:12', '2024-03-02 13:04:12'),
('b14f07051a5d41c6584ff2543e16087c605ac4862c947c558ec1aaf68bbdb32c52ce21bd561ee74e', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-30 14:33:13', '2022-09-30 14:33:13', '2023-09-30 14:33:13'),
('b3601d4794e540a08ff863ac343191800ae1a535c0deefde0e1fb4895d7e23c2b25db413513c029b', 79, 1, 'CINEAFRI_BETA', '[]', 0, '2022-12-29 13:39:33', '2022-12-29 13:39:33', '2023-12-29 13:39:33'),
('b42cbc39757fb3b7070acc9c824ac9611991b2073aa69eea19ec55b5a5f5003407819baa001b4c38', 89, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-06 17:24:34', '2023-02-06 17:24:34', '2024-02-06 17:24:34'),
('b5c56012b6ff53091eb9285d648d59e6c009c6e391240c9dd1522c6d2f6401e8d16be08c766b6ef2', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-31 13:16:35', '2023-01-31 13:16:35', '2024-01-31 13:16:35'),
('b6fe87a5ad92b06ca95b27f514696f45d8d88f7b9ab1e584a3b2ec1a112d59a668a8b80c702c582c', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-21 10:24:43', '2022-10-21 10:24:43', '2023-10-21 10:24:43'),
('bd1f6a09f1a32bd8381677136314c14c03ea59b038ae7b1ea350a83cc34c086af2b7d0c3f56425ba', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-29 13:59:13', '2022-09-29 13:59:13', '2023-09-29 13:59:13'),
('bdafec97e63ba6182713173e5b5feb29b78e4f18a42cdd37fa6a5ba3aa7690e852761e44fbc77bec', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-03-03 12:44:06', '2023-03-03 12:44:06', '2024-03-03 12:44:06'),
('be059d3a8a6310722427fb06dbf5ada5f5ab810d49915c5658852bb1bcad96060765a6f1a5e8be40', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-31 13:24:12', '2023-01-31 13:24:12', '2024-01-31 13:24:12'),
('bf8cef79c60b49a9f6abefcb0c8366a43389c85d9b5b1b70cdc1c2e454a7428fe992e216118bc798', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-29 23:46:20', '2022-09-29 23:46:20', '2023-09-29 23:46:20'),
('c148e25027a87853a00415c478c8fad038e06d4be94a4edaa0568ececbb431df3a0affd4bf8b3931', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-30 14:11:46', '2022-09-30 14:11:46', '2023-09-30 14:11:46'),
('c21a4253ef23fd06716f777ae92e05eccb8fb0a8151ac9fee61aabadfebbe44f658135fc3b1f1b0c', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-11 12:19:03', '2022-10-11 12:19:03', '2023-10-11 12:19:03'),
('c227296f497a4aff392e1d521f1390b7be63e20b35065d7653e34062cde6dadcbbca81fd93ea0169', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-01 11:52:12', '2023-02-01 11:52:12', '2024-02-01 11:52:12'),
('c4bcc44d8227f84be1bb7da3508a81e293302abeaa2b1ae2b3ce47e5ac6e4f036a64f331c80dc9d0', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-01 09:08:27', '2022-10-01 09:08:27', '2023-10-01 09:08:27'),
('c50e9471a5967e299a17f26792962b938c7cdf585e637733baa2967ae962f562f9c7402113191bd1', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-11 08:20:32', '2023-02-11 08:20:32', '2024-02-11 08:20:32'),
('c6238d43b11ad2ef4bc2aed5ac0471e99d03ac1d288c0b0e4aefd87256d9725356987cb80dd9954f', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-07 17:25:03', '2022-10-07 17:25:03', '2023-10-07 17:25:03'),
('c73763fa70b6b8693aa4c54e40c7182b88a7f3dbee2428692cdc2972c33b629bc851069084103cf8', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-02 02:43:29', '2023-01-02 02:43:29', '2024-01-02 02:43:29'),
('c807372301bd54e3b34cef0133606777eeda5250b7dc6fa546c9f6700f4b80cc1b1863409d641786', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-23 15:35:06', '2023-01-23 15:35:07', '2024-01-23 15:35:06'),
('ca71d0df3092dcc5b75f661d04d58b60d1455a049419e3c9163ba796dc28e1aa55478d91a3fd4854', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-21 10:27:48', '2022-10-21 10:27:48', '2023-10-21 10:27:48'),
('cb01d2f11cb33c04b91e9c6d7456591dc8e1065689e095b0b308a10ed371fbfc18ccdf3e37281ee3', 89, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-06 17:12:25', '2023-02-06 17:12:25', '2024-02-06 17:12:25'),
('ce5d4e6f0e7e9fd92d0c88103f198ec48fdfbf35bd1b327f66034d786fcb1c464ca65b96af12c60d', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-31 13:16:21', '2023-01-31 13:16:21', '2024-01-31 13:16:21'),
('d04726b533fda5d1fea26b93bf54047616a36091255e49b5dbb4bcaf33c060c328a5d376d8843d30', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-03 13:27:40', '2022-10-03 13:27:40', '2023-10-03 13:27:40'),
('d0a64ca6eeccffe93b73d1b528eb7d41f2499ddbeab114d689ede8ff3fd6f1e65da1b70ca0489ea8', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-21 10:25:35', '2022-10-21 10:25:35', '2023-10-21 10:25:35'),
('d11d06bcb6c3277c52597946e84667f96dec4f3c36bec26fcf7a8345e3d2a7ba283d5c10c0bbe156', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-30 14:56:35', '2022-09-30 14:56:35', '2023-09-30 14:56:35'),
('d1a5ee99f29f2f5da8a127abfcf50bc74cccf1b6257dce1c95790bb5da28fdbacb3d28f43ebdd7ef', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-01 08:54:27', '2022-10-01 08:54:27', '2023-10-01 08:54:27'),
('d1b2674e50f36718338be92cfbce43f46cf018b0a61254b5487cdd98c3b808e2f37230d5d246e2d7', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-03 08:29:39', '2023-02-03 08:29:39', '2024-02-03 08:29:39'),
('d25bfb20af5e7c7dd8efe4a15714bcc5070d79b6305a1fba8702940c3a7c9c141a31ce33a652410b', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-23 15:35:21', '2023-01-23 15:35:21', '2024-01-23 15:35:21'),
('d3ac3fa3d01fd064bb9fc6a09b1761a7ecb07f45daa44648ce188e105c1a9d4773f2cba91011c24e', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-03-02 10:23:06', '2023-03-02 10:23:06', '2024-03-02 10:23:06'),
('d4994f7d71a30f8808bf8d026a215af73c3939bc0ec7c46ec038ce64d9a234abb751a67706fb847f', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-31 13:33:11', '2023-01-31 13:33:11', '2024-01-31 13:33:11'),
('d6dd87926886e6a9861ef168cba8e65781374fc6960bd882c286075e478472287f0e01b338b7cbb8', 102, 1, 'CINEAFRI_BETA', '[]', 0, '2023-03-02 13:09:21', '2023-03-02 13:09:21', '2024-03-02 13:09:21'),
('d7aa1787aa7352e78ceba2074bc1b8c8523038b4009b8900cefceb5d143fe11cea63d2a16a188a09', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-30 14:56:22', '2022-09-30 14:56:22', '2023-09-30 14:56:22'),
('d8f3793a7341a36aa2288b862a27fdcfee8972cd6ad11a29810866c1c22919d3e7fef83c14eeea8f', 85, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-30 01:28:09', '2023-01-30 01:28:09', '2024-01-30 01:28:09'),
('d8f89ad29eeda3c5ec6f9dc45400c8cfcabb54c13e6955772a9db6923dcddb8b886815b1cdd2c25d', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-21 10:27:16', '2022-10-21 10:27:16', '2023-10-21 10:27:16'),
('d9c5b76f699744d4b9b459afba1b90cac30f7737ece03ed98a05907e30470e1f6b763e1ff9310a86', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-21 14:19:08', '2023-02-21 14:19:08', '2024-02-21 14:19:08'),
('d9e62fb2f126d9c6ea55e18e97ada89e755bd721fbf5e3a2c5889ef77763380601300ca2f76f8af0', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-23 15:35:28', '2023-01-23 15:35:28', '2024-01-23 15:35:28'),
('dd724e2a8d24cb04d693925cbb02357a1653b5e6a5b45fd721b0084d41d689d914b4e78356af40a6', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-30 14:56:26', '2022-09-30 14:56:26', '2023-09-30 14:56:26'),
('defbdca7c6fc966615e5d308a004c57f5d5cd834d67f3b61df4d253d30661dee6bff6e534150f696', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-11 08:19:47', '2023-02-11 08:19:47', '2024-02-11 08:19:47'),
('e3107ae3d2957d70db55d83ac5960ea1cc38af04f532c2a7c3190bd246cab585ea8244497ac53130', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-17 10:49:34', '2022-10-17 10:49:34', '2023-10-17 10:49:34'),
('e315bae24b81b1d6128da4d861b614919431d1ee30e266eaf8d9d8e0415bbb293ad791057218d316', 79, 1, 'CINEAFRI_BETA', '[]', 0, '2022-12-29 13:26:48', '2022-12-29 13:26:48', '2023-12-29 13:26:48'),
('e3a81658651889c9e3748e055dba722c7c5fbed12e661174ba523ded3d336afc548e6b3dc8d9fc7f', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-29 14:01:41', '2022-09-29 14:01:41', '2023-09-29 14:01:41'),
('e3aa585c1076375515a4697af2d2e02a274bb6c0034760a62e8545da46abab4abc248cb1dcc5e035', 86, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-01 10:08:32', '2023-02-01 10:08:32', '2024-02-01 10:08:32'),
('e413b7899e8d83f48bf8bcb72b65afb6f0e2e998bf9f97c3b5cd483920b5f4c72419033c9833c326', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-03-02 10:23:32', '2023-03-02 10:23:33', '2024-03-02 10:23:32'),
('e7a45da6d254af31ca9bbb563d805eefdc78b07663fceb1d85987c149ec7dd3920668d3f5a2065ea', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-21 10:27:03', '2022-10-21 10:27:03', '2023-10-21 10:27:03'),
('e7b0d84c5b7c1395d1941604a6d535ee02eb01e3d93475b61218a315ecd816ed588e55b350d28366', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-29 14:06:56', '2022-09-29 14:06:56', '2023-09-29 14:06:56'),
('e7e721b42c159c5bc13711be27209c255f7afb7ce1d02d1ac44f40225d11464ab94001221020454b', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-30 14:13:20', '2022-09-30 14:13:20', '2023-09-30 14:13:20'),
('e82c4516a6ae71038a6ec86cb5a6919b57a6884b4bdc408ca721894c373ed00d466ebb888b64513a', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-30 14:33:00', '2022-09-30 14:33:00', '2023-09-30 14:33:00'),
('e9483cb5eb52308b893a8dd304023b58be2f26e4874a73aced3d4cb16eca2a74ec305b11fa79f2d5', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-30 15:00:59', '2022-09-30 15:00:59', '2023-09-30 15:00:59'),
('e950e24acbd46c0d943706ea58e349193023a2cc5b5fe2da09ca7b72896036dce3ec30a70c77b339', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-28 12:19:44', '2023-02-28 12:19:44', '2024-02-28 12:19:44'),
('eb677c7e9d27183c784f03135a6dfb44f09d53586f8c519cfeb5b985a3ee47b3a5dd6514e4e5a0eb', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-03 13:24:52', '2022-10-03 13:24:52', '2023-10-03 13:24:52'),
('ec29fd2b50936b22fa05bc7ed9d41955f5d7f7190e5fef14f101555055926bb03c655baeee4215e4', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-30 11:14:15', '2023-01-30 11:14:15', '2024-01-30 11:14:15'),
('ec77f483fbc445c8ecab55f5860d53e2db0178de114fea19c76e16b1b442a20905b6b03ead1eed99', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-01 11:15:14', '2023-02-01 11:15:14', '2024-02-01 11:15:14'),
('efebbf2e53ad857db6fbd85400920d08f5533c70907b5160724f6ea49cba73b3ed1644d470d8a8c2', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-17 12:41:01', '2022-10-17 12:41:01', '2023-10-17 12:41:01'),
('f01d629c6ad8b9f785bc37a9932efc0ec702649cf428ca0aed3efb3f3669543ff864b024bbcd7104', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-17 10:56:29', '2022-10-17 10:56:29', '2023-10-17 10:56:29'),
('f31e6569cfee6f199e08c5f12862b85731007f3243c337e2a1a1fc83f749ec353b685ac2c19855c9', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-02 02:44:23', '2023-01-02 02:44:23', '2024-01-02 02:44:23'),
('f410a86c9195915bbad17defa4a1c55418da839023937d971f29f449914c829d06df66fc97a9f733', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-30 15:13:24', '2022-09-30 15:13:24', '2023-09-30 15:13:24'),
('f48343879b785014dea9c49479f8021e0c857030b0f30b82ae49b75134e26a72535b14688b31d013', 79, 1, 'CINEAFRI_BETA', '[]', 0, '2022-12-29 13:23:21', '2022-12-29 13:23:21', '2023-12-29 13:23:21'),
('f4dd72b2d6a71a07b89f31e049b63234bbd146d24fcda27c57c6785bd3cd1bad4a5434c4780d16fc', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-06 11:22:09', '2022-10-06 11:22:09', '2023-10-06 11:22:09'),
('f5942d9ae2700fd0f291dde3601755b12c0bfe4f110a68b8b3a83bf3d22c20410c2c742a57321ca9', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-21 10:24:50', '2022-10-21 10:24:50', '2023-10-21 10:24:50'),
('f630f06fc6c3fdddf14aaab5c3667ce3319204fbda13bda6586aac8368f2e4cb03d0f07ed601313e', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-03 12:40:49', '2022-10-03 12:40:49', '2023-10-03 12:40:49'),
('f6b895424afb8e5433f1cfb261874d4e4f18d8c7257d545a1b12c922b8580425e145f8f492f15c36', 86, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-01 08:17:25', '2023-02-01 08:17:25', '2024-02-01 08:17:25'),
('f90b2315aaa422abf73358923e5bb87ef29fbe628699ee263a2959630b2d742845ea48044e339d4c', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-31 13:23:25', '2023-01-31 13:23:25', '2024-01-31 13:23:25'),
('fa91e090482bbd790d47a029fb3a058746cd0f6a942d1e7dc5b58553afb52be637de5dcb3874f51c', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2022-10-05 18:17:31', '2022-10-05 18:17:31', '2023-10-05 18:17:31'),
('fde1bf38d057db36f8edaf0e1fa28e052655916b66d2d11af184f58adf1605d32778a66516c40b65', 84, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-24 12:13:00', '2023-01-24 12:13:00', '2024-01-24 12:13:00'),
('fe059f086cd41643cb212a7ca0bededf87c64e5917e8eed10c6600c77c83ac50ba1cc998fb529ebe', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2023-01-21 11:24:57', '2023-01-21 11:24:57', '2024-01-21 11:24:57'),
('fe29f7227aa03434c364330ae6d42a83a8f4cc61d9e80f8815dfddb74b6e7ac76ea536a67519a543', 12, 1, 'CINEAFRI_BETA', '[]', 0, '2022-09-30 14:37:11', '2022-09-30 14:37:11', '2023-09-30 14:37:11'),
('fe4fe2af0050576cb94539581434a1e073e2ee2555db2240064db54d73688f9dff84eea3de95d96c', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-03-03 13:07:28', '2023-03-03 13:07:28', '2024-03-03 13:07:28'),
('feb0e94466a1c5f0197c465202e4a6c12dcf6a1f3cc9ea4817e1480dbcfee842990d0779391a42f8', 1, 1, 'CINEAFRI_BETA', '[]', 0, '2023-02-28 12:25:51', '2023-02-28 12:25:51', '2024-02-28 12:25:51');

-- --------------------------------------------------------

--
-- Структура таблицы `oauth_auth_codes`
--

CREATE TABLE `oauth_auth_codes` (
  `id` varchar(100) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `scopes` text DEFAULT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `oauth_clients`
--

CREATE TABLE `oauth_clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `secret` varchar(100) DEFAULT NULL,
  `provider` varchar(255) DEFAULT NULL,
  `redirect` text NOT NULL,
  `personal_access_client` tinyint(1) NOT NULL,
  `password_client` tinyint(1) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `oauth_clients`
--

INSERT INTO `oauth_clients` (`id`, `user_id`, `name`, `secret`, `provider`, `redirect`, `personal_access_client`, `password_client`, `revoked`, `created_at`, `updated_at`) VALUES
(1, NULL, 'CINEAFRI_BETA Personal Access Client', '81UpSNRAeKEEOp6Qr1W3xuJaesuKwkJ1ekoMRRlP', NULL, 'http://localhost', 1, 0, 0, '2022-09-29 13:52:13', '2022-09-29 13:52:13');

-- --------------------------------------------------------

--
-- Структура таблицы `oauth_personal_access_clients`
--

CREATE TABLE `oauth_personal_access_clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `oauth_personal_access_clients`
--

INSERT INTO `oauth_personal_access_clients` (`id`, `client_id`, `created_at`, `updated_at`) VALUES
(1, 1, '2022-09-29 13:52:13', '2022-09-29 13:52:13');

-- --------------------------------------------------------

--
-- Структура таблицы `oauth_refresh_tokens`
--

CREATE TABLE `oauth_refresh_tokens` (
  `id` varchar(100) NOT NULL,
  `access_token_id` varchar(100) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `password_resets`
--

INSERT INTO `password_resets` (`email`, `token`, `created_at`) VALUES
('testUser87@gmail.com', 'bBUj6oJS7nWyEdPMk8Z3vcx8Yggfv6C8biY8HQDvMxqXQ3w5hyQQCxdxFMLX', '2022-04-11 12:14:50'),
('testUser08@gmail.com', 'oi0Bsa1Q2d85HLoC1WRbrC7jiRE0IRTbgVI4CWywoLK1oYTPU22PiTRljSih', '2022-04-11 12:19:04'),
('abhishekkaushal@ninexus.com', 'NDU5Xm61yX3zWEEZivbioy2yx3kjLLSDb9gXXc0EWrn0YAz9sKS1Dh4dPSQQ', '2022-04-12 07:16:32'),
('abhishekkaushal@ninexus.com', 'VyWJnXizixdE392Z6M47rXYSQHcPb604EEPqqWbP4w3bAqdwW5QqIAFeZXHt', '2022-04-12 14:15:25'),
('abhishekkaushal@ninexus.com', 'UsxM6mTZnPd6X6AOpWT4PlVtcx9rLZOuqkt2ZktLWmNgbYClSITeeJKFBGb0', '2022-04-12 14:16:31'),
('abhishekkaushal@ninexus.com', 'OEPRqCoGJIncvXKYYfJ78ukNYxocgKmRZEPAecQMF8tgcD2odx94gIhgKIhT', '2022-04-12 14:22:13'),
('abhishekkaushal@ninexus.com', 'oFvLAckMMVk0izWQiyEfMgmUi1IrQ6tbMM7sXzC3WUBqBkHSBJZcEc2AzikY', '2022-04-12 14:25:37'),
('abhishekkaushal@ninexus.com', 'CfgwmCa06iv6JHbnC036EixwVeBfxII6GRkRIrYxpmMHF8BbJpAm61TRFtKA', '2022-04-13 05:27:57'),
('abhishekkaushal@ninexus.com', 'GOKcBX0EeSSxcImV0G6NTG1gB2vqrHk1kGKeJFqET98IrlcoPLYb4cpKFkjH', '2022-04-15 13:16:30'),
('abhishekkaushal@ninexus.com', '5O9v1uSj9iS2SFhm3tXywbvOP7jDOADMsZbeDuLcjAmy57twCEKImTOUDznA', '2022-04-15 13:17:35'),
('testadultuser@gmail.com', 'S3Lv516ra9fES1dTgFmISsWnC3rcEDAbrP9lbGkjJKI4QwLBMxe2iix9q27D', '2022-08-12 13:49:42'),
('testchilduser@gmail.com', 'l2klqU81fQ6HNlF7i63TbFVOsq2L9XZa1geBe8EmcmYzZNoopGBCNPeCWv6F', '2022-08-12 14:05:01'),
('testChildUser5@gmail.com', 'yooClfHflJ3Eg9T41tElZiVIVBKMWZiCSJj40g96apBnpJcjEuqFIC6pZVVw', '2022-08-20 12:32:22'),
('abhishekkaushal@ninexus.com', 'bWABS2dzOzeoMuTiEgxjbPDhjSpzrg8beTetAvzo6SFu5HOg8c5RdV6D0rMF', '2022-09-07 11:06:33'),
('abhishekkaushal@ninexus.com', 'Ypxvy1XHByigoPEdb7IyoN4oAxfWi0m0CRXp8bgROTfaZzaKN1rxrrkYQnxc', '2022-09-07 11:39:54'),
('test500@gmail.com', '4Z33luLIl7OSvju5jCp55q0SBjkWbLPbrXZ1GacthUVirwSNh67p3PHhfHBw', '2023-02-01 08:24:14'),
('test1000@gmail.com', 'clr3dKWvmY2qaytnRG9pxbkFH4rteiibTJ1miMHAEFzfiIaLbdTKbrNGnnQr', '2023-02-01 10:39:54'),
('ayele@ayelenye.co', 'EDpVg9JYEKMo8sqsHLaGRNG2gWG4QGMZtSX3C1ANQI9G9Cu1Jt0J3eeWtaVr', '2023-02-14 12:10:56'),
('owia@owia.com', 'hj3omRJrSJWYuyFNZfVSGkBHkKPv2XVxAHVeN93ej7oF1NBGt3Rxxcl7YGzh', '2023-02-22 11:55:25'),
('owia@owia.co', 'nYzv80MjyLQvMKMci3ZNcwjnFjTUEBZMjvq4pKuGjQAp0iOPdcU8UhTDZ351', '2023-02-22 11:57:16'),
('testlara@gmail.com', '1yz6QEeMhErZmLwLph37VBJZqlstJWYCMjoJxzH4w6RjSKU6u447btekFDzY', '2023-02-28 12:12:51'),
('angelina@gmail.com', '7DKxEyW2X3hdR71OLBc1ITnEhM3PW6dHxCjb3h2oKo4A4rW1W6of6qm3FCu9', '2023-02-28 12:14:22'),
('denzel@gmail.com', 'sXdSgFtgtfQWFL0Z3HXkokDMKsNCqNhymoUhAjvOGvCf93BXQmszSeVWr1P8', '2023-02-28 12:21:57');

-- --------------------------------------------------------

--
-- Структура таблицы `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `service_set_corporate`
--

CREATE TABLE `service_set_corporate` (
  `id` int(3) UNSIGNED NOT NULL,
  `services` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Дамп данных таблицы `service_set_corporate`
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
(149, 'System Servicing'),
(150, 'Other');

-- --------------------------------------------------------

--
-- Структура таблицы `skill_set_individual`
--

CREATE TABLE `skill_set_individual` (
  `id` int(3) UNSIGNED NOT NULL,
  `skills` varchar(33) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Дамп данных таблицы `skill_set_individual`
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
(151, 'Writer'),
(152, 'Producer Interns'),
(153, 'Director Interns'),
(154, 'Studio Assistant'),
(155, 'Other');

-- --------------------------------------------------------

--
-- Структура таблицы `tags`
--

CREATE TABLE `tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tag_name` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `tags`
--

INSERT INTO `tags` (`id`, `tag_name`, `created_at`, `updated_at`) VALUES
(3, 'africa', '2021-09-02 00:41:57', '2021-09-02 00:41:57'),
(4, '3d', '2021-09-02 00:41:57', '2021-09-02 00:41:57'),
(5, '2d', '2021-09-02 00:41:57', '2021-09-02 00:41:57'),
(6, 'artist', '2021-09-02 00:41:57', '2021-09-02 00:41:57'),
(7, 'animation', '2021-10-01 11:02:50', '2021-10-01 11:02:50'),
(8, 'dance', '2021-10-01 11:05:14', '2021-10-01 11:05:14'),
(9, 'writing', '2022-01-08 11:05:00', '2022-01-08 11:05:00'),
(10, 'lalas', '2023-02-06 17:24:34', '2023-02-06 17:24:34');

-- --------------------------------------------------------

--
-- Структура таблицы `tag_meta`
--

CREATE TABLE `tag_meta` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tag_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `section` tinyint(4) DEFAULT NULL COMMENT '1 = User Profile, 2 = News',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `tag_meta`
--

INSERT INTO `tag_meta` (`id`, `tag_id`, `user_id`, `section`, `created_at`, `updated_at`) VALUES
(59, 3, 12, 1, '2022-10-13 10:18:03', '2022-10-13 10:18:03'),
(60, 8, 12, 1, '2022-10-13 10:18:03', '2022-10-13 10:18:03'),
(61, 3, 18, 1, '2022-10-17 10:56:23', '2022-10-17 10:56:23'),
(62, 9, 18, 1, '2022-10-17 10:56:23', '2022-10-17 10:56:23'),
(63, 10, 89, 1, '2023-02-06 17:24:34', '2023-02-06 17:24:34');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(40) DEFAULT NULL,
  `username` varchar(150) NOT NULL,
  `email` varchar(100) NOT NULL,
  `is_admin` int(11) NOT NULL DEFAULT 0,
  `is_staff` int(11) NOT NULL DEFAULT 0,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `is_company` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0 = NO, 1 = YES',
  `remember_token` varchar(100) DEFAULT NULL,
  `is_inactive` int(11) NOT NULL DEFAULT 0,
  `is_visible` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0 = No, 1 = Yes',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `is_admin`, `is_staff`, `email_verified_at`, `password`, `is_company`, `remember_token`, `is_inactive`, `is_visible`, `created_at`, `updated_at`) VALUES
(1, 'CineAfri Admin', 'cineAfri', 'admin@cineafri.com', 1, 1, NULL, '$2y$10$H/YutcTtZaK/64axznBhE.qzgsFj7hXT3i9u8Cptkp48lS6HY4mZe', 0, NULL, 0, 0, '2021-08-17 05:23:40', '2021-08-17 05:23:40'),
(12, 'Test User', 'testUser', 'user@ninexus.com', 0, 0, NULL, '$2y$10$I.qcZAUvTjQX.hO1MHFMi.riEbMiO8kmd8NZXVyvoV5QPzmEla7Hu', 0, NULL, 0, 1, '2021-08-23 02:15:27', '2022-10-13 10:18:03'),
(17, 'Lydia', 'lydia', 'asdf@asdf.com', 0, 0, NULL, '$2y$10$lh069qDhgAcCSAjB1Lk6YuaJ/5bcn7CJ6BRd.90g4ysCoVUF.u74W', 0, NULL, 1, 0, '2022-01-08 05:59:13', '2022-01-08 06:28:43'),
(18, 'Ishmael Annobil', 'Annobil', 'annobil@gmail.com', 0, 0, NULL, '$2y$10$i6w9pNsJg.mLgKL1sYvSS.4Ue4XpnpoehlBmd5uivAinUeFlVkGIa', 0, NULL, 0, 1, '2022-01-08 06:44:48', '2022-10-17 10:56:23'),
(19, 'Kofi Annobil', 'Ganyo', 'editor@chiaroscuromagazine.com', 0, 0, NULL, '$2y$10$fvtU8HQEhNpKTr0BZrdVc.kyUNiOkX9oUUkEZ8zmEi344AItKpi3G', 0, NULL, 1, 0, '2022-01-08 06:46:32', '2022-08-06 14:01:54'),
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
(49, NULL, 'Stonedog_Productions', 'director@stonedog.info', 0, 0, NULL, '$2y$10$57RpU4HFJfqYUGk6UAob3.RV611/j6eRyoNcLuS07CS.9vRHV98MW', 1, NULL, 0, 0, '2022-01-08 08:03:36', '2023-03-03 13:08:08'),
(50, 'sugarball', 'Sugarball', 'editor@screencoyote.com', 0, 0, NULL, '$2y$10$IegQ02qykHzXpG5SSdMh4ujCScPv9xnXADV.QWOe2LOeHG6kdsb2S', 1, NULL, 0, 1, '2022-01-08 08:05:18', '2022-01-10 08:17:15'),
(51, 'DarrylDep', 'DarrylDep', 'monicalee923@yahoo.com', 0, 0, NULL, '$2y$10$LWUyNx0NGsiUBRYnZZBnCuIehs6K9wfYD6vWfBT6c3/pfQ7CiNLZS', 0, NULL, 0, 1, '2022-01-08 08:06:05', '2022-01-10 08:43:17'),
(52, 'Jamagold', 'Jamagold', 'naijabestvideos@gmail.com', 0, 0, NULL, '$2y$10$stGCiHgvgV6mNt151MrnnumoyT6AhlBfXYsoW/LsAgBg/PA6ODyga', 1, NULL, 0, 1, '2022-01-08 08:06:56', '2022-01-10 08:27:43'),
(53, 'Richard Kwabena Rhule', 'Opeerhule', 'trippleeffezstudios@gmail.com', 0, 0, NULL, '$2y$10$Bi2dW5KwKG9LZ14zKiO13e/fYuKwZCOXsCdQPNNTc9qP1CE2sVaZS', 1, NULL, 0, 1, '2022-01-08 08:07:35', '2022-01-10 08:34:10'),
(54, 'Zamrama', 'Zamrama', 'zamramarecords58@gmail.com', 0, 0, NULL, '$2y$10$4MSRCHo278EOei.I424rru/wRCKxiVAqCZ.dNO0asQ1xDWvvswwDm', 1, NULL, 0, 1, '2022-01-08 08:08:28', '2022-01-10 08:37:46'),
(55, 'Rajni', 'Rajni', 'rajnish.codedrill@gmail.com', 0, 0, NULL, '$2y$10$weoaGSUBLm7a1XvJzoLMaOXf6ZxduMqeiMDtQMfftRDYmP2qFXsCC', 1, NULL, 0, 1, '2022-01-08 08:09:18', '2022-01-10 08:40:27'),
(56, NULL, 'ninexus', 'ninexus@yahoo.com', 0, 0, NULL, '$2y$10$yAVzR/2k8hYjEHHq2dr8kO0jugqWCZ4z0lvNr5f1f015r9csOpVl2', 1, NULL, 0, 0, '2022-01-08 08:10:12', '2022-01-08 08:10:12'),
(59, 'manju', 'testUser87', 'testUser87@gmail.com', 0, 0, NULL, '$2y$10$FTLrjJi2d8ZzCkeVb8yJLewYYc9lnDzp59a7wj3fCcujUi.d4GAme', 0, NULL, 0, 0, '2022-04-11 12:14:50', '2022-04-11 12:14:50'),
(60, NULL, 'testUser08', 'testUser08@gmail.com', 0, 0, NULL, '$2y$10$w6VbTjSWxZ/k4BZHeg9RbekIYVngei12SOV6tBHZj1cATNQOKNJ/a', 1, NULL, 0, 0, '2022-04-11 12:19:04', '2022-04-11 12:19:04'),
(69, 'MR ISHMAEL A ANNOBIL', '2AtaaKofi', 'admin@internationalfilmregistry.com', 0, 0, NULL, '$2y$10$O8.0xNCaiv4nYpdj1M8koeEg5/RD6NrsIXDgExAz2lEs7I355UPNq', 0, NULL, 0, 0, '2022-08-02 13:45:02', '2022-08-02 13:58:32'),
(70, 'test', 'testAdultUser', 'testadultuser@gmail.com', 0, 0, NULL, '$2y$10$I.qcZAUvTjQX.hO1MHFMi.riEbMiO8kmd8NZXVyvoV5QPzmEla7Hu', 0, NULL, 0, 0, '2022-08-12 13:49:42', '2022-08-12 13:49:42'),
(71, 'test child user', 'testChildUser', 'testchilduser@gmail.com', 0, 0, NULL, '$2y$10$I.qcZAUvTjQX.hO1MHFMi.riEbMiO8kmd8NZXVyvoV5QPzmEla7Hu', 0, NULL, 0, 0, '2022-08-12 14:05:01', '2022-08-12 14:05:01'),
(73, 'Richmond Ofori Gidison', 'Homeboy', 'richmondgidison27@gmail.com', 0, 0, NULL, '$2y$10$8jjT5OnHpN46hqJvRtNENON6dDUBVYrb1oPXXVfiSFJhNVOIs0JIu', 0, NULL, 0, 0, '2022-09-05 11:39:51', '2022-09-05 11:39:51'),
(74, 'rita agyeiwaa', 'Rita1', 'ritagyeiwaa@gmail.com', 0, 0, NULL, '$2y$10$B47zHSzH9CUXwt0e37BujutkdeyYxnn1e6HJh/wuLJPO5VC1BWW3i', 0, NULL, 0, 0, '2022-09-05 11:56:29', '2022-09-05 13:54:55'),
(77, 'Test Name', 'testUserB', 'abhishekkaushal@ninexus.com', 0, 0, NULL, '$2y$10$73K4apth/mHVKsfl3BkH0ewnPZeZdc/71x1CGjNp106WyjnNkK1L.', 0, NULL, 0, 0, '2022-09-07 11:39:54', '2022-09-07 11:39:54'),
(78, 'Test Name', 'demoUser', 'ninexus@gmail.com', 0, 0, NULL, '$2y$10$paZSVd7mASxRWdpLdAMzCuRB/ANcD2iCooE2.BEvmHlSRGUJhAev2', 0, NULL, 0, 0, '2022-09-07 14:03:18', '2022-09-07 14:05:34'),
(79, 'Isaac Nii Armah Aryeetey', 'OJ221', 'johnsonrandy280@gmail.com', 0, 0, NULL, '$2y$10$3nkJPr7w6efIRo9QtU7PSeRZKBjxn4eF1/pyFNvt.gYUBuR1h88BC', 0, NULL, 0, 1, '2022-12-29 13:22:05', '2022-12-29 13:35:59'),
(84, 'testUsermember', 'testusermember', 'manju@ninexus.com', 0, 0, NULL, '$2y$10$KYSf1w1Bgsuvy7.G6fdPs.n7o1gMuNs/c4HnO/qa7Tttv..rcAfxu', 0, NULL, 0, 0, '2023-01-24 12:09:17', '2023-01-24 12:13:00'),
(85, 'ISHMAEL ANNOBIL', 'Panafaid', 'admin@panafaid.org', 0, 0, NULL, '$2y$10$K6maeJKFPdRCwT42KCGBvOiL95RoxohznFUk1eoa7zl.e5VfUALQe', 0, NULL, 0, 0, '2023-01-30 01:16:27', '2023-01-30 01:17:19'),
(86, 'Test100', 'Test100', 'test200@gmail.com', 0, 0, NULL, '$2y$10$frP5v6vOwkRYLYFu6CW3rOBR70IVrOhg43wJzBi9BksZT5h2XWiVy', 1, NULL, 0, 0, '2023-02-01 08:16:11', '2023-02-01 08:16:11'),
(87, 'test500', 'test500', 'test500@gmail.com', 0, 0, NULL, '$2y$10$HbNc.VhCNT/TfbXB6KWGpOmWqNZRZpCue6ZHzpp6IGj88J/5LiGcq', 0, NULL, 0, 0, '2023-02-01 08:24:14', '2023-02-01 08:24:14'),
(88, NULL, 'test1000', 'test1000@gmail.com', 0, 0, NULL, '$2y$10$j7pcS3NVrnWHfQI.cWTf0.ACM6OHnVS9o/np1Vu.vZKODacyP5fBu', 1, NULL, 0, 0, '2023-02-01 10:39:54', '2023-02-01 10:39:54'),
(89, 'Acheampong Clinton Kwame', 'Clinton', 'clintonacheamp1234@gmail.com', 0, 0, NULL, '$2y$10$4rryWol.xqxtYfZbmM1S3e1z3q53Fc73l0/12Zsazi4NUROjR6JUq', 0, NULL, 0, 1, '2023-02-06 17:01:52', '2023-02-06 17:24:34'),
(90, 'Joseph Nye', 'Kaal', 'kaa@kaa.co', 0, 0, NULL, '$2y$10$rsAOyGrAMUsahTf5zLefYuUIm8utwejAmLmaAaxXoa458CQDd8v6i', 0, NULL, 0, 0, '2023-02-14 12:08:08', '2023-02-14 12:08:08'),
(91, 'Joseph Nye', 'Kojo', 'kasbah@africankasba.com', 0, 0, NULL, '$2y$10$V8.Wq4v1nB5QrlF0B5IT3evOafzEzbjBU7gCUVvedHK/aVFVGlfKW', 0, NULL, 0, 0, '2023-02-14 12:08:54', '2023-02-14 12:08:54'),
(92, 'Joseph Nye', 'Kojosri', 'admin@photopraxes.com', 0, 0, NULL, '$2y$10$vUddloqx/G4acB64SOr3S.ucNw3bajtEm7ArYczGMwqCsgPD/Pslq', 0, NULL, 0, 0, '2023-02-14 12:09:36', '2023-02-14 12:09:36'),
(93, NULL, 'Ganyobi', 'ayele@ayelenye.co', 0, 0, NULL, '$2y$10$Ogrorw4n91AwwE2OIle45.2njoMrZB8RceqYw0Z4hhqlSwwMG9pA.', 1, NULL, 0, 0, '2023-02-14 12:10:56', '2023-02-14 12:10:56'),
(94, 'Ayele Sribo', 'Ayele', 'ayele@ayele.co', 0, 0, NULL, '$2y$10$p5Ao.6zLznkCgFIo9/XuYOAUat4bEcLwgr70QImSrc00F8nLsKG4G', 0, NULL, 0, 0, '2023-02-15 08:32:18', '2023-02-15 08:32:18'),
(96, 'Demo User', 'demoUser12', 'demo@gmail.com', 0, 0, NULL, '$2y$10$gmkPB/181P3JCeddMiolHOmZeQmJd3BzZdTFiON0P2IG7gEf/pY7G', 0, NULL, 0, 0, '2023-02-21 14:17:52', '2023-02-21 14:17:52'),
(97, 'Saladin Owia', 'Owia', 'owia@owia.com', 0, 0, NULL, '$2y$10$tk/HlwwBAK6k6Y3pgMqRHuDgNfnvvVQqanqhc9Z9W1p85ARt.V5Ci', 0, NULL, 0, 0, '2023-02-22 11:55:25', '2023-02-22 11:55:25'),
(98, 'Saladin Owia', 'Owian', 'owia@owia.co', 0, 0, NULL, '$2y$10$dwba0G2EVHu3YaGC7ACAtOMCJaVORfIXV5t1w/SkZmijkQrKkaLV6', 0, NULL, 0, 0, '2023-02-22 11:57:16', '2023-02-22 11:57:16'),
(99, 'Lara del', 'laradel', 'testlara@gmail.com', 0, 0, NULL, '$2y$10$7zYOBvwi286MlcFEuyDaIuOki/I1Dkhfz073AX4bWsja3RW3MzHNC', 0, NULL, 0, 0, '2023-02-28 12:12:51', '2023-02-28 12:12:51'),
(100, 'Anjelenna joli', 'angelina', 'angelina@gmail.com', 0, 0, NULL, '$2y$10$si6FnSHsEgbxdHOVWVxmDekFpj7H0Zjdm1lMbb8fcUrMv0NPhaFuy', 0, NULL, 0, 0, '2023-02-28 12:14:22', '2023-02-28 12:14:22'),
(101, 'Denzel Washington.', 'denzel', 'denzel@gmail.com', 0, 0, NULL, '$2y$10$oR/tp0iugRVbwIGRKmaUS.yDtsnPuBmpf0URk3f/Y7xqJAClXdlam', 0, NULL, 0, 0, '2023-02-28 12:21:57', '2023-02-28 12:21:57'),
(102, 'Nikk Jones', 'nikk', 'nikk@gmail.com', 0, 0, NULL, '$2y$10$KHvVbe8G1Q5L1WybqFI4je9X8ilO1NDSSP43JizEAYrkibNFLlPDK', 0, NULL, 0, 0, '2023-03-02 13:03:15', '2023-03-02 13:03:15');

-- --------------------------------------------------------

--
-- Структура таблицы `user_detail`
--

CREATE TABLE `user_detail` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(20) DEFAULT NULL,
  `business_name` varchar(50) DEFAULT NULL,
  `skills` longtext DEFAULT NULL COMMENT '(DC2Type:json)',
  `skill_level` varchar(12) DEFAULT NULL,
  `services` longtext DEFAULT NULL COMMENT '(DC2Type:json)',
  `resume` text DEFAULT NULL,
  `websites` longtext DEFAULT NULL COMMENT '(DC2Type:json)',
  `preferred_project_type` longtext DEFAULT NULL COMMENT '1 = Paid, 2 = Deferred, 3 = Profit Share, 4 = Low-Pay, 5 = Expenses Only(DC2Type:json)',
  `country` int(11) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city_or_province` varchar(50) DEFAULT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `telephone` varchar(15) DEFAULT NULL,
  `whatsapp` varchar(15) DEFAULT NULL,
  `skype` varchar(32) DEFAULT NULL,
  `facebook` text DEFAULT NULL,
  `instagram` text DEFAULT NULL,
  `linkedin` text DEFAULT NULL,
  `equipment` text DEFAULT NULL,
  `video_links` longtext DEFAULT NULL COMMENT '(DC2Type:json)',
  `audio_links` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `is_adult` tinyint(4) NOT NULL DEFAULT 1,
  `guardian_name` varchar(40) DEFAULT NULL,
  `guardian_dob` date DEFAULT NULL,
  `guardian_relation` varchar(40) DEFAULT NULL,
  `guardian_address` varchar(150) DEFAULT NULL,
  `guardian_telephone` varchar(15) DEFAULT NULL,
  `guardian_email` varchar(100) DEFAULT NULL,
  `guardian_passport` varchar(20) DEFAULT NULL,
  `agent` varchar(40) DEFAULT NULL,
  `agent_email` varchar(100) DEFAULT NULL,
  `agent_telephone` varchar(15) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `user_detail`
--

INSERT INTO `user_detail` (`id`, `user_id`, `image`, `business_name`, `skills`, `skill_level`, `services`, `resume`, `websites`, `preferred_project_type`, `country`, `address`, `city_or_province`, `postal_code`, `telephone`, `whatsapp`, `skype`, `facebook`, `instagram`, `linkedin`, `equipment`, `video_links`, `audio_links`, `dob`, `is_adult`, `guardian_name`, `guardian_dob`, `guardian_relation`, `guardian_address`, `guardian_telephone`, `guardian_email`, `guardian_passport`, `agent`, `agent_email`, `agent_telephone`, `created_at`, `updated_at`) VALUES
(7, 12, '1675077562.png', NULL, '[\"32\"]', 'Professional', NULL, '<p>Vestibulum sit amet ipsum vitae odio pretium viverra. Morbi accumsan ligula vitae nulla condimentum dapibus. Aliquam mi nibh, ullamcorper eget condimentum ut, consequat eu dui. Donec placerat diam nisi, sed sodales turpis tempor id. Aliquam pulvinar velit in arcu aliquet condimentum. Proin in diam imperdiet, scelerisque nunc sit amet, lacinia magna. Praesent eget erat venenatis, molestie sapien at, mollis quam. Phasellus maximus elit nisi, ac cursus lectus ultricies sed.</p>', '[null]', '[\"1\",\"2\"]', 75, NULL, 'Shimla', NULL, '+911234567890', '+911234567890', 'ninexus.support3', 'https://www.facebook.com/ninexus/', NULL, NULL, NULL, '[null]', '[\"https:\\/\\/www.youtube.com\\/\",\"https:\\/\\/www.youtube.com\\/\"]', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2021-08-23 02:15:27', '2023-01-30 11:19:22'),
(12, 18, '1641640283.jpg', NULL, '[\"45\",\"151\",\"25\"]', 'Professional', NULL, '<p>Ishmael Annobil is a London-based film producer, director, screenwriter, cinematographer, poet, critic, photographer, emblemist, drummer and digital composer. Born in Accra, Ghana, in 1958, Ishmael started writing poetry at the age of eleven, and entered journalism soon after high school. He has lived in Southern Sudan and Kenya, where he performed his acclaimed poetry show, Criers on the Thresholds of Reality, for the homeless. He came to London, in 1983, as the correspondent of a Kenyan magazine. In 1987 he moved with his family to Wales, where he lived for eleven years, and founded the international poetry festival, Iolo’s Children, and Wales’ first serious arts publication, Circa21 Newspaper.</p>', '[\"http:\\/\\/www.stonedog.info\\/\",\"http:\\/\\/chiaroscuromagazine.com\"]', '[\"3\"]', 187, '60 Swinley House, Redhill Street', 'London', 'NW1 4BB', '+447491333424', '+447491333424', 'ishmaelannobil', 'https://www.facebook.com/ishmael.annobil', 'https://www.instagram.com/ishmaelannobil/', 'https://www.linkedin.com/in/ishmaelannobil/', 'Cameras, Grip and lights', '[\"https:\\/\\/www.youtube.com\\/watch\"]', '[\"https:\\/\\/soundcloud.com\\/ishmael-annobil\\/funked-to-pulp-for-simon?in=ishmael-annobil\\/sets\\/zingliwu-album\"]', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'James Leen', 'James.leen@jameslean.com', '+207444444', '2022-01-08 10:55:34', '2022-10-17 10:56:23'),
(13, 20, NULL, NULL, '[\"45\"]', 'Professional', NULL, NULL, '[null]', '[null]', 64, NULL, 'Accra', NULL, '00000000', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-08 11:21:15', '2022-01-08 11:21:15'),
(14, 21, NULL, NULL, '[\"45\",\"151\"]', 'Professional', NULL, NULL, '[null]', '[null]', 64, NULL, 'Kumasi', NULL, '000000000', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-08 11:23:52', '2022-01-08 11:23:52'),
(15, 22, NULL, NULL, '[\"90\"]', 'Professional', NULL, NULL, '[null]', '[null]', 187, NULL, 'London', NULL, '00000000', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-08 11:27:57', '2022-01-08 11:27:57'),
(16, 23, '1641641488.jpg', NULL, '[\"90\"]', 'Professional', NULL, NULL, '[null]', '[null]', 187, NULL, 'London', NULL, '7450181999', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-08 11:31:28', '2022-01-08 11:31:28'),
(17, 24, '1641641790.jpg', NULL, '[\"91\",\"89\"]', 'Professional', NULL, NULL, '[null]', '[null]', 161, NULL, 'Northwest', '2745', '797888805', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-08 11:35:23', '2022-01-08 11:36:30'),
(18, 25, NULL, NULL, '[\"94\"]', 'Professional', NULL, NULL, '[null]', '[null]', 64, NULL, 'Unknown', NULL, '000000000', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-08 11:39:11', '2022-01-08 11:39:11'),
(19, 26, NULL, NULL, '[\"26\",\"47\"]', 'Professional', NULL, NULL, '[null]', '[null]', 64, NULL, 'Kumasi, Ashanti Region', '233', '207442020', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-08 11:41:41', '2022-01-08 11:41:41'),
(20, 27, NULL, NULL, '[\"4\"]', 'Student', NULL, NULL, '[null]', '[null]', 187, NULL, 'London', 'CR07lE', '07877725007', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-08 11:44:19', '2022-01-08 11:44:19'),
(21, 28, NULL, NULL, '[\"50\",\"45\",\"94\"]', 'Professional', NULL, 'Albert specializes in Documentary Filmmaking, Docu-Dramas, Infomercials and Corporate Video Productions with the ultimate desire to make more meaningful and significant contributions to the general development and growth of Ghanaian and African society. He is also a well-known voice-over artist who has helped advertise and project some of Ghana`s most iconic brands.', '[null]', '[null]', 64, '#J11/8 Jungle Close, Teshie-Nungua Estates', 'Accra', '233', '0208111522', NULL, NULL, NULL, NULL, NULL, 'Nikon D7100 Camera, NL Post Production Editing Bench with Adobe Creative Suite', '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-08 11:49:26', '2022-01-08 11:49:26'),
(22, 29, NULL, NULL, '[\"69\"]', 'Professional', NULL, NULL, '[null]', '[null]', 187, NULL, 'Unknown', NULL, '00000000', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-08 11:51:45', '2022-01-08 11:51:45'),
(23, 30, NULL, NULL, '[\"50\"]', 'Professional', NULL, NULL, '[null]', '[null]', 187, NULL, 'Unknown', NULL, '00000000', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-08 11:53:06', '2022-01-08 11:53:06'),
(24, 31, NULL, NULL, '[\"26\"]', 'Professional', NULL, NULL, '[null]', '[null]', 187, NULL, 'Unknown', NULL, '00000000', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-08 11:54:13', '2022-01-08 11:54:13'),
(25, 32, '1641643174.png', NULL, '[\"94\",\"97\"]', 'Professional', NULL, NULL, '[\"http:\\/\\/imagefactory-maroc.com\\/\"]', '[null]', 116, NULL, 'Casablanca', NULL, '643591136', NULL, NULL, NULL, NULL, NULL, NULL, '[\"http:\\/\\/imagefactory-maroc.com\\/\"]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-08 11:59:34', '2022-01-08 11:59:34'),
(26, 33, '1641643454.jpg', NULL, '[\"34\",\"12\"]', 'Professional', NULL, 'Ray Lema is born in DRC-CONGO and currently lives in Paris (France). He\'s a composer, pianist, singer and multi-instrumentist. He has released more then 20 album and has won several awards for hi career. He has signed numerous soundtracks for the cinema and the theater. His last movie tracks was for \"Bienvenue au Gondwana\" directed by Mamane. He performs worldwide on stage solo piano, with his jazz band or string quartet and is frequently invited by symphony orchestra to play his musics.', '[\"http:\\/\\/www.raylema.com\\/\"]', '[null]', 59, '25 RUE TROUSSEAU', 'Paris', '75011', '663534800', NULL, NULL, NULL, NULL, NULL, NULL, '[\"https:\\/\\/vimeo.com\\/7216324\",\"https:\\/\\/vimeo.com\\/239993940\",\"https:\\/\\/vimeo.com\\/172716470\"]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-08 12:04:14', '2022-01-08 12:04:14'),
(27, 34, NULL, NULL, '[\"55\",\"62\",\"11\",\"45\"]', 'Professional', NULL, NULL, '[null]', '[null]', 105, NULL, 'Bamako', NULL, '56565660', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-08 12:08:30', '2022-01-08 12:08:30'),
(28, 35, NULL, NULL, '[\"90\",\"26\"]', 'Professional', NULL, NULL, '[null]', '[null]', 64, NULL, 'Unknown', NULL, '00000000', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-08 12:10:44', '2022-01-08 12:10:44'),
(29, 38, NULL, NULL, '[\"45\"]', 'Professional', NULL, NULL, '[null]', '[null]', 197, NULL, 'Unknown', NULL, '00000000', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-08 12:12:50', '2022-01-08 12:12:50'),
(30, 39, NULL, NULL, '[\"137\",\"19\",\"17\"]', 'Professional', NULL, NULL, '[\"http:\\/\\/www.ggjgtkk.com\\/\"]', '[\"2\"]', 75, 'No 19B, Azad Nagar, 2nd Street, lic colony', 'Hyderabad', '620021', '9500628875', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-08 12:18:11', '2022-01-08 12:18:11'),
(31, 40, NULL, NULL, '[\"3\"]', 'Professional', NULL, NULL, '[null]', '[null]', 75, NULL, 'Unknown', NULL, '00000000', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-08 12:19:33', '2022-01-08 12:19:33'),
(32, 41, NULL, NULL, '[\"94\"]', 'Professional', NULL, NULL, '[null]', '[null]', 64, NULL, 'Unknown', NULL, '00000000', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-08 12:20:40', '2022-01-08 12:20:40'),
(33, 42, '1641644602.jpg', NULL, '[\"25\"]', 'Student', NULL, NULL, '[null]', '[null]', 64, 'Kaneshie #22', 'Accra', '233', '0243211922', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-08 12:23:22', '2022-01-08 12:23:22'),
(34, 43, NULL, NULL, '[\"12\"]', 'Student', NULL, NULL, '[null]', '[null]', 64, NULL, 'Unknown', NULL, '00000000', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-08 12:24:36', '2022-01-08 12:24:36'),
(35, 44, NULL, NULL, '[\"45\"]', 'Professional', NULL, NULL, '[null]', '[null]', 64, NULL, 'Unknown', NULL, '00000000', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-08 12:26:03', '2022-01-08 12:26:03'),
(36, 48, '1641646586.jpg', 'Stonedog Productions', NULL, NULL, '[\"95\",\"94\"]', NULL, '[\"http:\\/\\/www.stonedog.info\"]', 'null', 187, '60 Swinley House, Redhill Street', 'London', 'NW1 4BB', '2073884676', NULL, NULL, NULL, NULL, NULL, 'Cameras, Lights, Edit Suites, Sound Recording Equipment', '[\"https:\\/\\/www.youtube.com\\/watch?v=jCR9-q9nnrg\",\"https:\\/\\/www.youtube.com\\/watch?v=sy1vKuYT4Hs\",\"https:\\/\\/www.youtube.com\\/watch?v=AJfXi3OAnXQ&t=37s\"]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-08 12:56:26', '2022-01-08 13:09:55'),
(37, 50, NULL, 'unknown', NULL, NULL, '[\"1\"]', NULL, '[null]', 'null', 187, NULL, 'Unknown', NULL, '00000000', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-10 07:54:46', '2022-01-10 07:54:46'),
(38, 52, NULL, 'Jamagold movies prod.plc', NULL, NULL, '[\"95\"]', NULL, '[null]', 'null', 126, NULL, 'Unknown', NULL, '00000000', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-10 08:27:43', '2022-01-10 08:27:43'),
(39, 53, '1641803650.jpg', 'Tripple Effez Studios', NULL, NULL, '[\"102\",\"54\",\"58\",\"106\"]', NULL, '[null]', 'null', 64, NULL, 'Accra', '23321', '541202379', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-10 08:34:10', '2022-01-10 08:34:10'),
(40, 54, NULL, 'Zamrama Records', NULL, NULL, '[\"99\"]', NULL, '[null]', 'null', 47, NULL, 'djibouti', NULL, '09984848484', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-10 08:37:46', '2022-01-10 08:37:46'),
(41, 55, NULL, 'Free', NULL, NULL, '[\"3\"]', NULL, '[null]', 'null', 75, NULL, 'Unknown', NULL, '00000000', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-10 08:40:27', '2022-01-10 08:40:27'),
(42, 51, NULL, NULL, '[\"1\"]', 'Professional', NULL, NULL, '[null]', '[null]', 187, NULL, 'Unknown', NULL, '00000000', NULL, NULL, NULL, NULL, NULL, NULL, '[null]', NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-01-10 08:43:17', '2022-01-10 08:43:17'),
(45, 59, '1649679290.png', NULL, '[\"1\"]', NULL, NULL, NULL, NULL, NULL, 15, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-04-11 12:14:50', '2022-04-11 12:14:50'),
(46, 60, '1649679544.png', 'test', NULL, NULL, '[\"21\"]', NULL, NULL, NULL, 18, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-04-11 12:19:04', '2022-04-11 12:19:04'),
(55, 69, '1659447902.png', NULL, '[\"45\"]', NULL, NULL, NULL, NULL, NULL, 187, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-08-02 13:45:02', '2022-08-02 13:45:02'),
(56, 70, '1666348033.png', NULL, '[\"1\",\"2\"]', NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1999-02-02', 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-08-12 13:49:42', '2022-10-21 10:27:14'),
(57, 71, '1660313101.png', NULL, '[\"1\"]', NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2006-06-11', 0, 'guardian child name', '2002-05-10', 'guardian relation', 'guardian address', '1231231231', 'guardianTestChildUser@gmail.com', '1660313101.jpg', NULL, NULL, NULL, '2022-08-12 14:05:01', '2022-08-12 14:05:01'),
(60, 77, '1662550794.png', NULL, '[\"1\"]', NULL, NULL, NULL, NULL, NULL, 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-09-07 11:39:54', '2022-09-07 11:39:54'),
(61, 78, '1662559398.png', NULL, '[\"2\"]', NULL, NULL, NULL, NULL, NULL, 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-09-07 14:03:18', '2022-09-07 14:03:18'),
(62, 20, '1666165901.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-10-19 07:51:41', '2022-10-19 07:51:41'),
(63, 73, '1666349591.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-10-21 10:53:11', '2022-10-21 10:53:11'),
(64, 79, '1676104494.png', NULL, '[\"26\",\"50\"]', 'Professional', NULL, NULL, '[null]', '[null]', 64, NULL, 'Greater Accra', NULL, '0577521047', '0577521047', NULL, NULL, NULL, NULL, NULL, '[null]', '[null]', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-12-29 13:22:05', '2023-02-11 08:34:54'),
(69, 84, '1674562157.png', NULL, '[\"5\"]', NULL, NULL, NULL, NULL, NULL, 14, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-01-24 12:09:18', '2023-01-24 12:09:18'),
(70, 85, '1675041457.png', NULL, '[\"94\"]', NULL, NULL, NULL, NULL, NULL, 64, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-01-30 01:16:28', '2023-01-30 01:17:37'),
(71, 86, '1675239726.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-02-01 08:21:22', '2023-02-01 08:22:06'),
(72, 87, '1675239854.png', NULL, '[\"1\"]', NULL, NULL, NULL, NULL, NULL, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-02-01 08:24:14', '2023-02-01 08:24:14'),
(73, 88, '1675247994.png', 'test1000', NULL, NULL, '[\"14\"]', NULL, NULL, NULL, 9, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-02-01 10:39:54', '2023-02-01 10:39:54'),
(74, 89, '1675703527.png', NULL, '[\"1\",\"90\"]', 'Professional', NULL, '<p>An artist who sees the world through a lens, creating stunning photos that tell a story.</p>', '[null]', '[\"1\"]', 64, 'Anunsah Clottey', 'Accra', '00233', '+233247290101', '0247290101', '0247290101', 'https://www.facebook.com/profile.php?id=100081730175106&mibextid=LQQJ4d', 'https://www.instagram.com/profile.php?id=100081730175106&mibextid=LQQJ4d', 'https://www.linkedin.com/profile.php?id=100081730175106&mibextid=LQQJ4d', 'Camera', '[null]', '[\"https:\\/\\/www.facebook.com\\/profile.php?id=100081730175106&mibextid=LQQJ5e\"]', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Pamela', 'pamelamills881@gmail.com', '0247290101', '2023-02-06 17:01:52', '2023-02-06 17:24:34'),
(75, 93, NULL, 'Chiaroscuro Magazine', NULL, NULL, '[\"4\"]', NULL, NULL, NULL, 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-02-14 12:10:56', '2023-02-14 12:10:56'),
(77, 96, '1676989132.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-02-21 14:18:52', '2023-02-21 14:18:52'),
(78, 97, '1677066925.png', NULL, '[\"4\"]', NULL, NULL, NULL, NULL, NULL, 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-02-22 11:55:25', '2023-02-22 11:55:25'),
(79, 98, '1677067036.png', NULL, '[\"4\"]', NULL, NULL, NULL, NULL, NULL, 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-02-22 11:57:16', '2023-02-22 11:57:16'),
(80, 99, NULL, NULL, '[\"5\"]', NULL, NULL, NULL, NULL, NULL, 9, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-02-28 12:12:51', '2023-02-28 12:12:51'),
(81, 100, '1677587149.png', NULL, '[\"5\"]', NULL, NULL, NULL, NULL, NULL, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-02-28 12:14:22', '2023-02-28 12:25:49'),
(82, 101, '1677586917.png', NULL, '[\"4\"]', NULL, NULL, NULL, NULL, NULL, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-02-28 12:21:57', '2023-02-28 12:21:57');

-- --------------------------------------------------------

--
-- Структура таблицы `videos`
--

CREATE TABLE `videos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `type` tinyint(4) NOT NULL,
  `description` text NOT NULL,
  `running_time` varchar(8) DEFAULT NULL,
  `film_format` varchar(32) DEFAULT NULL,
  `url` text NOT NULL,
  `writer` varchar(60) DEFAULT NULL,
  `producer` varchar(60) DEFAULT NULL,
  `director` varchar(60) DEFAULT NULL,
  `company` varchar(60) DEFAULT NULL,
  `editor` varchar(60) DEFAULT NULL,
  `soundman` varchar(60) DEFAULT NULL,
  `sound_post_or_design` varchar(60) DEFAULT NULL,
  `composer` varchar(60) DEFAULT NULL,
  `executive_producer` varchar(60) DEFAULT NULL,
  `dop` date DEFAULT NULL COMMENT 'Date Of Production',
  `is_inactive` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0 = active, 1 = inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `videos`
--

INSERT INTO `videos` (`id`, `user_id`, `title`, `slug`, `type`, `description`, `running_time`, `film_format`, `url`, `writer`, `producer`, `director`, `company`, `editor`, `soundman`, `sound_post_or_design`, `composer`, `executive_producer`, `dop`, `is_inactive`, `created_at`, `updated_at`) VALUES
(3, 1, 'LINDA KARSHAN : STUDIO VIEW & JOTTINGS', 'linda-karshan-studio-view-jottings', 4, '<p>This is a documentary based on an extempore conversation between groundbreaking American artist Linda Karshan and Ghanaian filmmaker and poet Ishmael Annobil, on 27 October 2017.</p><p>An adjunct to an interview about Karshan\'s pivotal works, \'Studio View &amp; Jottings\' concentrates on the artist\'s keynote exhibition, \'Linda Karshan: Studio View\' (The Redfern Gallery, in 2017), and her spellbinding \'jottings\' on telling scholarly thought, philosophies, theories and re-workings of old and new aphorisms and wisdoms, that form a parallel narrative in the exhibition catalogue: \'Studio View: A book in There Parts\'.</p><p>This short film sees Karshan at her most erudite, establishing her classical and contemporary influences as well as her uncanny affinity with the primordial, pre-intellectual mark makers, and her apparent atavism.</p><p>Producer/Director/Editor: Ishmael Annobil<br>Cinematographers: Ishmael annobil and Nana Yaa Annobil</p>', NULL, NULL, 'https://youtu.be/zklG89Y-pDI', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-05-05', 0, '2022-06-17 13:11:07', '2022-06-17 13:11:07'),
(4, 1, 'INSOMNIA', 'insomnia', 4, '<p>Trailer of INSOMNIA, a documentary based on Ishmael Annobil\'s acclaimed monograph of night photographs of London.</p>', NULL, NULL, 'https://youtu.be/wFu-i_NBWkU', 'Ishmael Annobil & Lily Tonkin-Wells', 'Ishmael Annobil', 'Ishmael Annobil & Nana Yaa Annobil', 'Stonedog Productions', NULL, NULL, NULL, NULL, NULL, '2021-12-21', 0, '2022-06-17 19:53:22', '2022-06-17 19:53:22'),
(6, 1, 'LINDA KARSHAN - COVID-19 CONVERSATION', 'linda-karshan-covid-19-conversation', 4, '<p>The first Covid-19 lockdown in New York invoked artist Linda Karshan’s memory of her father’s crippling polio affliction in the 1952/53 epidemic, and his gallant battle against it. This inspired her to “push back” by producing her most prolific body of work to date, “…because I can stand up, and he could not.” &nbsp;</p><p>A World War II hero, Karshan’s father, Roger E. Joseph, was mentally equipped to grapple with his debilitating illness with uncommon fortitude — he outlived his doctor’s pessimistic prognosis by sixteen years, during which he resumed law practice in his family’s law chambers..</p><p>Directed by Ghanaian poet/filmmaker Ishmael Fiifi Annobil, Linda Karshan: Covid-19 Conversation shows Linda Karshan at her most eloquent, offering a rare insight into the pioneering minimalist artist’s inner and outer impulses, during her \"channelling” of the art works, which saw her draw circles for the first time in her long career, and the influential role played by her agent, Jill Silverman van Coenegrachts.&nbsp;</p><p>Linda Karshan: Covid-19 Conversation evokes Karshan’s profound art practice, her magnificent exhibitions, and her groundbreaking ‘Walked Drawing’ genre. It is lavishly illustrated with telling family photography, and interspersed with poignant anecdotes from the collective memories of Linda and her sisters. It also offers a mesmerising tableau of the new \'Covid Works\'. &nbsp;</p><p>It is a testament to human resilience, and to the role of memory in the mark making of artists. It is Linda’s requiem for her father.</p><p>Director/Editor: ISHMAEL ANNOBIL&nbsp;<br>Cinematography/Sound: MAX MALLEN&nbsp;<br>Associate Producer: JILL SILVERMAN VAN COENEGRACHTS&nbsp;<br>Still Photography: ROGER KARSHAN, NANA YAA ANNOBIL, ALLISON WUCHER, ISHMAEL ANNOBIL&nbsp;<br>Production House: STONEDOG PRODUCTIONS</p><p>MORE INFO:<br>Linda Karshan: https://lindakarshanstudio.com/<br>Jill Silverman van Coenegrachts: https://jsvcprojects.com/<br>Stonedog Productions: https://www.stonedog.info/</p>', NULL, NULL, 'https://youtu.be/kaS_NHSi4YA', 'Ishmael Annobil', 'Ishmael Annobil', 'Ishmael Annobil & Nana Yaa Annobil', 'Stonedog Productions', NULL, NULL, NULL, NULL, NULL, '2021-01-14', 0, '2022-06-17 20:16:09', '2022-06-17 20:16:09'),
(7, 1, 'SALAMANDER WALKS TRAILER (HD)', 'salamander-walks-trailer-hd', 4, '<p>Salamander, a society lady on the verge of a nervous breakdown, retreats to a quiet place to find and debate with herself. But an all-knowing pseudo-priest, Orfeo, awaits her. He is determined to turn the whole thing into an uncomfortably dredging psychoanalysis, while she craves her own private contemplation and, possibly, a brutally simple solution. Meanwhile, a hit-man waits in the wings to finish her off.</p><p>Cornered by her own haunting memories, and jiggled by her nemesis/exorcist (Orfeo), she slips in and out of ‘reason’, and takes to deconstructing and abstracting language at will. But Orfeo is unshakeable; he travels the course with her, interpreting even her weirdest utterances with annoying precision, experiencing her hallucinations with her, till she finally cracks. Set in a monastery, this surreal piece establishes a seamless interface between reality and the surrealism of lunacy and dreams.&nbsp;</p><p>Written and directed by Ghanaian poet Ishmael Annobil, Salamander Walks was shot in five days, using multiple cameras, and on a sub-micro budget.&nbsp;</p><p><strong>CAST</strong>:&nbsp;<br>Lydia Hourihan - Salamander&nbsp;<br>Conrad Peters - Orfeo<br>Glen John Baptiste - Hitman<br>Joan Plunkett - Lead Witch<br>Catherine Dunne and Elie Mitra - Junior Witches</p><p><strong>CREW</strong>:<br>Writer/Producer/Director: Ishmael Annobil<br>Director of Photography: Ishmael Annobil<br>Camera: Hossein Taraz, Max Mallen, Ishmael Annobil<br>Sound: Simon Rycroft<br>Editors: Simon Rycroft, Hossein Taraz and Ishmael Annobil<br>Sound Consultant: Nikos Nikolalaios<br>Lighting Consultant: Ori Batut<br>Visual Effects: Simon Rycroft<br>Music: Ishmael Annobil</p><p><strong>TECHNICAL REHEARSAL CREW:</strong><br>Camera: Damien Kwasnik, Max Mallen, Hossein Taraz, Kevin Adamson (Steadicam) / DOP: James Buck / SOUND: Marco Iavaronne and Nikos Nikolalaios</p>', NULL, NULL, 'https://youtu.be/VWet1xaMDqs', 'Ishmael Annobil', 'Ishmael Annobil', 'Ishmael Annobil & Nana Yaa Annobil', 'Stonedog Productions', NULL, NULL, NULL, NULL, NULL, '2020-03-06', 0, '2022-06-17 20:22:51', '2022-06-17 20:22:51'),
(9, 1, 'HORNSLETH: PRODUCT OF LOVE', 'hornsleth-product-of-love', 4, '<p>Running time: 105 Minutes<br>Format: HD / For Big Screen<br>Sound Version 1: 5.1 Theatrical<br>Sound Version 2: Stereo</p><p>SYNOPSIS: Hornsleth: Product of Love is the definitive documentary about the controversial Danish-Scot conceptual artist, Kristian Von Hornsleth. Produced over a three year period, this film goes under the skin of the most understood counter-cultural artist of his generation. It is a very powerful and beautiful reflection on a formidable artist.</p><p>Product of Love taps deeply into Hornsleth’s work: the exquisite inner narratives, his use of eroticism to subvert the power of the advertising industry, his response to Third World poverty and abuse, his motivations, influences, fears and ambitions. It offers a sobering analysis of the man and his work.</p><p>Narrated with finesse by Harry Potter star Jon Campling, Product of Love features very potent interviews with Hornsleth, very intoxicating analysis by renowned German art historian and critic Wolf Gunther Thiel, and a pinpointed breakdown by American research sociologist Glenn Muschert of University of Miami.</p><p>Hornsleth: Product of Love a tour de force by poet/director Ishmael Annobil, whose incisive journalism and lyrical critique underpin this “sweetly unnerving” documentary. He describes the film as, “a bonfire in the arctic”.</p><p>Editing and grading is by Damien Kwasnik, whose ‘crafted’ cut, coupled with his finely nuanced colour work, helps make Product of Love a film to contend with on all fronts.</p><p>Cinematography is by Max Mallen, Damien Kwasnik, Ishmael Annobil, and Jeff Gardner (USA). Sound Post services and Re-recording mixing is by renowned sound designer Scott Marshall of Bamsound.</p><p>Writer/Producer/Director: Ishmael Fiifi Annobil<br>Narrated by Jon Campling<br>Editor/Colourist: Damian Kwasnik<br>Cinematographers: Max Mallen, Damien Kwasnik, Ishmael Annobil, and Jeff Gardner (USA).<br>Sound Recordists: Marco Iavarone, Nikos Nikolalaios, Ishmael Annobil and Damian Kwasnik<br>Re-recording Mixer / Sound Designer: Scott Marshall<br>Sound Post Services: Bamsound.</p>', NULL, NULL, 'https://youtu.be/sy1vKuYT4Hs', 'Ishmael Annobil', 'Ishmael Annobil', 'Ishmael Annobil', 'Stonedog Productions', NULL, NULL, NULL, NULL, NULL, '2015-02-18', 0, '2022-06-18 13:22:02', '2022-06-18 13:22:02'),
(10, 1, 'GLINT: A PROCESSION', 'glint-a-procession', 4, '<p>Linda Karshan discusses with Ishmael Annobil her 2016 series, Glint I-VII, created in collaboration with Gregory Burnet, New York City, 3-6 April 2016.</p><p>Cinematographers: Ishmael Annobil &amp; Nana Yaa Annobil</p>', NULL, NULL, 'https://youtu.be/pxzi028gmkA', 'Ishmael Annobil', NULL, 'Ishmael Annobil', 'Stonedog Productions', NULL, NULL, NULL, NULL, NULL, '2022-10-01', 0, '2022-06-18 19:56:48', '2022-06-18 19:56:48'),
(11, 12, 'Test Video', 'test-video', 3, '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam aliquam magna justo, eget tincidunt elit mattis sit amet. Pellentesque odio odio, tincidunt sed vehicula eu, pellentesque venenatis mauris. Ut eu mauris non magna mattis luctus at vel risus. Nunc posuere tellus ac sollicitudin imperdiet. Mauris ac turpis tempor, tincidunt nisi et, congue tortor. Aliquam erat volutpat. Nunc ut dapibus leo. Fusce ac nunc nec sem imperdiet pretium.</p>', NULL, NULL, 'https://youtu.be/o9lzrqkvCwI', 'Test Writer', 'Test Producer', 'Test Director', 'Test Co.', 'Test Editor', 'Test SoundMan', 'Test', 'Test Composer', 'Test', '2022-07-02', 0, '2022-07-02 06:47:55', '2022-07-16 12:59:38'),
(12, 12, 'test with file formate', 'test-with-file-formate', 1, '<p>test</p>', '03:03:40', 'Ultra HD', 'https://www.youtube.com/watch?v=8hGQUyzP7_M', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', 'test', '2022-08-06', 0, '2022-08-06 13:04:18', '2022-08-06 13:04:18');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `advertisement`
--
ALTER TABLE `advertisement`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `casting_and_auditions`
--
ALTER TABLE `casting_and_auditions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `casting_and_auditions_slug_unique` (`slug`),
  ADD KEY `casting_and_auditions_user_id_foreign` (`user_id`);

--
-- Индексы таблицы `collection_notice_category`
--
ALTER TABLE `collection_notice_category`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `collection_video_types`
--
ALTER TABLE `collection_video_types`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comments_user_id_foreign` (`user_id`),
  ADD KEY `comments_commentable_id_foreign` (`commentable_id`);

--
-- Индексы таблицы `community`
--
ALTER TABLE `community`
  ADD PRIMARY KEY (`id`),
  ADD KEY `community_user_id_foreign` (`user_id`);

--
-- Индексы таблицы `content`
--
ALTER TABLE `content`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Индексы таблицы `film_jobs`
--
ALTER TABLE `film_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `film_jobs_slug_unique` (`slug`),
  ADD KEY `film_jobs_user_id_foreign` (`user_id`);

--
-- Индексы таблицы `follow_users`
--
ALTER TABLE `follow_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `follow_users_follwer_id_foreign` (`follower_id`),
  ADD KEY `follow_users_follwing_id_foreign` (`following_id`);

--
-- Индексы таблицы `footers`
--
ALTER TABLE `footers`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`),
  ADD KEY `media_user_id_foreign` (`user_id`);

--
-- Индексы таблицы `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `notices`
--
ALTER TABLE `notices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `notices_slug_unique` (`slug`),
  ADD KEY `notices_user_id_foreign` (`user_id`);

--
-- Индексы таблицы `oauth_access_tokens`
--
ALTER TABLE `oauth_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_access_tokens_user_id_index` (`user_id`);

--
-- Индексы таблицы `oauth_auth_codes`
--
ALTER TABLE `oauth_auth_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_auth_codes_user_id_index` (`user_id`);

--
-- Индексы таблицы `oauth_clients`
--
ALTER TABLE `oauth_clients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_clients_user_id_index` (`user_id`);

--
-- Индексы таблицы `oauth_personal_access_clients`
--
ALTER TABLE `oauth_personal_access_clients`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `oauth_refresh_tokens`
--
ALTER TABLE `oauth_refresh_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oauth_refresh_tokens_access_token_id_index` (`access_token_id`);

--
-- Индексы таблицы `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Индексы таблицы `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Индексы таблицы `service_set_corporate`
--
ALTER TABLE `service_set_corporate`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `skill_set_individual`
--
ALTER TABLE `skill_set_individual`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `tag_meta`
--
ALTER TABLE `tag_meta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tag_meta_tag_id_foreign` (`tag_id`),
  ADD KEY `tag_meta_user_id_foreign` (`user_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- Индексы таблицы `user_detail`
--
ALTER TABLE `user_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_detail_user_id_foreign` (`user_id`);

--
-- Индексы таблицы `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `videos_slug_unique` (`slug`),
  ADD KEY `videos_user_id_foreign` (`user_id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `advertisement`
--
ALTER TABLE `advertisement`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `casting_and_auditions`
--
ALTER TABLE `casting_and_auditions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `collection_notice_category`
--
ALTER TABLE `collection_notice_category`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT для таблицы `collection_video_types`
--
ALTER TABLE `collection_video_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `community`
--
ALTER TABLE `community`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `content`
--
ALTER TABLE `content`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `film_jobs`
--
ALTER TABLE `film_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `follow_users`
--
ALTER TABLE `follow_users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `footers`
--
ALTER TABLE `footers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `media`
--
ALTER TABLE `media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT для таблицы `notices`
--
ALTER TABLE `notices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `oauth_clients`
--
ALTER TABLE `oauth_clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `oauth_personal_access_clients`
--
ALTER TABLE `oauth_personal_access_clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `service_set_corporate`
--
ALTER TABLE `service_set_corporate`
  MODIFY `id` int(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=151;

--
-- AUTO_INCREMENT для таблицы `skill_set_individual`
--
ALTER TABLE `skill_set_individual`
  MODIFY `id` int(3) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=156;

--
-- AUTO_INCREMENT для таблицы `tags`
--
ALTER TABLE `tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблицы `tag_meta`
--
ALTER TABLE `tag_meta`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;

--
-- AUTO_INCREMENT для таблицы `user_detail`
--
ALTER TABLE `user_detail`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT для таблицы `videos`
--
ALTER TABLE `videos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `casting_and_auditions`
--
ALTER TABLE `casting_and_auditions`
  ADD CONSTRAINT `casting_and_auditions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_commentable_id_foreign` FOREIGN KEY (`commentable_id`) REFERENCES `community` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `community`
--
ALTER TABLE `community`
  ADD CONSTRAINT `community_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `film_jobs`
--
ALTER TABLE `film_jobs`
  ADD CONSTRAINT `film_jobs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `follow_users`
--
ALTER TABLE `follow_users`
  ADD CONSTRAINT `follow_users_follwer_id_foreign` FOREIGN KEY (`follower_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `follow_users_follwing_id_foreign` FOREIGN KEY (`following_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `media`
--
ALTER TABLE `media`
  ADD CONSTRAINT `media_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `notices`
--
ALTER TABLE `notices`
  ADD CONSTRAINT `notices_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `tag_meta`
--
ALTER TABLE `tag_meta`
  ADD CONSTRAINT `tag_meta_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tag_meta_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `user_detail`
--
ALTER TABLE `user_detail`
  ADD CONSTRAINT `user_detail_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `videos`
--
ALTER TABLE `videos`
  ADD CONSTRAINT `videos_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
