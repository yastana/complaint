-- Insert Dummy Users
INSERT INTO `users` (`username`, `password`, `firstname`, `lastname`, `email`, `phone`, `address`) VALUES
('somchai', '1234', 'สมชาย', 'ใจดี', 'somchai@test.com', '0812345678', '123 Bangkok'),
('somsri', '1234', 'สมศรี', 'รักดี', 'somsri@test.com', '0898765432', '456 Chiang Mai')
ON DUPLICATE KEY UPDATE username=username;

-- Insert Dummy Complaints
INSERT INTO `complaints` (`user_id`, `category_id`, `title`, `description`, `location`, `complaint_date`, `status_id`) VALUES
(1, 1, 'ไฟกิ่งดับ', 'ไฟทางเดินหน้าหมู่บ้านดับมา 3 วันแล้วครับ', 'หน้าป้อมยาม หมู่บ้าน A', CURDATE() - INTERVAL 2 DAY, 1),
(2, 2, 'ขยะล้นถัง', 'ถังขยะจุดรวมล้น ส่งกลิ่นเหม็น', 'จุดทิ้งขยะซอย 5', CURDATE() - INTERVAL 5 DAY, 2),
(1, 3, 'ฝาท่อแตก', 'อันตรายมากครับ', 'ทางเท้าหน้าเซเว่น', CURDATE() - INTERVAL 10 DAY, 3),
(2, 4, 'รถจอดขวาง', 'เข้าออกไม่ได้เลย', 'ซอย 3', CURDATE(), 1);
