-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 22, 2023 at 09:34 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ipt_webproject1`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `A_ID` varchar(10) NOT NULL,
  `Full_name` varchar(150) NOT NULL,
  `Phone_no` int(15) NOT NULL,
  `Email` varchar(150) NOT NULL,
  `pasword_` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`A_ID`, `Full_name`, `Phone_no`, `Email`, `pasword_`) VALUES
('A25-0001', 'Kulwa Boniphace', 759119541, 'kulwaboniphace21@gmail.com', 'Kulwa-08608');

-- --------------------------------------------------------

--
-- Table structure for table `book`
--

CREATE TABLE `book` (
  `Edition_` varchar(40) NOT NULL,
  `Publisher` varchar(40) NOT NULL,
  `Author` varchar(30) NOT NULL,
  `Title` varchar(40) NOT NULL,
  `Shelf_no` int(40) DEFAULT NULL,
  `Category_name` varchar(25) NOT NULL,
  `Quantity` int(30) NOT NULL,
  `L_ID` varchar(20) DEFAULT NULL,
  `Borrow_ID` varchar(10) DEFAULT NULL,
  `book_details` varchar(250) NOT NULL,
  `ISBN` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book`
--

INSERT INTO `book` (`Edition_`, `Publisher`, `Author`, `Title`, `Shelf_no`, `Category_name`, `Quantity`, `L_ID`, `Borrow_ID`, `book_details`, `ISBN`) VALUES
('6th Edition ', 'Seif ', 'James King ', 'PHYSIOLOGY ', 4, 'NS120', 32, 'L23-0001', '1', 'The book introduces all the essential anatomy and physiology information in a carefully structured way, helping students to steadily build their knowledge and successfully apply it to nursing practice.', '3/385/50421-0'),
('1st Edition', 'Victor.pk', 'EMMY DICKSON', 'BASIC ECONOMICS', 4, 'PHS126', 80, 'L23-1234', '1', 'Basic economics is all about economy', '0-385-50420-99'),
('', 'JK Henry', 'SEIMS', 'CP123', 7, 'NS115, HIS, IDIT', 20, 'L23-1234', NULL, 'All essential needs for cp 123 are found in that book, it is written in simple English language', '0-385-50420-12'),
('', 'JK Henry', 'SEIMS', 'CP123', 4, 'NS115, HIS, IDIT', 20, 'L23-1234', NULL, 'All essential needs for cp 123 are found in that book, it is written in simple English language', '0-385-50420-199');

-- --------------------------------------------------------

--
-- Table structure for table `borrow`
--

CREATE TABLE `borrow` (
  `Borrow_ID` varchar(10) NOT NULL,
  `Date_borrowed` int(15) NOT NULL,
  `Due_date` int(15) DEFAULT NULL,
  `L_ID` varchar(20) DEFAULT NULL,
  `Student_ID` varchar(12) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrow`
--

INSERT INTO `borrow` (`Borrow_ID`, `Date_borrowed`, `Due_date`, `L_ID`, `Student_ID`) VALUES
('1', 23, 24, 'L23-1234', 'T23-07-11111');

-- --------------------------------------------------------

--
-- Table structure for table `borrowrecord`
--

CREATE TABLE `borrowrecord` (
  `borrow_id` int(11) NOT NULL,
  `Student_ID` varchar(12) DEFAULT NULL,
  `ISBn` varchar(30) DEFAULT NULL,
  `borroweddate` date DEFAULT NULL,
  `returndate` datetime DEFAULT NULL,
  `actualreturned` datetime DEFAULT NULL,
  `borrowedtime` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrowrecord`
--

INSERT INTO `borrowrecord` (`borrow_id`, `Student_ID`, `ISBn`, `borroweddate`, `returndate`, `actualreturned`, `borrowedtime`) VALUES
(11, 'T23-07-12338', '3/385/50421-0', '2023-09-15', '2023-09-29 00:00:00', NULL, '2023-09-14 21:53:57');

--
-- Triggers `borrowrecord`
--
DELIMITER $$
CREATE TRIGGER `CalculateReturnDate` BEFORE INSERT ON `borrowrecord` FOR EACH ROW BEGIN
    SET NEW.returndate = DATE_ADD(NEW.borroweddate, INTERVAL 14 DAY);
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `category_name` varchar(20) NOT NULL,
  `details` varchar(250) NOT NULL,
  `L_ID` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kurudisha`
--

CREATE TABLE `kurudisha` (
  `Date_returned` int(30) NOT NULL,
  `Fine` varchar(10) DEFAULT NULL,
  `L_ID` varchar(20) DEFAULT NULL,
  `Student_ID` varchar(12) DEFAULT NULL,
  `ISBN` int(20) DEFAULT NULL,
  `Borrow_ID` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `librarian`
--

CREATE TABLE `librarian` (
  `First_name` varchar(20) NOT NULL,
  `Last_name` varchar(20) NOT NULL,
  `L_ID` varchar(20) NOT NULL,
  `Password_` varchar(12) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` int(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `librarian`
--

INSERT INTO `librarian` (`First_name`, `Last_name`, `L_ID`, `Password_`, `email`, `phone`) VALUES
('Rachel', 'Mussa', 'L23-0001', 'Mussa', 'mussa123@gmail.com', 0),
('Mary', 'Mlowe', 'L23-0002', '12345', 'mary23@gmail.com', 734567498),
('Maria', 'machely', 'L23-1234', '1234', 'mary2002@gmail.com', 756738967),
('Reagun', 'MWAKILEMA', 'L23-3333', 'MWAKILEMA', 'mwakilema123@gmail.com', 645678798);

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `Student_ID` varchar(12) DEFAULT NULL,
  `L_ID` varchar(20) DEFAULT NULL,
  `Password_` varchar(12) DEFAULT NULL,
  `Pasword_` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `not_ID` int(30) NOT NULL,
  `L_ID` varchar(20) DEFAULT NULL,
  `Student_ID` varchar(12) DEFAULT NULL,
  `Fine` varchar(10) DEFAULT NULL,
  `Message` varchar(200) DEFAULT NULL,
  `date_` date NOT NULL DEFAULT current_timestamp(),
  `time_` time NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`not_ID`, `L_ID`, `Student_ID`, `Fine`, `Message`, `date_`, `time_`) VALUES
(3, 'L23-0002', 'T23-07-12338', 'null', 'please visit librarian at 10:00am', '2023-09-13', '11:49:35'),
(4, 'L23-0002', 'T23-07-11111', 'Tsh.5000/=', 'please visit librarian at 10:00am today', '2023-09-13', '11:51:00'),
(6, 'L23-0002', 'T23-07-11112', 'null', 'Dont share your password and idnumber.', '2023-09-13', '11:52:27'),
(9, 'L23-1234', 'T23-07-12338', 'null', 'Dont share your password and id number to anybody.', '2023-09-14', '12:37:10');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `Student_ID` varchar(12) NOT NULL,
  `First_name` varchar(15) NOT NULL,
  `Middle_name` varchar(15) NOT NULL,
  `Last_name` varchar(15) NOT NULL,
  `Gender` varchar(6) NOT NULL,
  `Email` varchar(30) NOT NULL,
  `Pasword_` varchar(10) NOT NULL,
  `Year_of_study` int(1) NOT NULL,
  `Course_name` varchar(10) NOT NULL,
  `Student_phone` int(10) NOT NULL,
  `L_ID` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`Student_ID`, `First_name`, `Middle_name`, `Last_name`, `Gender`, `Email`, `Pasword_`, `Year_of_study`, `Course_name`, `Student_phone`, `L_ID`) VALUES
