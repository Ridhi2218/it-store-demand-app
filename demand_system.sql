-- phpMyAdmin SQL Dump
-- version 3.5.4
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Aug 10, 2025 at 01:13 PM
-- Server version: 5.5.28-log
-- PHP Version: 5.4.9

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `demand_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `cms_complaints`
--

CREATE TABLE IF NOT EXISTS `cms_complaints` (
  `complaint_id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `intercom` varchar(50) DEFAULT NULL,
  `type` enum('Hardware','Software','Network','Telecom') NOT NULL,
  `status` enum('Pending','Active','Review Pending','Resolved') NOT NULL DEFAULT 'Pending',
  `assignment_time` datetime DEFAULT NULL,
  `resolution_time` datetime DEFAULT NULL,
  `solution` text,
  `created_at` datetime DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `employee_user_name` varchar(255) NOT NULL,
  `assigned_engineer_username` varchar(255) DEFAULT NULL,
  `assigned_by_admin_username` varchar(255) DEFAULT NULL,
  `engineer_status` varchar(255) DEFAULT NULL,
  `telecom_number` varchar(20) DEFAULT NULL,
  `admin_status` varchar(50) DEFAULT 'Pending',
  `admin_feedback` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`complaint_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=72 ;

--
-- Dumping data for table `cms_complaints`
--

INSERT INTO `cms_complaints` (`complaint_id`, `title`, `description`, `location`, `intercom`, `type`, `status`, `assignment_time`, `resolution_time`, `solution`, `created_at`, `updated_at`, `employee_user_name`, `assigned_engineer_username`, `assigned_by_admin_username`, `engineer_status`, `telecom_number`, `admin_status`, `admin_feedback`) VALUES
(70, 'dfdddfg', 'gfdgddf', 'dgddgg', '3313', 'Software', 'Pending', NULL, NULL, NULL, '2025-08-05 22:45:33', '2025-08-05 17:15:33', 'jiya2', NULL, NULL, NULL, '', 'Pending', NULL),
(71, 'bhjgm', 'jnbkn', 'vyujknl', '9868', 'Hardware', 'Pending', NULL, NULL, NULL, '2025-08-05 22:46:00', '2025-08-05 17:16:00', 'jiya2', NULL, NULL, NULL, '', 'Pending', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cms_feedback`
--

