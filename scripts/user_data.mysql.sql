
INSERT INTO users (`id`, `password`, `email`, `first_name`,`last_name`) VALUES
(1, '$1$uS/.fN5.$2ykLKzAJUW/mNJmtct9TH0', 'bisparkdev@gmail.com','bispark','dev'),
(2, '$1$uS/.fN5.$2ykLKzAJUW/mNJmtct9TH0', 'dave@cvelectronics.co.uk','dave','' ),
(3, '$1$uS/.fN5.$2ykLKzAJUW/mNJmtct9TH0', 'mike@cvelectronics.co.uk','mike',''),
(4, '$1$uS/.fN5.$2ykLKzAJUW/mNJmtct9TH0', 'u1@bispark.local','user','one'),
(5, '$1$uS/.fN5.$2ykLKzAJUW/mNJmtct9TH0', 'u2@bispark.local','user','two');




INSERT INTO notes (`id`, `user_id`, `customer_id`, `callback_required`,`text`) VALUES
(1, 1, 1004,1, 'some notes, callback required'),
(2, 2, 1004,1, 'some notes, callback  required'),
(3, 1, 1004,2,'some notes, callback  NOT required'),
(4, 2, 1004,2,'some notes, callback  NOT required'),
(17, 1, 1004,2,'some notes, callback  NOT required'),
(5, 2, 1004,2,'some notes, callback  NOT required'),
(6, 1, 1004,2,'some notes, callback  NOT required'),
(7, 2, 1004,2,'some notes, callback  NOT required'),
(8, 1, 1004,2,'some notes, callback  NOT required'),
(9, 2, 1004,2,'some notes, callback  NOT required'),
(10, 1, 1004,1,'some notes, callback   required'),
(11, 2, 1004,1,'some notes, callback   required'),
(12, 1, 1004,1,'some notes, callback   required'),
(13, 2, 1004,1,'some notes, callback   required'),
(14, 1, 1004,1,'some notes, callback   required'),
(15, 2, 1004,1,'some notes, callback   required'),
(16, 1, 1004,2,'some notes, callback  NOT required'),
(18, 2, 1004,2,'some notes, callback  NOT required');


INSERT INTO products (`id`, `sequence`, `name`, `url`, `description`,`part_number`, `is_repair`, `is_exchange`, `is_new`) VALUES
(1, 4, 'prod four', 'https://cvelectronics.fixably.com/', 'some desc','DAEC07', 1,1,1),
(2, 3, 'prod three','', 'some desc','DAEC01', 2,1,1),
(3, 1, 'prod one','https://cvelectronics.fixably.com/','','SCDA04', 2,2,1),
(4, 2, 'prod two','https://cvelectronics.fixably.com/','some desc','NSMA07', 2,2,2),
(5, 2, 'prod six','','some desc','VODA03', 2,2,2),
(6, 2, 'prod five','https://cvelectronics.fixably.com/','some desc','BOEC01-M', 2,2,2);


INSERT INTO platforms (`id`, `name`) VALUES
(1, 'Google'),
(2, 'Facebook'),
(3, 'Instagram' ),
(4, 'Pinterest');

INSERT INTO settings (`id`, `key`, `value`) VALUES
(1, 1, 'pk_nBDsCtgCnPRxG4tNT6StCSvtOq9oPhPfDZUSDiOvps3DdIN');


INSERT INTO short_messages (`id`, `content`, `from_phone`, `to_phone`, `message_ts`, `status_id`, `image_1`, `image_2`, `image_3`, `is_read`) VALUES
(null, 'Sending, Draft 1', '9876543214','1234567895', '1729993842', '1', '1_image_1.png', '5_image_3.jpg',  '6_image_2.jpg', '2'),
(null, 'Sending, pending 2', '9876543214','1234567895', '1729993844', '2', '1_image_1.png', '5_image_3.jpg',  '6_image_2.jpg', '2'),
(null, 'Sending, processing 3', '9876543214','1234567895', '1729993846', '3', '1_image_1.png', '5_image_3.jpg',  '6_image_2.jpg', '2'),
(null, 'Some message sent', '9876543214','1234567895', '1729993848', '4', '1_image_1.png', '5_image_3.jpg',  '6_image_2.jpg', '2'),
(null, 'some issue, queued', '9876543214','1234567895', '1729993851', '7', '1_image_1.png', '5_image_3.jpg',  '6_image_2.jpg', '2'),
(null, 'some error', '9876543214','1234567895', '1729993854', '5', '1_image_1.png', '5_image_3.jpg',  '6_image_2.jpg', '2'),
(null, 'Received 1', '1234567895','9876543214', '1729993843', '8', '1_image_1.png', '5_image_3.jpg',  '6_image_2.jpg', '2'),
(null, 'Received 2', '1234567895','9876543214', '1729993845', '8', '1_image_1.png', '5_image_3.jpg',  '6_image_2.jpg', '2'),
(null, 'Received 3', '1234567895','9876543214', '1729993847', '8', '1_image_1.png', '5_image_3.jpg',  '6_image_2.jpg', '2'),
(null, 'Received 4', '1234567895','9876543214', '1729993849', '8', '1_image_1.png', '5_image_3.jpg',  '6_image_2.jpg', '2'),
(null, 'Received 5', '1234567895','9876543214', '1729993852', '8', '1_image_1.png', '5_image_3.jpg',  '6_image_2.jpg', '2');
