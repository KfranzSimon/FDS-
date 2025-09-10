-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2024 at 11:32 AM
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
-- Database: `fds`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_tbl`
--

CREATE TABLE `admin_tbl` (
  `ID` int(2) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_tbl`
--

INSERT INTO `admin_tbl` (`ID`, `Email`, `password`) VALUES
(1, 'Admin123@gmail.com', 'Adminpass');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `PK_Customer_ID` int(5) NOT NULL,
  `First_Name` varchar(30) DEFAULT NULL,
  `Last_Name` varchar(30) DEFAULT NULL,
  `Phone_Number` int(11) DEFAULT NULL,
  `Email` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`PK_Customer_ID`, `First_Name`, `Last_Name`, `Phone_Number`, `Email`) VALUES
(1, 'Heart', 'Chiong', 2147483647, 'chiong@gmail.com'),
(2, 'Rhenel', 'Sajol', 2147483647, 'sajol@gmail.com'),
(3, 'Roxanne', 'Locsin', 2147483647, 'locsin@gmail.com'),
(4, 'Karl', 'Simon', 2147483647, 'simon@gmail.com'),
(5, 'Mark', 'Limpahan', 2147483647, 'limpahan@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `customer_service`
--

CREATE TABLE `customer_service` (
  `PK_Customer_Service_ID` int(5) NOT NULL,
  `FK_Customer_ID` int(5) DEFAULT NULL,
  `FK_Employee_ID` int(5) DEFAULT NULL,
  `Request_Type` varchar(50) DEFAULT NULL,
  `Date_TIME_Requested` datetime DEFAULT NULL,
  `Service_Description` text DEFAULT NULL,
  `Status` varchar(20) DEFAULT NULL,
  `Service_Fee` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_service`
--

INSERT INTO `customer_service` (`PK_Customer_Service_ID`, `FK_Customer_ID`, `FK_Employee_ID`, `Request_Type`, `Date_TIME_Requested`, `Service_Description`, `Status`, `Service_Fee`) VALUES
(1, 1, 1, 'Inquiry', '2024-09-11 11:00:00', 'Asked about closing hours', 'Resolved', 0.00),
(2, 1, 1, 'Value-added Service', '2024-09-12 15:20:00', 'Printing', 'Completed', 25.00),
(3, 2, 2, 'Issue Reporting', '2024-09-02 10:00:00', 'Reported broken equipment', 'Resolved', 0.00),
(4, 3, 2, 'Support Request', '2024-09-10 13:30:00', 'Requested additional chairs', 'Completed', 20.00),
(5, 3, 1, 'Value-added Service', '2024-09-10 13:30:00', 'Purchased food', 'Completed', 15.00);

-- --------------------------------------------------------

--
-- Table structure for table `department`
--

CREATE TABLE `department` (
  `PK_Department_ID` int(5) NOT NULL,
  `Department_Role` varchar(30) DEFAULT NULL,
  `Description` text DEFAULT NULL,
  `Default_Salary` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `department`
--

INSERT INTO `department` (`PK_Department_ID`, `Department_Role`, `Description`, `Default_Salary`) VALUES
(1, 'Front-desk Staff', 'Responsible for welcoming guests and managing reservations.', 12000.00),
(2, 'Managers', 'Oversees operations and supervises staff to ensure smooth functioning.', 30000.00),
(3, 'IT Support Team', 'Handles technical support, system maintenance, and troubleshooting.', 20000.00),
(4, 'Marketing Team', 'Promotes services, plans campaigns, and enhances brand visibility.', 18000.00),
(5, 'Maintenance and Security', 'Ensures facility upkeep and safety protocols are followed.', 12000.00);

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee` (
  `PK_Employee_ID` int(5) NOT NULL,
  `FK_Department_id` int(5) DEFAULT NULL,
  `First_Name` varchar(30) DEFAULT NULL,
  `Last_Name` varchar(30) DEFAULT NULL,
  `Phone_Number` int(11) DEFAULT NULL,
  `Email` varchar(30) DEFAULT NULL,
  `SSS_ID` bigint(20) DEFAULT NULL,
  `PAG_IBIG_ID` bigint(20) DEFAULT NULL,
  `PHILHEATH_ID` bigint(20) DEFAULT NULL,
  `TIN_ID` bigint(20) DEFAULT NULL,
  `HireDate` date DEFAULT NULL,
  `Birthdate` date DEFAULT NULL,
  `Sex` varchar(10) DEFAULT NULL,
  `Marital_status` varchar(15) DEFAULT NULL,
  `Emergency_contact_name` varchar(50) DEFAULT NULL,
  `Emergency_contact_relationship` varchar(20) DEFAULT NULL,
  `Emergency_contact_number` int(11) DEFAULT NULL,
  `Dependent_name` varchar(50) DEFAULT NULL,
  `Dependent_relationship` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee`
--

INSERT INTO `employee` (`PK_Employee_ID`, `FK_Department_id`, `First_Name`, `Last_Name`, `Phone_Number`, `Email`, `SSS_ID`, `PAG_IBIG_ID`, `PHILHEATH_ID`, `TIN_ID`, `HireDate`, `Birthdate`, `Sex`, `Marital_status`, `Emergency_contact_name`, `Emergency_contact_relationship`, `Emergency_contact_number`, `Dependent_name`, `Dependent_relationship`) VALUES
(1, 2, 'Teodora', 'Alonso', 2147483647, 'teodora@gmail.com', 12, 1234, 1234, 123, '2024-01-01', '1980-03-10', 'F', 'Married', 'Juan Alonso', 'Husband', 2147483647, 'Anna Alonso', 'Daughter'),
(2, 3, 'Francisco', 'Mercado', 2147483647, 'francisco@gmail.com', 23, 2345, 2345, 234, '2024-02-01', '1985-07-20', 'M', 'Single', 'Maria Mercado', 'Mother', 2147483647, 'Luis Mercado', 'Son'),
(3, 1, 'Saturnina', 'Alonso', 2147483647, 'saturnina@gmail.com', 34, 3456, 3456, 345, '2024-03-01', '1990-04-15', 'F', 'Married', 'Carlos Alonso', 'Husband', 2147483647, 'Emil Alonso', 'Son'),
(4, 1, 'Olivia', 'Duterte', 2147483647, 'duterte@gmail.com', 45, 4567, 4567, 456, '2024-04-01', '1982-11-25', 'F', 'Widowed', 'Pedro Duterte', 'Father', 2147483647, 'Elsa Duterte', 'Daughter'),
(5, 3, 'Nino', 'Nacua', 2147483647, 'nacua@gmail.com', 56, 5678, 5678, 567, '2024-05-01', '1987-09-10', 'M', 'Single', 'Ana Nacua', 'Mother', 2147483647, 'Julian Nacua', 'Brother'),
(6, 4, 'Junar', 'Landicho', 2147483647, 'junar@gmail.com', 67, 6789, 6789, 678, '2024-06-01', '1988-12-12', 'M', 'Married', 'Maria Landicho', 'Wife', 2147483647, 'Evelyn Landicho', 'Daughter'),
(7, 5, 'Nelson', 'Baco', 2147483647, 'nelson@gmail.com', 78, 7890, 7890, 789, '2024-07-01', '1992-06-30', 'M', 'Single', 'Lorna Baco', 'Mother', 2147483647, 'Carl Baco', 'Brother');

-- --------------------------------------------------------

--
-- Table structure for table `employee_address`
--

CREATE TABLE `employee_address` (
  `PK_Address_ID` int(5) NOT NULL,
  `FK_EmployeeID` int(5) DEFAULT NULL,
  `StreetAddress` varchar(100) DEFAULT NULL,
  `Barangay` varchar(30) DEFAULT NULL,
  `CityMunicipality` varchar(30) DEFAULT NULL,
  `Province` varchar(30) DEFAULT NULL,
  `Region` varchar(30) DEFAULT NULL,
  `PostalCode` int(10) DEFAULT NULL,
  `Country` varchar(60) DEFAULT NULL,
  `AddressType` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee_address`
--

INSERT INTO `employee_address` (`PK_Address_ID`, `FK_EmployeeID`, `StreetAddress`, `Barangay`, `CityMunicipality`, `Province`, `Region`, `PostalCode`, `Country`, `AddressType`) VALUES
(1, 1, '123 Main St', 'Barangay 1', 'Cagayan de Oro City', 'Misamis Oriental', 'Region 10', 9000, 'Philippines', 'Home'),
(2, 2, '456 Market Ave', 'Barangay 2', 'Iligan City', 'Lanao del Norte', 'Region 10', 9200, 'Philippines', 'Work'),
(3, 3, '789 Sunset Blvd', 'Barangay 3', 'Cagayan de Oro City', 'Misamis Oriental', 'Region 10', 9001, 'Philippines', 'Home'),
(4, 4, '101 Riverside St', 'Barangay 4', 'Bukidnon', 'Bukidnon', 'Region 10', 9002, 'Philippines', 'Work'),
(5, 5, '202 Hilltop Rd', 'Barangay 5', 'Cagayan de Oro City', 'Misamis Oriental', 'Region 10', 9003, 'Philippines', 'Home'),
(6, 6, '303 Maple Dr', 'Barangay 6', 'Cagayan de Oro City', 'Misamis Oriental', 'Region 10', 9004, 'Philippines', 'Home'),
(7, 7, '404 Oak St', 'Barangay 7', 'Iligan City', 'Lanao del Norte', 'Region 10', 9201, 'Philippines', 'Work');

-- --------------------------------------------------------

--
-- Table structure for table `employee_salary_record`
--

CREATE TABLE `employee_salary_record` (
  `PK_Employee_Salary` int(5) NOT NULL,
  `FK_Employee_ID` int(5) DEFAULT NULL,
  `Bonuses` decimal(10,2) DEFAULT NULL,
  `Deductions` decimal(10,2) DEFAULT NULL,
  `Net_Salary` decimal(10,2) DEFAULT NULL,
  `Payroll_date` date DEFAULT NULL,
  `Status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee_salary_record`
--

INSERT INTO `employee_salary_record` (`PK_Employee_Salary`, `FK_Employee_ID`, `Bonuses`, `Deductions`, `Net_Salary`, `Payroll_date`, `Status`) VALUES
(1, 1, 0.00, 0.00, 6000.00, '2024-11-15', 'Active'),
(2, 2, 0.00, 750.00, 2750.00, '2024-11-30', 'Active'),
(3, 3, 200.00, 0.00, 3200.00, '2024-11-30', 'Active'),
(4, 4, 150.00, 450.00, 2700.00, '2024-11-15', 'Active'),
(5, 5, 250.00, 100.00, 3650.00, '2024-11-15', 'Active'),
(6, 6, 0.00, 0.00, 3000.00, '2024-11-30', 'Active'),
(7, 7, 500.00, 250.00, 3750.00, '2024-11-15', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `PK_Feedback_ID` int(10) NOT NULL,
  `FK_Customer_ID` int(5) DEFAULT NULL,
  `FK_RoomID` int(5) DEFAULT NULL,
  `Feedback_Date` date DEFAULT NULL,
  `FK_FeedbackRating_ID` int(5) DEFAULT NULL,
  `Feedback_type` varchar(30) DEFAULT NULL,
  `Comments` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`PK_Feedback_ID`, `FK_Customer_ID`, `FK_RoomID`, `Feedback_Date`, `FK_FeedbackRating_ID`, `Feedback_type`, `Comments`) VALUES
(1, 1, 201, '2024-09-11', 4, 'Positive', 'The facility was clean and well-maintained.'),
(2, 1, 202, '2024-09-12', 5, 'Very Positive', 'The facility was clean and well-maintained.'),
(3, 2, 203, '2024-09-02', 2, 'Negative', 'Customer service was okay but lacked enthusiasm during my visit.'),
(4, 3, 204, '2024-09-10', 4, 'Positive', 'No comments provided.'),
(5, 3, 205, '2024-09-10', 3, 'Neutral', 'The group study room was spacious, but the air conditioning was a bit weak.'),
(6, 4, 206, '2024-09-09', 5, 'Very Positive', 'Reservation and check-in process was seamless and user-friendly.'),
(7, 5, 207, '2024-09-08', 3, 'Neutral', 'Overall experience was okay, but some minor improvements could enhance satisfaction.');

-- --------------------------------------------------------

--
-- Table structure for table `feedback_rating`
--

CREATE TABLE `feedback_rating` (
  `PK_feedbackRating_ID` int(10) NOT NULL,
  `feedback_rating` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback_rating`
--

INSERT INTO `feedback_rating` (`PK_feedbackRating_ID`, `feedback_rating`) VALUES
(1, 'Very Dissatisfied'),
(2, 'Dissatisfied'),
(3, 'Neutral'),
(4, 'Satisfied'),
(5, 'Very Satisfied');

-- --------------------------------------------------------

--
-- Table structure for table `inspection`
--

CREATE TABLE `inspection` (
  `PK_Inspection_ID` int(10) NOT NULL,
  `FK_Maintenance_ID` int(10) DEFAULT NULL,
  `FK_Regulation_Unit_ID` int(10) DEFAULT NULL,
  `Inspection_Type` varchar(50) DEFAULT NULL,
  `Inspection_Date` date DEFAULT NULL,
  `Inspection_Status` varchar(20) DEFAULT NULL,
  `Compliance_Status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inspection`
--

INSERT INTO `inspection` (`PK_Inspection_ID`, `FK_Maintenance_ID`, `FK_Regulation_Unit_ID`, `Inspection_Type`, `Inspection_Date`, `Inspection_Status`, `Compliance_Status`) VALUES
(1, 3, 2, 'IT System Inspection', '2024-11-20', 'Scheduled', 'Pending'),
(2, 2, 5, 'Electrical Inspection', '2024-11-10', 'Completed', 'Compliant'),
(3, 4, 3, 'Food Safety Inspection', '2024-11-20', 'Scheduled', 'Pending'),
(4, 5, 3, 'Sanitation Inspection', '2024-11-25', 'Scheduled', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `investors`
--

CREATE TABLE `investors` (
  `PK_Investor_ID` int(5) NOT NULL,
  `Company_Name` varchar(30) DEFAULT NULL,
  `Email` varchar(30) DEFAULT NULL,
  `Phone_Number` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `investors`
--

INSERT INTO `investors` (`PK_Investor_ID`, `Company_Name`, `Email`, `Phone_Number`) VALUES
(1, 'Tesla', 'tesla@gmail.com', 2147483647),
(2, 'Apple', 'apple@gmail.com', 2147483647),
(3, 'Meta', 'meta@gmail.com', 2147483647),
(4, 'alaska', 'eheheheheh@gmail.com', 923423321),
(26, 'MEta', 'meta@gmail.com', 2147483647);

-- --------------------------------------------------------

--
-- Table structure for table `maintenance`
--

CREATE TABLE `maintenance` (
  `PK_Maintenance_ID` int(5) NOT NULL,
  `FK_Room_ID` int(5) DEFAULT NULL,
  `FK_Employee` int(5) DEFAULT NULL,
  `FK_Resources_ID` int(5) DEFAULT NULL,
  `Maintenance_type` varchar(50) DEFAULT NULL,
  `Maintenance_Description` text DEFAULT NULL,
  `Scheduled_Date` date DEFAULT NULL,
  `Maintenance_Status` varchar(20) DEFAULT NULL,
  `Maintenance_Cost` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `maintenance`
--

INSERT INTO `maintenance` (`PK_Maintenance_ID`, `FK_Room_ID`, `FK_Employee`, `FK_Resources_ID`, `Maintenance_type`, `Maintenance_Description`, `Scheduled_Date`, `Maintenance_Status`, `Maintenance_Cost`) VALUES
(1, 201, 7, 4, 'Furniture Repair', 'Fixing broken study desks', '2024-11-18', 'In Progress', 1500.00),
(2, 202, 7, 2, 'Electrical Maintenance', 'Replacing damaged light fixtures in study rooms', '2024-11-10', 'Completed', 2800.00),
(3, 203, 7, 3, 'IT Maintenance', 'Updating software', '2024-11-20', 'Scheduled', 2500.00),
(4, 204, 7, 6, 'Food & Beverage Allocation', 'Stocking items for food selling', '2024-11-20', 'Scheduled', 2500.00),
(5, 205, 7, 1, 'Deep Cleaning', 'Full cleaning and sanitization of the entire facility', '2024-11-25', 'Pending', 3000.00),
(6, 206, 7, 5, 'Furniture Repair', 'Fixing broken chairs lounge area', '2024-11-18', 'In Progress', 1500.00);

-- --------------------------------------------------------

--
-- Table structure for table `marketing`
--

CREATE TABLE `marketing` (
  `PK_Marketing_ID` int(5) NOT NULL,
  `FK_employee_ID` int(5) DEFAULT NULL,
  `Promotional_Campaign_Name` varchar(50) DEFAULT NULL,
  `Type` varchar(50) DEFAULT NULL,
  `start_Date` date DEFAULT NULL,
  `end_Date` date DEFAULT NULL,
  `target_Audience` varchar(50) DEFAULT NULL,
  `Description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `marketing`
--

INSERT INTO `marketing` (`PK_Marketing_ID`, `FK_employee_ID`, `Promotional_Campaign_Name`, `Type`, `start_Date`, `end_Date`, `target_Audience`, `Description`) VALUES
(1, 6, 'Summer Sale', 'Discount Event', '2024-06-01', '2024-06-30', 'General Consumers', 'Discount offers up to 50% off in summer.'),
(2, 6, 'New Product Launch', 'Product Promotion', '2024-11-01', '2024-11-30', 'Tech Enthusiasts', 'Launch promotion for a new product.'),
(3, 6, 'Holiday Specials', 'Seasonal Event', '2024-12-01', '2024-12-25', 'Holiday Shoppers', 'Special holiday deals for shoppers.');

-- --------------------------------------------------------

--
-- Table structure for table `regulation_unit`
--

CREATE TABLE `regulation_unit` (
  `PK_RegulationUnit_ID` int(5) NOT NULL,
  `Unit_Name` varchar(100) DEFAULT NULL,
  `phone_Number` int(11) DEFAULT NULL,
  `Email` varchar(30) DEFAULT NULL,
  `Address` text DEFAULT NULL,
  `Website` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `regulation_unit`
--

INSERT INTO `regulation_unit` (`PK_RegulationUnit_ID`, `Unit_Name`, `phone_Number`, `Email`, `Address`, `Website`) VALUES
(1, 'City Safety and Standards Office', 2147483647, 'citysafety@citygov.org', '3rd Floor, Regional Government Center, Cagayan de Oro City, Region 10', 'www.region10safety.gov.ph'),
(2, 'Telecommunication Regulatory Authority', 2147483647, 'telecomaut@citygov.org', '2nd Floor, TCA Bldg., Cagayan de Oro City, Region 10, Mindanao', 'www.region10tca.gov.ph'),
(3, 'Health and Sanitation Division', 2147483647, 'healthsafety@citygov.org', 'Regional Health Building, 4th Street, Cagayan de Oro City, Region 10, Mindanao', 'www.region10healthsanitation.gov.ph'),
(4, 'Building Code Enforcement Unit', 2147483647, 'buildingcodes@citygov.org', '1st Floor, Public Works Building, Cagayan de Oro City, Region 10, Mindanao', 'www.region10buildingcodes.gov.ph'),
(5, 'CEPALCO', 2147483647, 'services@cepalco.com.ph', 'Masterson Ave., Upper Balulang, Cagayan de Oro City', 'eservices.cepalco.com.ph');

-- --------------------------------------------------------

--
-- Table structure for table `reservation`
--

CREATE TABLE `reservation` (
  `PK_reservationID` int(5) NOT NULL,
  `FK_customer_ID` int(5) DEFAULT NULL,
  `FK_Employee_ID` int(5) DEFAULT NULL,
  `FK_room_ID` int(5) DEFAULT NULL,
  `reservation_date` date DEFAULT NULL,
  `startTime` datetime DEFAULT NULL,
  `endTime` datetime DEFAULT NULL,
  `Total_Service_Fee` decimal(10,2) DEFAULT NULL,
  `total_Amount_Due` decimal(10,2) DEFAULT NULL,
  `Payment_Method` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservation`
--

INSERT INTO `reservation` (`PK_reservationID`, `FK_customer_ID`, `FK_Employee_ID`, `FK_room_ID`, `reservation_date`, `startTime`, `endTime`, `Total_Service_Fee`, `total_Amount_Due`, `Payment_Method`) VALUES
(1, 1, 1, 201, '2024-09-04', '2024-12-05 09:00:00', '2024-12-05 11:00:00', 0.00, 120.00, 'Cash'),
(2, 1, 3, 202, '2024-09-12', '2024-12-21 10:15:00', '2024-12-21 12:15:00', 25.00, 175.00, 'Cash'),
(3, 2, 6, 203, '2024-09-02', '2024-12-02 14:00:00', '2024-12-02 16:00:00', 0.00, 100.00, 'Card'),
(4, 3, 5, 204, '2024-09-10', '2024-12-10 13:30:00', '2024-12-10 15:30:00', 0.00, 150.00, 'GCash'),
(5, 3, 2, 205, '2024-09-10', '2024-12-10 11:00:00', '2024-12-10 13:00:00', 35.00, 185.00, 'Cash'),
(6, 4, 4, 206, '2024-09-09', '2024-12-09 08:00:00', '2024-12-09 10:00:00', 0.00, 150.00, 'Card'),
(7, 5, 1, 207, '2024-09-08', '2024-12-08 16:00:00', '2024-12-08 18:00:00', 0.00, 185.00, 'Cash');

-- --------------------------------------------------------

--
-- Table structure for table `resource`
--

CREATE TABLE `resource` (
  `PK_Resource_ID` int(5) NOT NULL,
  `Resource_Name` varchar(50) DEFAULT NULL,
  `FK_Supplier_ID` int(5) DEFAULT NULL,
  `FK_Investor_ID` int(5) DEFAULT NULL,
  `FK_Room_ID` int(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resource`
--

INSERT INTO `resource` (`PK_Resource_ID`, `Resource_Name`, `FK_Supplier_ID`, `FK_Investor_ID`, `FK_Room_ID`) VALUES
(1, 'Stationery Supplies', 3, 1, 205),
(2, 'Desk Lamp', 2, 2, 202),
(3, 'Computer', 2, 1, 203),
(4, 'Study Desks', 1, 1, 201),
(5, 'Lounge Chairs', 1, 3, 206),
(6, 'Snack Vending Machine', 3, 2, 205);

-- --------------------------------------------------------

--
-- Table structure for table `room`
--

CREATE TABLE `room` (
  `PK_room_ID` int(5) NOT NULL,
  `room_Name` varchar(30) DEFAULT NULL,
  `FK_roomType_ID` int(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `room`
--

INSERT INTO `room` (`PK_room_ID`, `room_Name`, `FK_roomType_ID`) VALUES
(201, 'Room 1A', 1),
(202, 'Room 1B', 2),
(203, 'Room 1C', 1),
(204, 'Room 1D', 1),
(205, 'Room 1E', 1),
(206, 'Room 2A', 2),
(207, 'Room 2B', 2),
(208, 'Room 3A', 3),
(209, 'Room 3B', 3),
(210, 'Room 4A', 4),
(211, 'Room 4B', 4),
(212, 'Room 4C', 4),
(213, 'Room 4D', 4),
(214, 'Room 4E', 4),
(215, 'Room 1B', 2),
(216, 'boarding', 2);

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `ID` int(3) NOT NULL,
  `name` varchar(30) NOT NULL,
  `type` varchar(30) NOT NULL,
  `status` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`ID`, `name`, `type`, `status`) VALUES
(4, 'boarding', 'prison', '10000'),
(5, 'asdasd', 'asdasd', 'asdasd');

-- --------------------------------------------------------

--
-- Table structure for table `room_type`
--

CREATE TABLE `room_type` (
  `PK_roomType_ID` int(5) NOT NULL,
  `room_Type` varchar(30) DEFAULT NULL,
  `room_Capacity` int(5) DEFAULT NULL,
  `room_rate` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `room_type`
--

INSERT INTO `room_type` (`PK_roomType_ID`, `room_Type`, `room_Capacity`, `room_rate`) VALUES
(1, 'Individual Study Pod', 1, 30.00),
(2, 'Group Study Room', 8, 50.00),
(3, 'Conference Room', 25, 100.00),
(4, 'Computer Lab', 1, 30.00);

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

CREATE TABLE `supplier` (
  `PK_Supplier_ID` int(5) NOT NULL,
  `Supplier_Name` varchar(30) DEFAULT NULL,
  `Email` varchar(30) DEFAULT NULL,
  `Phone_Number` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`PK_Supplier_ID`, `Supplier_Name`, `Email`, `Phone_Number`) VALUES
(1, 'Elite Furnishings', 'sales@stdf.ph', 2147483647),
(2, 'Modern Space Interiors', 'sprt@tchsmrt.ph', 2147483647),
(3, 'ComfortLiving Supplies', 'cntct@cmfrtspe.ph', 2147483647);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_tbl`
--
ALTER TABLE `admin_tbl`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`PK_Customer_ID`);

--
-- Indexes for table `customer_service`
--
ALTER TABLE `customer_service`
  ADD PRIMARY KEY (`PK_Customer_Service_ID`),
  ADD KEY `FK_Customer_ID` (`FK_Customer_ID`),
  ADD KEY `FK_Employee_ID` (`FK_Employee_ID`);

--
-- Indexes for table `department`
--
ALTER TABLE `department`
  ADD PRIMARY KEY (`PK_Department_ID`);

--
-- Indexes for table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`PK_Employee_ID`),
  ADD KEY `FK_Department_id` (`FK_Department_id`);

--
-- Indexes for table `employee_address`
--
ALTER TABLE `employee_address`
  ADD PRIMARY KEY (`PK_Address_ID`),
  ADD KEY `FK_EmployeeID` (`FK_EmployeeID`);

--
-- Indexes for table `employee_salary_record`
--
ALTER TABLE `employee_salary_record`
  ADD PRIMARY KEY (`PK_Employee_Salary`),
  ADD KEY `FK_Employee_ID` (`FK_Employee_ID`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`PK_Feedback_ID`),
  ADD KEY `FK_Customer_ID` (`FK_Customer_ID`),
  ADD KEY `FK_RoomID` (`FK_RoomID`),
  ADD KEY `FK_FeedbackRating_ID` (`FK_FeedbackRating_ID`);

--
-- Indexes for table `feedback_rating`
--
ALTER TABLE `feedback_rating`
  ADD PRIMARY KEY (`PK_feedbackRating_ID`);

--
-- Indexes for table `inspection`
--
ALTER TABLE `inspection`
  ADD PRIMARY KEY (`PK_Inspection_ID`),
  ADD KEY `FK_Maintenance_ID` (`FK_Maintenance_ID`),
  ADD KEY `FK_Regulation_Unit_ID` (`FK_Regulation_Unit_ID`);

--
-- Indexes for table `investors`
--
ALTER TABLE `investors`
  ADD PRIMARY KEY (`PK_Investor_ID`);

--
-- Indexes for table `maintenance`
--
ALTER TABLE `maintenance`
  ADD PRIMARY KEY (`PK_Maintenance_ID`),
  ADD KEY `FK_Room_ID` (`FK_Room_ID`),
  ADD KEY `FK_Employee` (`FK_Employee`),
  ADD KEY `FK_Resources_ID` (`FK_Resources_ID`);

--
-- Indexes for table `marketing`
--
ALTER TABLE `marketing`
  ADD PRIMARY KEY (`PK_Marketing_ID`),
  ADD KEY `FK_employee_ID` (`FK_employee_ID`);

--
-- Indexes for table `regulation_unit`
--
ALTER TABLE `regulation_unit`
  ADD PRIMARY KEY (`PK_RegulationUnit_ID`);

--
-- Indexes for table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`PK_reservationID`),
  ADD KEY `FK_customer_ID` (`FK_customer_ID`),
  ADD KEY `FK_Employee_ID` (`FK_Employee_ID`),
  ADD KEY `FK_room_ID` (`FK_room_ID`);

--
-- Indexes for table `resource`
--
ALTER TABLE `resource`
  ADD PRIMARY KEY (`PK_Resource_ID`),
  ADD KEY `FK_Supplier_ID` (`FK_Supplier_ID`),
  ADD KEY `FK_Investor_ID` (`FK_Investor_ID`),
  ADD KEY `FK_Room_ID` (`FK_Room_ID`);

--
-- Indexes for table `room`
--
ALTER TABLE `room`
  ADD PRIMARY KEY (`PK_room_ID`),
  ADD KEY `FK_roomType_ID` (`FK_roomType_ID`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `room_type`
--
ALTER TABLE `room_type`
  ADD PRIMARY KEY (`PK_roomType_ID`);

--
-- Indexes for table `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`PK_Supplier_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_tbl`
--
ALTER TABLE `admin_tbl`
  MODIFY `ID` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `PK_Customer_ID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `customer_service`
--
ALTER TABLE `customer_service`
  MODIFY `PK_Customer_Service_ID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `department`
--
ALTER TABLE `department`
  MODIFY `PK_Department_ID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `employee`
--
ALTER TABLE `employee`
  MODIFY `PK_Employee_ID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `employee_address`
--
ALTER TABLE `employee_address`
  MODIFY `PK_Address_ID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `employee_salary_record`
--
ALTER TABLE `employee_salary_record`
  MODIFY `PK_Employee_Salary` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=124;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `PK_Feedback_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `feedback_rating`
--
ALTER TABLE `feedback_rating`
  MODIFY `PK_feedbackRating_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `inspection`
--
ALTER TABLE `inspection`
  MODIFY `PK_Inspection_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `investors`
--
ALTER TABLE `investors`
  MODIFY `PK_Investor_ID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `maintenance`
--
ALTER TABLE `maintenance`
  MODIFY `PK_Maintenance_ID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `marketing`
--
ALTER TABLE `marketing`
  MODIFY `PK_Marketing_ID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `regulation_unit`
--
ALTER TABLE `regulation_unit`
  MODIFY `PK_RegulationUnit_ID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `reservation`
--
ALTER TABLE `reservation`
  MODIFY `PK_reservationID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `resource`
--
ALTER TABLE `resource`
  MODIFY `PK_Resource_ID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `room`
--
ALTER TABLE `room`
  MODIFY `PK_room_ID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=217;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `ID` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `room_type`
--
ALTER TABLE `room_type`
  MODIFY `PK_roomType_ID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `supplier`
--
ALTER TABLE `supplier`
  MODIFY `PK_Supplier_ID` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customer_service`
--
ALTER TABLE `customer_service`
  ADD CONSTRAINT `customer_service_ibfk_1` FOREIGN KEY (`FK_Customer_ID`) REFERENCES `customer` (`PK_Customer_ID`),
  ADD CONSTRAINT `customer_service_ibfk_2` FOREIGN KEY (`FK_Employee_ID`) REFERENCES `employee` (`PK_Employee_ID`);

--
-- Constraints for table `employee`
--
ALTER TABLE `employee`
  ADD CONSTRAINT `employee_ibfk_1` FOREIGN KEY (`FK_Department_id`) REFERENCES `department` (`PK_Department_ID`);

--
-- Constraints for table `employee_address`
--
ALTER TABLE `employee_address`
  ADD CONSTRAINT `employee_address_ibfk_1` FOREIGN KEY (`FK_EmployeeID`) REFERENCES `employee` (`PK_Employee_ID`);

--
-- Constraints for table `employee_salary_record`
--
ALTER TABLE `employee_salary_record`
  ADD CONSTRAINT `employee_salary_record_ibfk_1` FOREIGN KEY (`FK_Employee_ID`) REFERENCES `employee` (`PK_Employee_ID`);

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`FK_Customer_ID`) REFERENCES `customer` (`PK_Customer_ID`),
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`FK_RoomID`) REFERENCES `room` (`PK_room_ID`),
  ADD CONSTRAINT `feedback_ibfk_3` FOREIGN KEY (`FK_FeedbackRating_ID`) REFERENCES `feedback_rating` (`PK_feedbackRating_ID`);

--
-- Constraints for table `inspection`
--
ALTER TABLE `inspection`
  ADD CONSTRAINT `inspection_ibfk_1` FOREIGN KEY (`FK_Maintenance_ID`) REFERENCES `maintenance` (`PK_Maintenance_ID`),
  ADD CONSTRAINT `inspection_ibfk_2` FOREIGN KEY (`FK_Regulation_Unit_ID`) REFERENCES `regulation_unit` (`PK_RegulationUnit_ID`);

--
-- Constraints for table `maintenance`
--
ALTER TABLE `maintenance`
  ADD CONSTRAINT `maintenance_ibfk_1` FOREIGN KEY (`FK_Room_ID`) REFERENCES `room` (`PK_room_ID`),
  ADD CONSTRAINT `maintenance_ibfk_2` FOREIGN KEY (`FK_Employee`) REFERENCES `employee` (`PK_Employee_ID`),
  ADD CONSTRAINT `maintenance_ibfk_3` FOREIGN KEY (`FK_Resources_ID`) REFERENCES `resource` (`PK_Resource_ID`);

--
-- Constraints for table `marketing`
--
ALTER TABLE `marketing`
  ADD CONSTRAINT `marketing_ibfk_1` FOREIGN KEY (`FK_employee_ID`) REFERENCES `employee` (`PK_Employee_ID`);

--
-- Constraints for table `reservation`
--
ALTER TABLE `reservation`
  ADD CONSTRAINT `reservation_ibfk_1` FOREIGN KEY (`FK_customer_ID`) REFERENCES `customer` (`PK_Customer_ID`),
  ADD CONSTRAINT `reservation_ibfk_2` FOREIGN KEY (`FK_Employee_ID`) REFERENCES `employee` (`PK_Employee_ID`),
  ADD CONSTRAINT `reservation_ibfk_3` FOREIGN KEY (`FK_room_ID`) REFERENCES `room` (`PK_room_ID`);

--
-- Constraints for table `resource`
--
ALTER TABLE `resource`
  ADD CONSTRAINT `resource_ibfk_1` FOREIGN KEY (`FK_Supplier_ID`) REFERENCES `supplier` (`PK_Supplier_ID`),
  ADD CONSTRAINT `resource_ibfk_2` FOREIGN KEY (`FK_Investor_ID`) REFERENCES `investors` (`PK_Investor_ID`),
  ADD CONSTRAINT `resource_ibfk_3` FOREIGN KEY (`FK_Room_ID`) REFERENCES `room` (`PK_room_ID`);

--
-- Constraints for table `room`
--
ALTER TABLE `room`
  ADD CONSTRAINT `room_ibfk_1` FOREIGN KEY (`FK_roomType_ID`) REFERENCES `room_type` (`PK_roomType_ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
