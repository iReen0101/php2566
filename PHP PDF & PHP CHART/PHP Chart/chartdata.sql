-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: chartdata
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `students`
--

DROP TABLE IF EXISTS `students`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `students` (
  `no` int(2) NOT NULL AUTO_INCREMENT,
  `id` varchar(10) NOT NULL,
  `fname` varchar(20) NOT NULL,
  `lname` varchar(20) NOT NULL,
  `grade` varchar(4) NOT NULL,
  PRIMARY KEY (`no`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `students`
--

LOCK TABLES `students` WRITE;
/*!40000 ALTER TABLE `students` DISABLE KEYS */;
INSERT INTO `students` VALUES (1,'6350110001','ณัฐชนน','มณียม','3.99'),(2,'6350110002','พงศอ์รรถ','แก่นอิน','3.80'),(3,'6350110003','ธรรมสถติย์','เเสงจันทร์','3.88'),(4,'6350110004','ศุทธิพัฒน์','วัฒนสิน','3.85'),(5,'6450110001','นูรีน','อาหมัด','3.65'),(6,'6450110002','อภิรศักดิ์','แซ่ตั๋น','3.65'),(7,'6450110003','เจตริน','ซ่อนกลิ่น','3.76'),(8,'6450110004','ซารีณา','ชูจันทร์','3.86'),(9,'6450110005','คณินทรา','อินทร์ประหยัด','3.68'),(10,'6450110006',' สุนิตา','เรืองนุ้ย','3.56'),(11,'6450110007',' กิตติมา','ช้างขาว','3.60'),(12,'6450110008',' สุภาวดี','เฟื่องระย้า','3.65'),(13,'6450110009',' ทิวาพร','แก้วชูเชิด','3.45'),(14,'6450110010','ปวิตร','คงนคร','3.55'),(15,'6450110011','กฤษกร','ธนาลัทธกุล','3.78'),(16,'6450110012','ภควัต','พรหมเอี่ยม','3.69'),(17,'6450110013','วีรภัทร','ส่งศรีจันทร์','3.99'),(18,'6450110014','สิทธิศักดิ์','ชูเล็ก','4.00');
/*!40000 ALTER TABLE `students` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2024-02-29 21:35:49