('T23-07-11111', 'victor', 'Hance', 'Conqueror', 'Male', 'victor12@gmail.com', 'Conqueror', 2, 'Bsc.IDIT', 712546787, NULL),
('T23-07-11112', 'Jackson', 'Velerian', 'MBILINYI', 'Male', 'mbilinyi12@gmail.com', 'MBILINYI', 1, 'Bsc.HIS', 645678598, NULL),
('T23-07-12338', 'Amina', 'Abdala', 'Mwalongo', 'Female', 'mwalongo@gmail.com', '12345', 1, 'Bsc.CNISE', 712675467, NULL),
('T23-07-12345', 'Amani', 'Juma', 'Mwansasu', 'Male', 'Amani123@gmail.com', 'AMANI', 1, 'Bsc.TE', 654321567, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`A_ID`),
  ADD UNIQUE KEY `pasword_` (`pasword_`);

--
-- Indexes for table `book`
--
ALTER TABLE `book`
  ADD KEY `L_ID` (`L_ID`);

--
-- Indexes for table `borrow`
--
ALTER TABLE `borrow`
  ADD PRIMARY KEY (`Borrow_ID`),
  ADD KEY `L_ID` (`L_ID`),
  ADD KEY `Student_ID` (`Student_ID`);

--
-- Indexes for table `borrowrecord`
--
ALTER TABLE `borrowrecord`
  ADD PRIMARY KEY (`borrow_id`),
  ADD UNIQUE KEY `ISBn` (`ISBn`),
  ADD KEY `Student_ID` (`Student_ID`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD KEY `L_ID` (`L_ID`);

--
-- Indexes for table `kurudisha`
--
ALTER TABLE `kurudisha`
  ADD KEY `L_ID` (`L_ID`),
  ADD KEY `Student_ID` (`Student_ID`),
  ADD KEY `ISBN` (`ISBN`),
  ADD KEY `Borrow_ID` (`Borrow_ID`);

--
-- Indexes for table `librarian`
--
ALTER TABLE `librarian`
  ADD PRIMARY KEY (`L_ID`),
  ADD UNIQUE KEY `Password_` (`Password_`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD KEY `Student_ID` (`Student_ID`),
  ADD KEY `L_ID` (`L_ID`),
  ADD KEY `Password_` (`Password_`),
  ADD KEY `Pasword_` (`Pasword_`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`not_ID`),
  ADD KEY `L_ID` (`L_ID`),
  ADD KEY `Student_ID` (`Student_ID`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`Student_ID`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD UNIQUE KEY `Pasword_` (`Pasword_`),
  ADD UNIQUE KEY `Student_phone` (`Student_phone`),
  ADD UNIQUE KEY `Pasword__2` (`Pasword_`),
  ADD UNIQUE KEY `Student_phone_2` (`Student_phone`),
  ADD UNIQUE KEY `Student_phone_4` (`Student_phone`),
  ADD KEY `L_ID` (`L_ID`),
  ADD KEY `Pasword__3` (`Pasword_`),
  ADD KEY `Student_phone_3` (`Student_phone`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `borrowrecord`
--
ALTER TABLE `borrowrecord`
  MODIFY `borrow_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `not_ID` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
