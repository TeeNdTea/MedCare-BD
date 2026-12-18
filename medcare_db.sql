-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2026 at 06:29 PM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `medcare_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `address`
--

CREATE TABLE `address` (
  `Addr_ID` int(11) NOT NULL,
  `Del_Agent_ID` int(11) NOT NULL,
  `Address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `address`
--

INSERT INTO `address` (`Addr_ID`, `Del_Agent_ID`, `Address`) VALUES
(1, 1, 'Banani, Dhaka'),
(2, 1, 'Mohakhali, Dhaka');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `Ad_ID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Email` varchar(120) NOT NULL,
  `Password_Hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`Ad_ID`, `Name`, `Email`, `Password_Hash`) VALUES
(1, 'Tanvir Ahmed', 'admin@medcarebd.ac.bd', '$2y$12$YEN/KJKZgdKB6xjdJMO5..6Xn17vJ/j9Oh0rJUduJvDAtLGJblb6O');

-- --------------------------------------------------------

--
-- Table structure for table `batch`
--

CREATE TABLE `batch` (
  `Med_ID` int(11) NOT NULL,
  `Batch_NO` varchar(50) NOT NULL,
  `MGF` date NOT NULL,
  `EXP` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `batch`
--

INSERT INTO `batch` (`Med_ID`, `Batch_NO`, `MGF`, `EXP`) VALUES
(1, 'B-101', '2026-01-10', '2027-06-30'),
(2, 'S-202', '2026-02-15', '2027-01-20'),
(3, 'A-301', '2026-03-01', '2027-09-30'),
(4, 'F-402', '2026-04-10', '2027-05-15'),
(5, 'M-503', '2026-01-20', '2027-01-25'),
(6, 'SG-604', '2026-02-01', '2027-08-20'),
(7, 'CP-705', '2024-01-01', '2025-12-31'),
(8, 'MX-806', '2026-05-05', '2027-11-10'),
(9, 'TF-907', '2026-03-12', '2027-04-30'),
(10, 'AL-108', '2026-06-01', '2028-01-01'),
(12, 'SK-10', '2026-12-18', '2027-12-17');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `Book_ID` int(11) NOT NULL,
  `P_ID` int(11) NOT NULL,
  `Sup_ID` int(11) NOT NULL,
  `Quantity` int(11) DEFAULT 0,
  `Restock_Date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`Book_ID`, `P_ID`, `Sup_ID`, `Quantity`, `Restock_Date`) VALUES
(1, 3, 1, 100, '2026-12-18');

-- --------------------------------------------------------

--
-- Table structure for table `complain`
--

