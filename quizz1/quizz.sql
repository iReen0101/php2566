-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               10.4.14-MariaDB - mariadb.org binary distribution
-- Server OS:                    Win64
-- HeidiSQL Version:             12.6.0.6785
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for quizz
DROP DATABASE IF EXISTS `quizz`;
CREATE DATABASE IF NOT EXISTS `quizz` /*!40100 DEFAULT CHARACTER SET utf8mb4 */;
USE `quizz`;

-- Dumping structure for table quizz.dept
DROP TABLE IF EXISTS `dept`;
CREATE TABLE IF NOT EXISTS `dept` (
  `dept_no` varchar(2) NOT NULL,
  `dept_name` varchar(50) NOT NULL,
  PRIMARY KEY (`dept_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table quizz.dept: ~4 rows (approximately)
DELETE FROM `dept`;
INSERT INTO `dept` (`dept_no`, `dept_name`) VALUES
	('10', 'ACC'),
	('20', 'IT'),
	('30', 'HR'),
	('40', 'MKT');

-- Dumping structure for table quizz.employees
DROP TABLE IF EXISTS `employees`;
CREATE TABLE IF NOT EXISTS `employees` (
  `emp_no` int(11) NOT NULL,
  `emp_name` varchar(50) NOT NULL,
  `position` varchar(50) DEFAULT NULL,
  `salary` double DEFAULT NULL,
  `hire_date` date DEFAULT NULL,
  `dept_no` varchar(2) DEFAULT NULL,
  PRIMARY KEY (`emp_no`) USING BTREE,
  KEY `fk_dept` (`dept_no`) USING BTREE,
  CONSTRAINT `fk_dept` FOREIGN KEY (`Dept_no`) REFERENCES `dept` (`dept_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table quizz.employees: ~8 rows (approximately)
DELETE FROM `employees`;
INSERT INTO `employees` (`emp_no`, `emp_name`, `position`, `salary`, `hire_date`, `dept_no`) VALUES
	(1, 'Anny', 'Project manager', 55000, '2020-01-20', '20'),
	(2, 'John', 'Accountant', 50000, '2023-01-02', '10'),
	(3, 'Magaret', 'Training Staff', 35000, '2022-01-05', '20'),
	(4, 'Sophia', 'Accountant', 25000, '2021-05-30', '10'),
	(5, 'Jacob', 'Programmer', 30000, '2022-03-01', '20'),
	(6, 'David', 'System Analyst', 60000, '2020-01-01', '20'),
	(7, 'Jackson', 'Manager', 70000, '2020-06-01', '30'),
	(10, 'test3', 'test3', 25000, '2024-01-10', '30');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