CREATE TABLE IF NOT EXISTS `cms_feedback` (
  `complaint_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `reason` text,
  `submitted_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`complaint_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `cms_role`
--

CREATE TABLE IF NOT EXISTS `cms_role` (
  `id` int(11) NOT NULL DEFAULT '0',
  `first_name` varchar(512) DEFAULT NULL,
  `middle_name` varchar(512) DEFAULT NULL,
  `last_name` varchar(512) DEFAULT NULL,
  `gen` varchar(512) DEFAULT NULL,
  `dob` varchar(512) DEFAULT NULL,
  `mobile_no` int(11) DEFAULT NULL,
  `email_id` varchar(512) DEFAULT NULL,
  `cadre_id` int(11) DEFAULT NULL,
  `desig_id` int(11) DEFAULT NULL,
  `internal_desig_id` int(11) DEFAULT NULL,
  `group_id` int(11) DEFAULT NULL,
  `user_type` varchar(512) DEFAULT NULL,
  `telephone_no` int(11) DEFAULT NULL,
  `user_name` varchar(512) DEFAULT NULL,
  `password` varchar(512) DEFAULT NULL,
  `status` varchar(512) DEFAULT NULL,
  `is_gazetted` varchar(512) DEFAULT NULL,
  `is_created` varchar(512) DEFAULT NULL,
  `is_deleted` varchar(512) DEFAULT NULL,
  `role` varchar(512) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `cms_role`
--

INSERT INTO `cms_role` (`id`, `first_name`, `middle_name`, `last_name`, `gen`, `dob`, `mobile_no`, `email_id`, `cadre_id`, `desig_id`, `internal_desig_id`, `group_id`, `user_type`, `telephone_no`, `user_name`, `password`, `status`, `is_gazetted`, `is_created`, `is_deleted`, `role`) VALUES
(1, 'Software Engineer', '1', '', NULL, NULL, NULL, NULL, 1, NULL, 201, NULL, 'Generic', NULL, 'sof_eng_1', 'bd00eb0f2a3ce174d021c6c7a6163eba', NULL, NULL, NULL, NULL, 'Sof Engineer'),
(2, 'Network Engineer', '1', '', NULL, NULL, NULL, NULL, 2, NULL, 202, NULL, 'Generic', NULL, 'net_eng_1', '81dc9bdb52d04dc20036dbd8313ed055', NULL, NULL, NULL, NULL, 'Net Engineer'),
(3, 'IT Hardware Engineer', '1', '', NULL, NULL, NULL, NULL, 3, NULL, 203, NULL, 'Generic', NULL, 'it_eng_1', '81dc9bdb52d04dc20036dbd8313ed055', NULL, NULL, NULL, NULL, 'IT Engineer'),
(4, 'Telecom Engineer', '1', '', NULL, NULL, NULL, NULL, 4, NULL, 204, NULL, 'Generic', NULL, 'tel_eng_1', '81dc9bdb52d04dc20036dbd8313ed055', NULL, NULL, NULL, NULL, 'Tel Engineer'),
(5, 'Software Admin', '', '', NULL, NULL, NULL, NULL, 5, NULL, 205, NULL, 'Generic', NULL, 'software_admin', 'c5edac1b8c1d58bad90a246d8f08f53b', NULL, NULL, NULL, NULL, 'Software'),
(6, 'Network Admin', '', '', NULL, NULL, NULL, NULL, 6, NULL, 206, NULL, 'Generic', NULL, 'network_admin', '81dc9bdb52d04dc20036dbd8313ed055', NULL, NULL, NULL, NULL, 'Network'),
(7, 'Telecom Admin', '', '', NULL, NULL, NULL, NULL, 7, NULL, 207, NULL, 'Generic', NULL, 'telecom_admin', '6ec83e90a665080df36a684a7373de77', NULL, NULL, NULL, NULL, 'Telecom'),
(8, 'IT Hardware Admin', '', '', NULL, NULL, NULL, NULL, 8, NULL, 208, NULL, 'Generic', NULL, 'ithardware_admin', '81dc9bdb52d04dc20036dbd8313ed055', NULL, NULL, NULL, NULL, 'IT Hardware'),
(9, 'Super Admin', '', '', NULL, NULL, NULL, NULL, 9, NULL, 209, NULL, 'Generic', NULL, 'super_admin', '81dc9bdb52d04dc20036dbd8313ed055', NULL, NULL, NULL, NULL, 'Super Admin'),
(10, 'Network Engineer', 'Rupendra', '', NULL, NULL, NULL, NULL, 10, NULL, 202, NULL, 'Generic', NULL, 'rupendra_123', '81dc9bdb52d04dc20036dbd8313ed055', NULL, NULL, NULL, NULL, 'Net Engineer'),
(11, 'Network Engineer', 'Bhupendra', '', NULL, NULL, NULL, NULL, 11, NULL, 202, NULL, 'Generic', NULL, 'bhupendra_123', '81dc9bdb52d04dc20036dbd8313ed055', NULL, NULL, NULL, NULL, 'Net Engineer'),
(12, 'Network Engineer', 'Vipro', '', NULL, NULL, NULL, NULL, 12, NULL, 202, NULL, 'Generic', NULL, 'vipro_123', '81dc9bdb52d04dc20036dbd8313ed055', NULL, NULL, NULL, NULL, 'Net Engineer'),
(13, 'Software Engineer', '2', '', NULL, NULL, NULL, NULL, 13, NULL, 201, NULL, 'Generic', NULL, 'sof_eng_2', '81dc9bdb52d04dc20036dbd8313ed055', NULL, NULL, NULL, NULL, 'Sof Engineer'),
(14, 'IT Hardware Engineer', '2', NULL, NULL, NULL, NULL, NULL, 14, NULL, 203, NULL, 'Generic', NULL, 'it_eng_2', '81dc9bdb52d04dc20036dbd8313ed055', NULL, NULL, NULL, NULL, 'IT Engineer'),
(15, 'Telecom Engineer', '2', NULL, NULL, NULL, NULL, NULL, 15, NULL, 204, NULL, 'Generic', NULL, 'tel_eng_2', '81dc9bdb52d04dc20036dbd8313ed055', NULL, NULL, NULL, NULL, 'Tel Engineer');

-- --------------------------------------------------------

--
-- Table structure for table `id_cadre`
--

CREATE TABLE IF NOT EXISTS `id_cadre` (
  `id` tinyint(4) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `is_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `is_deleted` enum('yes','no') NOT NULL DEFAULT 'no',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=16 ;

--
-- Dumping data for table `id_cadre`
--

INSERT INTO `id_cadre` (`id`, `name`, `is_created`, `is_deleted`) VALUES
(1, 'Junior Engineer', '2025-07-31 07:01:29', 'no'),
(2, 'Senior Engineer', '2025-07-31 07:01:29', 'no'),
(3, 'Assistant Manager', '2025-07-31 07:01:29', 'no'),
(4, 'Manager', '2025-07-31 07:01:29', 'no'),
(5, 'Senior Manager', '2025-07-31 07:01:29', 'no'),
(6, 'Deputy Director', '2025-07-31 07:01:29', 'no'),
(7, 'Director', '2025-07-31 07:01:29', 'no'),
(8, 'Deputy General Manager', '2025-07-31 07:01:29', 'no'),
(9, 'General Manager', '2025-07-31 07:01:29', 'no'),
(10, 'Chief Engineer', '2025-07-31 07:01:29', 'no'),
(11, 'Executive Engineer', '2025-07-31 07:01:29', 'no'),
(12, 'Superintendent Engineer', '2025-07-31 07:01:29', 'no'),
(13, 'Project Coordinator', '2025-07-31 07:01:29', 'no'),
(14, 'Technical Officer', '2025-07-31 07:01:29', 'no'),
(15, 'Administrative Officer', '2025-07-31 07:01:29', 'no');

-- --------------------------------------------------------

--
-- Table structure for table `id_desig`
--

CREATE TABLE IF NOT EXISTS `id_desig` (
  `id` int(4) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `desig_fullname` varchar(50) NOT NULL,
  `cadre_id` tinyint(4) NOT NULL,
  `is_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `is_deleted` enum('yes','no') NOT NULL DEFAULT 'no',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=26 ;

--
-- Dumping data for table `id_desig`
--

INSERT INTO `id_desig` (`id`, `name`, `desig_fullname`, `cadre_id`, `is_created`, `is_deleted`) VALUES
(1, 'SC''H''', 'Scientist ''H''', 0, '0000-00-00 00:00:00', 'yes'),
(2, 'SC''G''', 'Scientist ''G''', 0, '0000-00-00 00:00:00', 'no'),
(3, 'SC''F''', 'Scientist ''F''', 0, '0000-00-00 00:00:00', 'yes'),
(4, 'SC''E''', 'Scientist ''E''', 0, '0000-00-00 00:00:00', 'yes'),
(5, 'SC''D''', 'Scientist ''D''', 0, '0000-00-00 00:00:00', 'yes'),
(6, 'SC''C''', 'Scientist ''C''', 0, '0000-00-00 00:00:00', 'no'),
(7, 'SC''B''', 'Scientist ''B''', 0, '0000-00-00 00:00:00', 'no'),
(8, 'SC''A''', 'Scientist ''A''', 0, '0000-00-00 00:00:00', 'yes'),
(9, 'TO''A''', 'Technical Officer ''A''', 0, '0000-00-00 00:00:00', 'no'),
(10, 'TO''B''', 'Technical Officer ''B''', 0, '0000-00-00 00:00:00', 'no'),
(11, 'TO''C''', 'Technical Officer ''C''', 0, '0000-00-00 00:00:00', 'yes'),
(12, 'TO''D''', 'Technical Officer ''D''', 0, '0000-00-00 00:00:00', 'no'),
(13, 'TO''E''', 'Technical Officer ''E''', 0, '0000-00-00 00:00:00', 'no'),
(14, 'TO''F''', 'Technical Officer ''F''', 0, '0000-00-00 00:00:00', 'no'),
(15, 'TO''G''', 'Technical Officer ''G''', 0, '0000-00-00 00:00:00', 'no'),
(16, 'TO''H''', 'Technical Officer ''H''', 0, '0000-00-00 00:00:00', 'yes'),
(17, 'STA''A''', 'Sr. Technical Asst. ''A''', 0, '0000-00-00 00:00:00', 'yes'),
(18, 'STA''B''', 'Sr. Technical Asst. ''B''', 0, '0000-00-00 00:00:00', 'no'),
(19, 'STA''C''', 'Sr. Technical Asst. ''C''', 0, '0000-00-00 00:00:00', 'yes'),
(20, 'STA''D''', 'Sr. Technical Asst. ''D''', 0, '0000-00-00 00:00:00', 'yes'),
(21, 'STA''E''', 'Sr. Technical Asst. ''E''', 0, '0000-00-00 00:00:00', 'no'),
(22, 'STA''F''', 'Sr. Technical Asst. ''F''', 0, '0000-00-00 00:00:00', 'yes'),
(23, 'ADMIN''A''', 'Admin Officer ''A''', 0, '0000-00-00 00:00:00', 'yes'),
(24, 'ADMIN''B''', 'Admin Officer ''B''', 0, '0000-00-00 00:00:00', 'no'),
(25, 'ADMIN''C''', 'Admin Officer ''C''', 0, '0000-00-00 00:00:00', 'no');

-- --------------------------------------------------------

--
-- Table structure for table `id_emp`
--

CREATE TABLE IF NOT EXISTS `id_emp` (
  `id` int(6) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(50) NOT NULL,
  `last_name` varchar(80) NOT NULL,
  `gen` varchar(20) NOT NULL,
  `dob` date NOT NULL,
  `mobile_no` varchar(10) NOT NULL,
  `email_id` varchar(100) NOT NULL,
  `cadre_id` tinyint(4) NOT NULL,
  `desig_id` int(5) NOT NULL,
  `internal_desig_id` int(4) NOT NULL,
  `group_id` int(5) NOT NULL,
  `user_type` enum('Permanent','Permanent','Permanent') NOT NULL,
  `telephone_no` varchar(11) NOT NULL,
  `user_name` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` tinyint(2) NOT NULL DEFAULT '1',
  `is_gazetted` enum('yes','no') NOT NULL DEFAULT 'no',
  `is_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `is_deleted` enum('yes','no') NOT NULL DEFAULT 'no',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=26 ;

--
-- Dumping data for table `id_emp`
--

INSERT INTO `id_emp` (`id`, `first_name`, `middle_name`, `last_name`, `gen`, `dob`, `mobile_no`, `email_id`, `cadre_id`, `desig_id`, `internal_desig_id`, `group_id`, `user_type`, `telephone_no`, `user_name`, `password`, `status`, `is_gazetted`, `is_created`, `is_deleted`) VALUES
(1, 'Mamooty', '', 'Mallick', 'Male', '0000-00-00', '9438892037', 'mamooty.mallick1@example.com', 2, 25, 14, 7, 'Permanent', '8311763202', 'mamooty1', '_2LuB2gW6k', 1, 'no', '0000-00-00 00:00:00', 'yes'),
(2, 'Jiya', '', 'Kale', 'Female', '0000-00-00', '8954813935', 'jiya.kale2@test.org', 1, 6, 11, 9, 'Permanent', '3633709238', 'jiya2', '21af42a409a73bdfd15e80f57cb41e67', 1, 'yes', '0000-00-00 00:00:00', 'no'),
(3, 'Biju', '', 'Char', 'Other', '0000-00-00', '9073302081', 'biju.char3@sample.net', 3, 23, 2, 1, 'Permanent', '4697721570', 'biju3', 'upX#R1Lios', 1, 'yes', '0000-00-00 00:00:00', 'yes'),
(4, 'Aayush', '', 'Trivedi', 'Female', '0000-00-00', '8408303851', 'aayush.trivedi4@sample.net', 3, 14, 16, 6, 'Permanent', '8021682048', 'aayush4', '^016XSFdNG', 1, 'no', '0000-00-00 00:00:00', 'yes'),
(5, 'Jhanvi', 'Neysa', 'Zachariah', 'Female', '0000-00-00', '8397005820', 'jhanvi.zachariah5@test.org', 3, 11, 18, 7, 'Permanent', '4084684958', 'jhanvi5', '%82W6jKoaj', 1, 'no', '0000-00-00 00:00:00', 'yes'),
(6, 'Ivana', '', 'Tella', 'Female', '0000-00-00', '7622174139', 'ivana.tella6@test.org', 4, 9, 11, 10, 'Permanent', '3025061170', 'ivana6', 'Nt0Lo#wog@', 1, 'no', '0000-00-00 00:00:00', 'no'),
(7, 'Vaibhav', '', 'Subramanian', 'Female', '0000-00-00', '8091760465', 'vaibhav.subramanian7@sample.net', 5, 5, 3, 3, 'Permanent', '3516803270', 'vaibhav7', '_54wM4Ec6x', 1, 'yes', '0000-00-00 00:00:00', 'no'),
(8, 'Rhea', 'Chirag', 'Sawhney', 'Other', '0000-00-00', '9165541688', 'rhea.sawhney8@sample.net', 3, 7, 13, 1, 'Permanent', '3661012592', 'rhea8', '*@_8HDnDPm', 1, 'no', '0000-00-00 00:00:00', 'yes'),
(9, 'Yuvaan', '', 'Ray', 'Other', '0000-00-00', '7772433585', 'yuvaan.ray9@example.com', 3, 21, 19, 4, 'Permanent', '1098754053', 'yuvaan9', '0sT1kUAd(7', 1, 'no', '0000-00-00 00:00:00', 'no'),
(10, 'Ehsaan', 'Armaan', 'Chhabra', 'Male', '0000-00-00', '7473983020', 'ehsaan.chhabra10@test.org', 2, 4, 4, 9, 'Permanent', '9867576202', 'ehsaan10', '*5Q^^na0vz', 1, 'no', '0000-00-00 00:00:00', 'no'),
(11, 'Fateh', '', 'Sha', 'Other', '0000-00-00', '9785694415', 'fateh.sha11@example.com', 1, 2, 19, 9, 'Permanent', '6551392014', 'fateh11', 'G*6AAApjYl', 1, 'no', '0000-00-00 00:00:00', 'yes'),
(12, 'Himmat', 'Mannat', 'Varty', 'Female', '0000-00-00', '9438564175', 'himmat.varty12@example.com', 3, 18, 20, 1, 'Permanent', '1704097260', 'himmat12', '17V8@Y1b+%', 1, 'yes', '0000-00-00 00:00:00', 'no'),
(13, 'Jivin', 'Nayantara', 'Bal', 'Female', '0000-00-00', '9217033845', 'jivin.bal13@test.org', 1, 15, 5, 8, 'Permanent', '7875502979', 'jivin13', 'r&9xAJwd2h', 1, 'no', '0000-00-00 00:00:00', 'no'),
(14, 'Advik', 'Adah', 'Upadhyay', 'Female', '0000-00-00', '9724497879', 'advik.upadhyay14@sample.net', 4, 24, 15, 7, 'Permanent', '2662396859', 'advik14', '+6jjFJhKMh', 1, 'yes', '0000-00-00 00:00:00', 'no'),
(15, 'Tejas', 'Zoya', 'Dugar', 'Other', '0000-00-00', '8264094942', 'tejas.dugar15@example.com', 5, 12, 16, 1, 'Permanent', '8896878298', 'tejas15', '$0Q_WgWfRu', 1, 'yes', '0000-00-00 00:00:00', 'no'),
(16, 'Rohan', '', 'Sankar', 'Female', '0000-00-00', '8870833474', 'rohan.sankar16@example.com', 4, 10, 4, 4, 'Permanent', '5931753530', 'rohan16', '!dm*TAk$h0', 1, 'no', '0000-00-00 00:00:00', 'yes'),
(17, 'Neysa', '', 'Vohra', 'Female', '0000-00-00', '9547780378', 'neysa.vohra17@sample.net', 3, 19, 14, 10, 'Permanent', '7510867717', 'neysa17', '63!N!x7Y!1', 1, 'no', '0000-00-00 00:00:00', 'yes'),
(18, 'Samar', '', 'Loyal', 'Female', '0000-00-00', '7862867518', 'samar.loyal18@sample.net', 2, 1, 2, 9, 'Permanent', '7038464098', 'samar18', 'tl9yUeLZ)^', 1, 'yes', '0000-00-00 00:00:00', 'no'),
(19, 'Vidur', 'Aarush', 'Deshmukh', 'Other', '0000-00-00', '7003170374', 'vidur.deshmukh19@sample.net', 2, 17, 19, 6, 'Permanent', '1315549494', 'vidur19', '#8jmNqWjP5', 1, 'no', '0000-00-00 00:00:00', 'yes'),
(20, 'Adira', 'Hrishita', 'Doctor', 'Female', '0000-00-00', '9068753987', 'adira.doctor20@sample.net', 3, 16, 6, 2, 'Permanent', '8299078187', 'adira20', '#B0SAit1y3', 1, 'no', '0000-00-00 00:00:00', 'yes'),
(21, 'Ivan', '', 'Sundaram', 'Other', '0000-00-00', '7630501488', 'ivan.sundaram21@example.com', 1, 20, 1, 2, 'Permanent', '1657811406', 'ivan21', 'i%f6wWf^4@', 1, 'yes', '0000-00-00 00:00:00', 'no'),
(22, 'Bhavin', 'Kimaya', 'Buch', 'Male', '0000-00-00', '8117186961', 'bhavin.buch22@test.org', 2, 8, 7, 6, 'Permanent', '9191909596', 'bhavin22', 'B+7W1YuG7%', 1, 'no', '0000-00-00 00:00:00', 'yes'),
(23, 'Ivan', 'Kiaan', 'Tank', 'Male', '0000-00-00', '8084300250', 'ivan.tank23@test.org', 5, 13, 7, 1, 'Permanent', '1145664130', 'ivan23', 'os231V&eX@', 1, 'yes', '0000-00-00 00:00:00', 'yes'),
(24, 'Devansh', '', 'Ahluwalia', 'Female', '0000-00-00', '9220120236', 'devansh.ahluwalia24@test.org', 5, 22, 3, 2, 'Permanent', '7500565660', 'devansh24', 'G(8R8Ckx$y', 1, 'yes', '0000-00-00 00:00:00', 'no'),
(25, 'Anay', '', 'Andra', 'Other', '0000-00-00', '7728455308', 'anay.andra25@example.com', 5, 3, 4, 9, 'Permanent', '1874003325', 'anay25', 'Q2Ra9xRM%!', 1, 'no', '0000-00-00 00:00:00', 'no');

-- --------------------------------------------------------

--
-- Table structure for table `id_group`
--

CREATE TABLE IF NOT EXISTS `id_group` (
  `id` tinyint(4) NOT NULL AUTO_INCREMENT,
  `name` varchar(15) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `ad_id` int(6) NOT NULL,
  `gh_id` int(6) NOT NULL,
  `va1_id` int(6) NOT NULL,
  `va2_id` int(6) NOT NULL,
  `is_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `is_deleted` enum('yes','no') NOT NULL DEFAULT 'no',
  PRIMARY KEY (`id`),
  KEY `ad_id` (`ad_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=26 ;

--
-- Dumping data for table `id_group`
--

INSERT INTO `id_group` (`id`, `name`, `fullname`, `ad_id`, `gh_id`, `va1_id`, `va2_id`, `is_created`, `is_deleted`) VALUES
(1, 'ACD', 'Advanced Computing Division', 101, 201, 301, 401, '0000-00-00 00:00:00', 'yes'),
(2, 'MTD', 'Materials Technology Division', 102, 202, 302, 402, '0000-00-00 00:00:00', 'no'),
(3, 'EMD', 'Electromagnetic Division', 103, 203, 303, 403, '0000-00-00 00:00:00', 'yes'),
(4, 'CSD', 'Communication Systems Division', 104, 204, 304, 404, '0000-00-00 00:00:00', 'yes'),
(5, 'NSD', 'Navigation Systems Division', 105, 205, 305, 405, '0000-00-00 00:00:00', 'yes'),
(6, 'SSD', 'Sensor Systems Division', 106, 206, 306, 406, '0000-00-00 00:00:00', 'no'),
(7, 'PSD', 'Power Systems Division', 107, 207, 307, 407, '0000-00-00 00:00:00', 'no'),
(8, 'ESD', 'Embedded Systems Division', 108, 208, 308, 408, '0000-00-00 00:00:00', 'yes'),
(9, 'HWD', 'High Voltage Division', 109, 209, 309, 409, '0000-00-00 00:00:00', 'no'),
(10, 'CND', 'Control and Navigation Division', 110, 210, 310, 410, '0000-00-00 00:00:00', 'no'),
(11, 'WTD', 'Weapon Technology Division', 111, 211, 311, 411, '0000-00-00 00:00:00', 'yes'),
(12, 'LSD', 'Laser Systems Division', 112, 212, 312, 412, '0000-00-00 00:00:00', 'no'),
(13, 'OPD', 'Optics Division', 113, 213, 313, 413, '0000-00-00 00:00:00', 'no'),
(14, 'THD', 'Thermal Division', 114, 214, 314, 414, '0000-00-00 00:00:00', 'no'),
(15, 'SMD', 'Structural Mechanics Division', 115, 215, 315, 415, '0000-00-00 00:00:00', 'no'),
(16, 'FLD', 'Flight Lab Division', 116, 216, 316, 416, '0000-00-00 00:00:00', 'yes'),
(17, 'ARD', 'Aero Research Division', 117, 217, 317, 417, '0000-00-00 00:00:00', 'yes'),
(18, 'CMD', 'Composite Materials Division', 118, 218, 318, 418, '0000-00-00 00:00:00', 'no'),
(19, 'PRD', 'Propulsion Research Division', 119, 219, 319, 419, '0000-00-00 00:00:00', 'yes'),
(20, 'VSD', 'Vibration Systems Division', 120, 220, 320, 420, '0000-00-00 00:00:00', 'yes'),
(21, 'MND', 'Microelectronics and Nanotech Division', 121, 221, 321, 421, '0000-00-00 00:00:00', 'no'),
(22, 'IQD', 'Image & Quantum Division', 122, 222, 322, 422, '0000-00-00 00:00:00', 'yes'),
(23, 'RAD', 'Radiation Applications Division', 123, 223, 323, 423, '0000-00-00 00:00:00', 'yes'),
(24, 'TRD', 'Testing & Reliability Division', 124, 224, 324, 424, '0000-00-00 00:00:00', 'no'),
(25, 'CRD', 'Cyber Research Division', 125, 225, 325, 425, '0000-00-00 00:00:00', 'no');

-- --------------------------------------------------------

--
-- Table structure for table `id_internaldesig`
--

CREATE TABLE IF NOT EXISTS `id_internaldesig` (
  `id` int(11) NOT NULL,
  `shortname` varchar(100) DEFAULT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `is_created` varchar(50) DEFAULT NULL,
  `is_deleted` varchar(10) NOT NULL DEFAULT 'no',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `id_internaldesig`
--

INSERT INTO `id_internaldesig` (`id`, `shortname`, `fullname`, `is_created`, `is_deleted`) VALUES
(201, 'sofeng', 'Software Engineer', 'yes', 'no'),
(202, 'neteng', 'Network Engineer', 'yes', 'no'),
(203, 'ithweng', 'IT Hardware Engineer', 'no', 'no'),
(204, 'teleng', 'Telecom Engineer', 'yes', 'no'),
(205, 'sofadm', 'Software Admin', 'no', 'no'),
(206, 'netadm', 'Network Admin', 'yes', 'no'),
(207, 'teladm', 'Telecom Admin', 'yes', 'no'),
(208, 'ithwadm', 'IT Hardware Admin', 'yes', 'no'),
(209, 'supadm', 'Super Admin', 'no', 'no');


-- Users table (for login in demand system)

CREATE TABLE IF NOT EXISTS user (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','adigh','it') NOT NULL
);

-- Demands table
CREATE TABLE IF NOT EXISTS demands (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50),
  group_name VARCHAR(50),
  designation VARCHAR(50),
  serial_no VARCHAR(50),
  demand_type VARCHAR(100),
  description TEXT,
  status ENUM('pending','approved','rejected','ip_assigned') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Approval logs
CREATE TABLE IF NOT EXISTS approvals (
  id INT AUTO_INCREMENT PRIMARY KEY,
  demand_id INT,
  approved_by VARCHAR(50),
  action ENUM('approved','rejected') NOT NULL,
  action_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (demand_id) REFERENCES demands(id)
);

-- IT Assignments
CREATE TABLE IF NOT EXISTS it_assignments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  demand_id INT,
  ip_address VARCHAR(50),
  allowatch ENUM('yes','no'),
  remarks TEXT,
  dprot_no VARCHAR(50),
  assigned_by VARCHAR(50),
  assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (demand_id) REFERENCES demands(id)
);


/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;