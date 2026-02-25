--
-- Table structure for table `customers`
--

CREATE TABLE IF NOT EXISTS `customers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
);

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `first_name`, `last_name`) VALUES
(1, 'ชนน์ชนก', ' คงช่วย'),
(2, 'วราภรณ์', 'เศรษฐสุข'),
(3, 'ก่อกิจ', 'ชูจำ'),
(4, 'ชลิตา', 'มากสาขา'),
(5, 'เนติธร', 'ตันติเมธานนท์'),
(6, 'พรภวิษย์', 'นิลสุวรรณ'),
(7, 'พิชชาภา', 'สูญราช'),
(8, 'กมลรส', 'ขะมิมะ'),
(9, 'พรรณนิภา', 'จูช่วย'),
(10, 'เกวลี', 'โรจน์มี'),
(11, 'ปิยาภรณ์', 'พิมพ์ผล'),
(12, 'ศรสวรรค์', 'เกื้อเกต'),
(13, 'ศุภวิชญ์', 'ขุนบุญจันทร์'),
(14, 'พรรณนิภา', 'สมขันธ์'),
(15, 'อรุณรัตน์', 'รักฤทธิ์');