CREATE TABLE `complain` (
  `C_ID` int(11) NOT NULL,
  `Cus_ID` int(11) NOT NULL,
  `Ad_ID` int(11) DEFAULT NULL,
  `Issue` text NOT NULL,
  `Status` varchar(30) DEFAULT 'Open'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complain`
--

INSERT INTO `complain` (`C_ID`, `Cus_ID`, `Ad_ID`, `Issue`, `Status`) VALUES
(1, 2, 1, 'late delivery', 'Resolved');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `Cus_ID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Email` varchar(120) NOT NULL,
  `Phone` varchar(20) NOT NULL,
  `Password_Hash` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`Cus_ID`, `Name`, `Email`, `Phone`, `Password_Hash`) VALUES
(1, 'Farah Rahman', 'farah@gmail.com', '01711000000', '$2y$12$YEN/KJKZgdKB6xjdJMO5..6Xn17vJ/j9Oh0rJUduJvDAtLGJblb6O'),
(2, 'Reeta Alam', 'reetaalam@gmail.com', '01711122267', '$2y$12$fhtL6xnwJ8pjMVMHYIiDxONDJ/m13VL2GwQ391oWHk5ODMjzFH/0e');

-- --------------------------------------------------------

--
-- Table structure for table `delivers`
--

CREATE TABLE `delivers` (
  `Del_ID` int(11) NOT NULL,
  `Agent_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `delivers`
--

INSERT INTO `delivers` (`Del_ID`, `Agent_ID`) VALUES
(1, 1),
(2, 1),
(2, 2),
(3, 2);

-- --------------------------------------------------------

--
-- Table structure for table `delivery`
--

CREATE TABLE `delivery` (
  `Del_ID` int(11) NOT NULL,
  `Qnty` int(11) NOT NULL,
  `Phone` varchar(20) NOT NULL,
  `Address` varchar(255) NOT NULL,
  `Order_Date` datetime DEFAULT current_timestamp(),
  `Status` varchar(40) DEFAULT 'Pending',
  `Ad_ID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `delivery`
--

INSERT INTO `delivery` (`Del_ID`, `Qnty`, `Phone`, `Address`, `Order_Date`, `Status`, `Ad_ID`) VALUES
(1, 4, '01711122267', 'uttara', '2026-12-18 22:12:23', 'Delivered', 1),
(2, 20, '01711122267', 'uttara', '2026-12-18 22:13:07', 'Delivered', 1),
(3, 1, '01711122267', 'uttara', '2026-12-18 22:45:08', 'Delivered', 1);

-- --------------------------------------------------------

--
-- Table structure for table `delivery_agent`
--

CREATE TABLE `delivery_agent` (
  `Agent_ID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Email` varchar(120) NOT NULL,
  `Phone` varchar(20) NOT NULL,
  `Password_Hash` varchar(255) NOT NULL,
  `Ad_ID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `delivery_agent`
--

INSERT INTO `delivery_agent` (`Agent_ID`, `Name`, `Email`, `Phone`, `Password_Hash`, `Ad_ID`) VALUES
(1, 'Rahim Ullah', 'rahim@gmail.com', '01811000000', '$2y$12$YEN/KJKZgdKB6xjdJMO5..6Xn17vJ/j9Oh0rJUduJvDAtLGJblb6O', 1),
(2, 'Kibria Khan', 'kibria90@gmail.com', '01411122267', '$2y$12$tkPTVCKjA31gTIlxKim.euJyTKLMyyaTjlX2/axAxddpWAtSk9P/W', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `medicine`
--

CREATE TABLE `medicine` (
  `Med_ID` int(11) NOT NULL,
  `Brand` varchar(100) NOT NULL,
  `Gen_name` varchar(100) NOT NULL,
  `Form` varchar(50) NOT NULL,
  `Manufac_name` varchar(100) NOT NULL,
  `Manufac_country` varchar(60) NOT NULL,
  `Qnt` int(11) NOT NULL DEFAULT 0,
  `Unit_price` decimal(10,2) NOT NULL,
  `P_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medicine`
--

INSERT INTO `medicine` (`Med_ID`, `Brand`, `Gen_name`, `Form`, `Manufac_name`, `Manufac_country`, `Qnt`, `Unit_price`, `P_ID`) VALUES
(1, 'Napa Extend', 'Paracetamol', 'Tablet', 'Beximco', 'Bangladesh', 119, 2.50, 1),
(2, 'Seclo 20', 'Omeprazole', 'Capsule', 'Square', 'Bangladesh', 76, 6.00, 1),
(3, 'Ace Plus', 'Paracetamol + Caffeine', 'Tablet', 'Square', 'Bangladesh', 200, 3.00, 1),
(4, 'Fexo 120', 'Fexofenadine', 'Tablet', 'Square', 'Bangladesh', 60, 8.50, 1),
(5, 'Monas 10', 'Montelukast', 'Tablet', 'ACME', 'Bangladesh', 25, 16.00, 1),
(6, 'Sergel 20', 'Esomeprazole', 'Capsule', 'Healthcare', 'Bangladesh', 150, 7.00, 1),
(7, 'Ciprocin 500', 'Ciprofloxacin', 'Tablet', 'Square', 'Bangladesh', 30, 15.00, 1),
(8, 'Maxpro 20', 'Esomeprazole', 'Capsule', 'Renata', 'Bangladesh', 90, 7.50, 1),
(9, 'Tofen', 'Ketotifen', 'Syrup', 'Beximco', 'Bangladesh', 25, 65.00, 1),
(10, 'Entacid Plus', 'Esomeprazole', 'Syrup', 'Square', 'Bangladesh', 25, 65.00, 1),
(11, 'Alatrol 10', 'Cetirizine', 'Tablet', 'Square', 'Bangladesh', 110, 3.00, 1),
(12, 'Sergel 20', 'Esomeprazole', 'Syrup', 'ACME', 'Bangladesh', 90, 12.00, 2);

-- --------------------------------------------------------

--
-- Table structure for table `pharmacy`
--

CREATE TABLE `pharmacy` (
  `P_ID` int(11) NOT NULL,
  `Name` varchar(120) NOT NULL,
  `Email` varchar(120) NOT NULL,
  `Password_Hash` varchar(255) NOT NULL,
  `Ad_ID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pharmacy`
--

INSERT INTO `pharmacy` (`P_ID`, `Name`, `Email`, `Password_Hash`, `Ad_ID`) VALUES
(1, 'Lazz Pharma Gulshan', 'lazz@gmail.com', '$2y$12$YEN/KJKZgdKB6xjdJMO5..6Xn17vJ/j9Oh0rJUduJvDAtLGJblb6O', 1),
(2, 'Rafi Pharma', 'rafigulshan@gmail.com', '$2y$12$97CRU4dmbE71.oKHMeFyLu8e/Qj3YDKMu9YjOU2X.tYVfnVjANZym', 1),
(3, 'Tamanna Pharmaceuticals', 'tamanna12@gmail.com', '$2y$12$sbTGRMono/aZZGpVWOZqm.df23ltxRIjibx1h8tKda/O0wuZTCOuO', 1);

-- --------------------------------------------------------

--
-- Table structure for table `purchase`
--

CREATE TABLE `purchase` (
  `Purchase_ID` int(11) NOT NULL,
  `Cus_ID` int(11) NOT NULL,
  `Med_ID` int(11) NOT NULL,
  `Del_ID` int(11) NOT NULL,
  `Stock_Update` int(11) NOT NULL,
  `Time_Slot` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchase`
--

INSERT INTO `purchase` (`Purchase_ID`, `Cus_ID`, `Med_ID`, `Del_ID`, `Stock_Update`, `Time_Slot`) VALUES
(1, 2, 2, 1, 76, 'Morning (9AM-12PM)'),
(2, 2, 5, 2, 25, 'Evening (6PM-9PM)'),
(3, 2, 1, 3, 119, 'Morning (9AM-12PM)');

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `Reg_ID` int(11) NOT NULL,
  `Cus_ID` int(11) NOT NULL,
  `P_ID` int(11) NOT NULL,
  `Ad_ID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`Reg_ID`, `Cus_ID`, `P_ID`, `Ad_ID`) VALUES
(1, 2, 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `Rev_ID` int(11) NOT NULL,
  `Cus_ID` int(11) NOT NULL,
  `Rating` int(11) NOT NULL CHECK (`Rating` between 1 and 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`Rev_ID`, `Cus_ID`, `Rating`) VALUES
(1, 2, 2);

-- --------------------------------------------------------

--
-- Table structure for table `reward`
--

CREATE TABLE `reward` (
  `Reward_ID` int(11) NOT NULL,
  `Reward_Category` varchar(50) NOT NULL,
  `Cus_ID` int(11) NOT NULL,
  `Ad_ID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reward`
--

INSERT INTO `reward` (`Reward_ID`, `Reward_Category`, `Cus_ID`, `Ad_ID`) VALUES
(1, 'Bronze', 2, 1),
(2, 'Gold', 2, 1),
(3, 'Bronze', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `reward_point`
--

CREATE TABLE `reward_point` (
  `Category` varchar(50) NOT NULL,
  `Amount` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reward_point`
--

INSERT INTO `reward_point` (`Category`, `Amount`) VALUES
('Bronze', 50),
('Gold', 300),
('Silver', 150);

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `Sup_ID` int(11) NOT NULL,
  `Name` varchar(120) NOT NULL,
  `Phone` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`Sup_ID`, `Name`, `Phone`) VALUES
(1, 'Square Pharmaceuticals Dist.', '01911223344'),
(2, 'Beximco Med Supply', '01922334455');

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_available_medicines`
-- (See below for the actual view)
--
CREATE TABLE `v_available_medicines` (
`Med_ID` int(11)
,`Brand` varchar(100)
,`Gen_name` varchar(100)
,`Form` varchar(50)
,`Manufac_name` varchar(100)
,`Manufac_country` varchar(60)
,`Qnt` int(11)
,`Unit_price` decimal(10,2)
,`P_ID` int(11)
,`Pharmacy_Name` varchar(120)
,`Earliest_Expiry` date
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_order_totals`
-- (See below for the actual view)
--
CREATE TABLE `v_order_totals` (
`Purchase_ID` int(11)
,`Cus_ID` int(11)
,`Customer_Name` varchar(100)
,`Brand` varchar(100)
,`Del_ID` int(11)
,`Qnty` int(11)
,`Unit_price` decimal(10,2)
,`Total_Payment` decimal(20,2)
,`Time_Slot` varchar(50)
,`Address` varchar(255)
,`Phone` varchar(20)
,`Status` varchar(40)
,`Order_Date` datetime
,`P_ID` int(11)
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `address`
--
ALTER TABLE `address`
  ADD PRIMARY KEY (`Addr_ID`),
  ADD KEY `Del_Agent_ID` (`Del_Agent_ID`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`Ad_ID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `batch`
--
ALTER TABLE `batch`
  ADD PRIMARY KEY (`Med_ID`,`Batch_NO`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`Book_ID`),
  ADD KEY `P_ID` (`P_ID`),
  ADD KEY `Sup_ID` (`Sup_ID`);

--
-- Indexes for table `complain`
--
ALTER TABLE `complain`
  ADD PRIMARY KEY (`C_ID`),
  ADD KEY `Cus_ID` (`Cus_ID`),
  ADD KEY `Ad_ID` (`Ad_ID`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`Cus_ID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `delivers`
--
ALTER TABLE `delivers`
  ADD PRIMARY KEY (`Del_ID`,`Agent_ID`),
  ADD KEY `Agent_ID` (`Agent_ID`);

--
-- Indexes for table `delivery`
--
ALTER TABLE `delivery`
  ADD PRIMARY KEY (`Del_ID`),
  ADD KEY `Ad_ID` (`Ad_ID`);

--
-- Indexes for table `delivery_agent`
--
ALTER TABLE `delivery_agent`
  ADD PRIMARY KEY (`Agent_ID`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD KEY `Ad_ID` (`Ad_ID`);

--
-- Indexes for table `medicine`
--
ALTER TABLE `medicine`
  ADD PRIMARY KEY (`Med_ID`),
  ADD KEY `P_ID` (`P_ID`);

--
-- Indexes for table `pharmacy`
--
ALTER TABLE `pharmacy`
  ADD PRIMARY KEY (`P_ID`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD KEY `Ad_ID` (`Ad_ID`);

--
-- Indexes for table `purchase`
--
ALTER TABLE `purchase`
  ADD PRIMARY KEY (`Purchase_ID`),
  ADD KEY `Cus_ID` (`Cus_ID`),
  ADD KEY `Med_ID` (`Med_ID`),
  ADD KEY `Del_ID` (`Del_ID`);

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`Reg_ID`),
  ADD KEY `Cus_ID` (`Cus_ID`),
  ADD KEY `P_ID` (`P_ID`),
  ADD KEY `Ad_ID` (`Ad_ID`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`Rev_ID`),
  ADD KEY `Cus_ID` (`Cus_ID`);

--
-- Indexes for table `reward`
--
ALTER TABLE `reward`
  ADD PRIMARY KEY (`Reward_ID`),
  ADD KEY `Reward_Category` (`Reward_Category`),
  ADD KEY `Cus_ID` (`Cus_ID`),
  ADD KEY `Ad_ID` (`Ad_ID`);

--
-- Indexes for table `reward_point`
--
ALTER TABLE `reward_point`
  ADD PRIMARY KEY (`Category`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`Sup_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `address`
--
ALTER TABLE `address`
  MODIFY `Addr_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `Ad_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `Book_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `complain`
--
ALTER TABLE `complain`
  MODIFY `C_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `Cus_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `delivery`
--
ALTER TABLE `delivery`
  MODIFY `Del_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `delivery_agent`
--
ALTER TABLE `delivery_agent`
  MODIFY `Agent_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `medicine`
--
ALTER TABLE `medicine`
  MODIFY `Med_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `pharmacy`
--
ALTER TABLE `pharmacy`
  MODIFY `P_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `purchase`
--
ALTER TABLE `purchase`
  MODIFY `Purchase_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `register`
--
ALTER TABLE `register`
  MODIFY `Reg_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `Rev_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `reward`
--
ALTER TABLE `reward`
  MODIFY `Reward_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `Sup_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

-- --------------------------------------------------------

--
-- Structure for view `v_available_medicines`
--
DROP TABLE IF EXISTS `v_available_medicines`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_available_medicines`  AS SELECT `m`.`Med_ID` AS `Med_ID`, `m`.`Brand` AS `Brand`, `m`.`Gen_name` AS `Gen_name`, `m`.`Form` AS `Form`, `m`.`Manufac_name` AS `Manufac_name`, `m`.`Manufac_country` AS `Manufac_country`, `m`.`Qnt` AS `Qnt`, `m`.`Unit_price` AS `Unit_price`, `m`.`P_ID` AS `P_ID`, `p`.`Name` AS `Pharmacy_Name`, min(`b`.`EXP`) AS `Earliest_Expiry` FROM ((`medicine` `m` join `pharmacy` `p` on(`m`.`P_ID` = `p`.`P_ID`)) join `batch` `b` on(`m`.`Med_ID` = `b`.`Med_ID`)) WHERE `m`.`Qnt` > 0 AND `b`.`EXP` >= curdate() AND `p`.`Ad_ID` is not null GROUP BY `m`.`Med_ID` ;

-- --------------------------------------------------------

--
-- Structure for view `v_order_totals`
--
DROP TABLE IF EXISTS `v_order_totals`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_order_totals`  AS SELECT `pu`.`Purchase_ID` AS `Purchase_ID`, `pu`.`Cus_ID` AS `Cus_ID`, `c`.`Name` AS `Customer_Name`, `m`.`Brand` AS `Brand`, `d`.`Del_ID` AS `Del_ID`, `d`.`Qnty` AS `Qnty`, `m`.`Unit_price` AS `Unit_price`, `d`.`Qnty`* `m`.`Unit_price` AS `Total_Payment`, `pu`.`Time_Slot` AS `Time_Slot`, `d`.`Address` AS `Address`, `d`.`Phone` AS `Phone`, `d`.`Status` AS `Status`, `d`.`Order_Date` AS `Order_Date`, `m`.`P_ID` AS `P_ID` FROM (((`purchase` `pu` join `customer` `c` on(`pu`.`Cus_ID` = `c`.`Cus_ID`)) join `medicine` `m` on(`pu`.`Med_ID` = `m`.`Med_ID`)) join `delivery` `d` on(`pu`.`Del_ID` = `d`.`Del_ID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `address`
--
ALTER TABLE `address`
  ADD CONSTRAINT `address_ibfk_1` FOREIGN KEY (`Del_Agent_ID`) REFERENCES `delivery_agent` (`Agent_ID`) ON DELETE CASCADE;

--
-- Constraints for table `batch`
--
ALTER TABLE `batch`
  ADD CONSTRAINT `batch_ibfk_1` FOREIGN KEY (`Med_ID`) REFERENCES `medicine` (`Med_ID`) ON DELETE CASCADE;

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`P_ID`) REFERENCES `pharmacy` (`P_ID`) ON DELETE CASCADE,
  ADD CONSTRAINT `books_ibfk_2` FOREIGN KEY (`Sup_ID`) REFERENCES `supplier` (`Sup_ID`) ON DELETE CASCADE;

--
-- Constraints for table `complain`
--
ALTER TABLE `complain`
  ADD CONSTRAINT `complain_ibfk_1` FOREIGN KEY (`Cus_ID`) REFERENCES `customer` (`Cus_ID`) ON DELETE CASCADE,
  ADD CONSTRAINT `complain_ibfk_2` FOREIGN KEY (`Ad_ID`) REFERENCES `admin` (`Ad_ID`) ON DELETE SET NULL;

--
-- Constraints for table `delivers`
--
ALTER TABLE `delivers`
  ADD CONSTRAINT `delivers_ibfk_1` FOREIGN KEY (`Del_ID`) REFERENCES `delivery` (`Del_ID`) ON DELETE CASCADE,
  ADD CONSTRAINT `delivers_ibfk_2` FOREIGN KEY (`Agent_ID`) REFERENCES `delivery_agent` (`Agent_ID`) ON DELETE CASCADE;

--
-- Constraints for table `delivery`
--
ALTER TABLE `delivery`
  ADD CONSTRAINT `delivery_ibfk_1` FOREIGN KEY (`Ad_ID`) REFERENCES `admin` (`Ad_ID`) ON DELETE SET NULL;

--
-- Constraints for table `delivery_agent`
--
ALTER TABLE `delivery_agent`
  ADD CONSTRAINT `delivery_agent_ibfk_1` FOREIGN KEY (`Ad_ID`) REFERENCES `admin` (`Ad_ID`) ON DELETE SET NULL;

--
-- Constraints for table `medicine`
--
ALTER TABLE `medicine`
  ADD CONSTRAINT `medicine_ibfk_1` FOREIGN KEY (`P_ID`) REFERENCES `pharmacy` (`P_ID`) ON DELETE CASCADE;

--
-- Constraints for table `pharmacy`
--
ALTER TABLE `pharmacy`
  ADD CONSTRAINT `pharmacy_ibfk_1` FOREIGN KEY (`Ad_ID`) REFERENCES `admin` (`Ad_ID`) ON DELETE SET NULL;

--
-- Constraints for table `purchase`
--
ALTER TABLE `purchase`
  ADD CONSTRAINT `purchase_ibfk_1` FOREIGN KEY (`Cus_ID`) REFERENCES `customer` (`Cus_ID`) ON DELETE CASCADE,
  ADD CONSTRAINT `purchase_ibfk_2` FOREIGN KEY (`Med_ID`) REFERENCES `medicine` (`Med_ID`) ON DELETE CASCADE,
  ADD CONSTRAINT `purchase_ibfk_3` FOREIGN KEY (`Del_ID`) REFERENCES `delivery` (`Del_ID`) ON DELETE CASCADE;

--
-- Constraints for table `register`
--
ALTER TABLE `register`
  ADD CONSTRAINT `register_ibfk_1` FOREIGN KEY (`Cus_ID`) REFERENCES `customer` (`Cus_ID`) ON DELETE CASCADE,
  ADD CONSTRAINT `register_ibfk_2` FOREIGN KEY (`P_ID`) REFERENCES `pharmacy` (`P_ID`) ON DELETE CASCADE,
  ADD CONSTRAINT `register_ibfk_3` FOREIGN KEY (`Ad_ID`) REFERENCES `admin` (`Ad_ID`) ON DELETE SET NULL;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`Cus_ID`) REFERENCES `customer` (`Cus_ID`) ON DELETE CASCADE;

--
-- Constraints for table `reward`
--
ALTER TABLE `reward`
  ADD CONSTRAINT `reward_ibfk_1` FOREIGN KEY (`Reward_Category`) REFERENCES `reward_point` (`Category`) ON DELETE CASCADE,
  ADD CONSTRAINT `reward_ibfk_2` FOREIGN KEY (`Cus_ID`) REFERENCES `customer` (`Cus_ID`) ON DELETE CASCADE,
  ADD CONSTRAINT `reward_ibfk_3` FOREIGN KEY (`Ad_ID`) REFERENCES `admin` (`Ad_ID`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
