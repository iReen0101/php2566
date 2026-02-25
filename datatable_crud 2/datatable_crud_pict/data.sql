--
-- Table structure for table `tbl_users`
--

CREATE TABLE IF NOT EXISTS `tbl_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(150) NOT NULL,
  `last_name` varchar(150) NOT NULL,
  `image` varchar(150) NOT NULL,
  CONSTRAINT pk_tbl_users PRIMARY KEY (`id`)
);

--
-- Dumping data for table `tbl_users`
--

INSERT INTO `tbl_users` (`id`, `first_name`, `last_name`, `image`) VALUES
(1, 'คณิสินธุ์', 'อุชุวาสิน', '1.jpg'),
(2, 'ฏอริก', 'ขาวเล็ก', '4.jpg'),
(3, 'บุศยมาศ', 'มากเพ็ง', '3.jpg'),
(4, 'ชัยณรงค์', 'ทองคำ', '5.jpg'),
(5, 'ฮันนา', 'หมัดอาดัม', '7.jpg'),
(6, ' ณิศวรา', 'หอมแก้ว', '11.jpg'),
(7, 'รังสิมา', 'ปริชาตินนท์', '12.jpg'),
(8, 'ศศิพัชร์', 'เกิดมั่ง', '14.jpg'),
(9, 'อภิวัฒน์', 'คงทรัพย์', '13.jpg'),
(10, ' สุภัสสรา', 'รัตนะ', '18211.jpg'),
(11, 'อนุธิดา', 'ทำนากล้า', '8288.jpg'),
(12, 'วิทวัส', 'มาศรังสฤษดิ์', '22610.jpg'),
(13, 'พนิตนันท์', 'เอียดจันทร์', '14365.jpg'),
(14, 'ปถมา', 'ฤทธิ์ภักดี', '9248.jpg'),
(15, 'สมพร', 'กลิ่นชื่น', '27282.jpg');