USE donornexa;
SET time_zone = '+05:00';

INSERT INTO cities (id, city_name, province) VALUES
(1,'Karachi','Sindh'),(2,'Lahore','Punjab'),(3,'Islamabad','ICT'),
(4,'Rawalpindi','Punjab'),(5,'Hyderabad','Sindh'),(6,'Peshawar','KPK'),
(7,'Quetta','Balochistan'),(8,'Faisalabad','Punjab');

SET @pw = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

INSERT INTO users (id, name, email, password_hash, role, status, created_at) VALUES
(1,'System Admin','admin@donornexa.pk',@pw,'admin','active',DATE_SUB(NOW(), INTERVAL 60 DAY)),
(2,'City General Hospital','hospital1@donornexa.pk',@pw,'hospital','active',DATE_SUB(NOW(), INTERVAL 55 DAY)),
(3,'Shifa Care Lahore','hospital2@donornexa.pk',@pw,'hospital','active',DATE_SUB(NOW(), INTERVAL 50 DAY)),
(4,'Capital Medical Complex','hospital3@donornexa.pk',@pw,'hospital','active',DATE_SUB(NOW(), INTERVAL 45 DAY)),
(5,'Hyderabad Civil Hospital','hospital4@donornexa.pk',@pw,'hospital','active',DATE_SUB(NOW(), INTERVAL 40 DAY)),
(6,'Khyber Teaching Care','hospital5@donornexa.pk',@pw,'hospital','pending',DATE_SUB(NOW(), INTERVAL 2 DAY)),
(7,'Ayesha Khan','donor01@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 40 DAY)),
(8,'Fatima Ali','donor02@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 39 DAY)),
(9,'Sara Ahmed','donor03@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 38 DAY)),
(10,'Usman Tariq','donor04@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 37 DAY)),
(11,'Bilal Hussain','donor05@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 36 DAY)),
(12,'Hina Malik','donor06@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 35 DAY)),
(13,'Zain Abbas','donor07@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 34 DAY)),
(14,'Nadia Parveen','donor08@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 33 DAY)),
(15,'Hamza Sheikh','donor09@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 32 DAY)),
(16,'Maryam Iqbal','donor10@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 31 DAY)),
(17,'Ali Raza','donor11@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 30 DAY)),
(18,'Sana Javed','donor12@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 29 DAY)),
(19,'Omar Farooq','donor13@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 28 DAY)),
(20,'Iqra Noor','donor14@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 27 DAY)),
(21,'Kamran Akbar','donor15@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 26 DAY)),
(22,'Rabia Siddiqui','donor16@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 25 DAY)),
(23,'Talha Mehmood','donor17@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 24 DAY)),
(24,'Zoya Hashmi','donor18@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 23 DAY)),
(25,'Danish Qureshi','donor19@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 22 DAY)),
(26,'Mehwish Ansari','donor20@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 21 DAY)),
(27,'Faisal Rehman','donor21@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 20 DAY)),
(28,'Saima Bibi','donor22@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 19 DAY)),
(29,'Hassan Raza','donor23@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 18 DAY)),
(30,'Anum Fatima','donor24@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 17 DAY)),
(31,'Waqar Younis','donor25@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 16 DAY)),
(32,'Sidra Aslam','donor26@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 15 DAY)),
(33,'Imran Shah','donor27@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 14 DAY)),
(34,'Laiba Chaudhry','donor28@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 13 DAY)),
(35,'Adeel Mirza','donor29@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 12 DAY)),
(36,'Khalid Mehmood','donor30@mail.pk',@pw,'donor','active',DATE_SUB(NOW(), INTERVAL 11 DAY));

INSERT INTO hospitals (user_id, hospital_name, licence_no, licence_file, city_id, address, verification_status, trust_score) VALUES
(2,'City General Hospital','LIC-KHI-1001','licences/seed_1.pdf',1,'Saddar, Karachi','verified',100),
(3,'Shifa Care Lahore','LIC-LHR-2002','licences/seed_2.pdf',2,'Gulberg, Lahore','verified',95),
(4,'Capital Medical Complex','LIC-ISB-3003','licences/seed_3.pdf',3,'G-8, Islamabad','verified',100),
(5,'Hyderabad Civil Hospital','LIC-HYD-4004','licences/seed_4.pdf',5,'Latifabad, Hyderabad','verified',90),
(6,'Khyber Teaching Care','LIC-PSH-5005','licences/seed_5.pdf',6,'University Road, Peshawar','pending',100);

INSERT INTO donors (user_id, blood_group, dob, weight, city_id, phone, cnic, last_donation_date, is_available, total_donations) VALUES
(7,'A+','1995-03-12',72,1,'0300-1000001','42101-1000001-1','2026-05-10',1,3),
(8,'A+','1992-07-21',80,2,'0312-1000002','35202-1000002-1',NULL,1,0),
(9,'O+','1990-01-30',68,3,'0321-1000003','61101-1000003-1','2026-02-14',1,5),
(10,'O-','1998-11-05',65,5,'0333-1000004','41301-1000004-1','2026-03-01',1,2),
(11,'B+','1988-09-17',75,6,'0345-1000005','17301-1000005-1',NULL,1,0),
(12,'B+','1996-04-25',70,1,'0300-1000006','42101-1000006-1','2026-01-20',1,4),
(13,'AB+','1993-12-02',48,2,'0312-1000007','35202-1000007-1',NULL,1,0),
(14,'A-','1985-06-14',82,3,'0321-1000008','61101-1000008-1','2025-12-10',0,6),
(15,'B-','1999-08-08',58,5,'0333-1000009','41301-1000009-1',NULL,1,0),
(16,'O+','1991-02-19',77,6,'0345-1000010','17301-1000010-1','2026-04-02',1,7),
(17,'O+','1994-10-10',90,1,'0300-1000011','42101-1000011-1','2026-10-10',1,2),
(18,'A+','1987-05-23',69,2,'0312-1000012','35202-1000012-1','2026-03-15',1,8),
(19,'AB-','1997-03-03',61,3,'0321-1000013','61101-1000013-1',NULL,1,0),
(20,'B+','1989-07-07',84,5,'0333-1000014','41301-1000014-1','2026-02-02',1,10),
(21,'O-','2000-01-15',66,6,'0345-1000015','17301-1000015-1','2026-05-05',1,1),
(22,'A+','1993-09-09',73,1,'0300-1000016','42101-1000016-1','2026-06-01',1,4),
(23,'O+','1986-12-12',79,2,'0312-1000017','35202-1000017-1','2026-04-20',1,5),
(24,'B+','1995-06-06',71,3,'0321-1000018','61101-1000018-1','2026-05-25',1,2),
(25,'A+','1990-04-18',76,5,'0333-1000019','41301-1000019-1',NULL,1,0),
(26,'AB+','1992-02-28',64,6,'0345-1000020','17301-1000020-1','2026-03-30',1,3),
(27,'O+','1998-08-16',67,1,'0300-1000021','42101-1000021-1','2026-01-10',1,1),
(28,'A-','1984-11-27',81,2,'0312-1000022','35202-1000022-1','2025-11-01',1,5),
(29,'B+','1996-10-04',74,3,'0321-1000023','61101-1000023-1',NULL,1,0),
(30,'O+','1989-03-21',85,5,'0333-1000024','41301-1000024-1','2026-02-28',1,6),
(31,'A+','1994-01-09',70,6,'0345-1000025','17301-1000025-1','2026-04-15',1,2),
(32,'B-','1991-06-30',62,1,'0300-1000026','42101-1000026-1','2025-12-25',1,3),
(33,'O-','1987-09-13',78,2,'0312-1000027','35202-1000027-1','2026-03-10',1,9),
(34,'A+','1999-05-02',68,3,'0321-1000028','61101-1000028-1',NULL,1,0),
(35,'B+','1993-07-19',72,5,'0333-1000029','41301-1000029-1','2026-01-05',1,4),
(36,'O+','1965-05-10',85,6,'0345-1000030','17301-1000030-1',NULL,1,0);

INSERT INTO blood_requests
(id, hospital_id, blood_group, units_needed, units_fulfilled, urgency, required_by, ward, notes, status, pool_size, created_at) VALUES
(1, 2,'A+',2,0,'critical',DATE_ADD(NOW(), INTERVAL 1 HOUR),'ICU','Emergency surgery','open',10,DATE_SUB(NOW(), INTERVAL 1 DAY)),
(2, 3,'B+',1,0,'urgent',  DATE_ADD(NOW(), INTERVAL 3 HOUR),'Ward 4','Post-op','open',5,DATE_SUB(NOW(), INTERVAL 2 DAY)),
(3, 4,'O+',3,0,'normal',  DATE_ADD(NOW(), INTERVAL 8 HOUR),'Ward 2',NULL,'open',5,DATE_SUB(NOW(), INTERVAL 3 DAY)),
(4, 2,'O-',2,0,'critical',DATE_ADD(NOW(), INTERVAL 2 HOUR),'ER','Road accident','open',10,DATE_SUB(NOW(), INTERVAL 4 DAY)),
(5, 5,'AB+',1,0,'urgent', DATE_ADD(NOW(), INTERVAL 5 HOUR),'Ward 1',NULL,'open',5,DATE_SUB(NOW(), INTERVAL 5 DAY)),
(6, 3,'A-',2,0,'normal',  DATE_ADD(NOW(), INTERVAL 12 HOUR),'Ward 7',NULL,'open',5,DATE_SUB(NOW(), INTERVAL 6 DAY)),
(7, 4,'B-',1,0,'critical',DATE_ADD(NOW(), INTERVAL 90 MINUTE),'ICU','Delivery complication','open',10,DATE_SUB(NOW(), INTERVAL 8 DAY)),
(8, 5,'O+',2,0,'normal',  DATE_ADD(NOW(), INTERVAL 24 HOUR),'Ward 3',NULL,'open',5,DATE_SUB(NOW(), INTERVAL 9 DAY)),
(9, 2,'A+',1,0,'urgent',  DATE_ADD(NOW(), INTERVAL 6 HOUR),'Ward 5',NULL,'open',5,DATE_SUB(NOW(), INTERVAL 10 DAY)),
(10,3,'AB-',1,0,'normal', DATE_ADD(NOW(), INTERVAL 30 HOUR),'Ward 6',NULL,'open',5,DATE_SUB(NOW(), INTERVAL 11 DAY)),
(11,2,'A+',1,1,'urgent',  DATE_SUB(NOW(), INTERVAL 10 DAY),'Ward 2',NULL,'fulfilled',5,DATE_SUB(NOW(), INTERVAL 12 DAY)),
(12,3,'B+',1,1,'normal',  DATE_SUB(NOW(), INTERVAL 14 DAY),'Ward 1',NULL,'fulfilled',5,DATE_SUB(NOW(), INTERVAL 16 DAY)),
(13,4,'O+',2,2,'critical',DATE_SUB(NOW(), INTERVAL 18 DAY),'ICU',NULL,'fulfilled',10,DATE_SUB(NOW(), INTERVAL 19 DAY)),
(14,5,'AB+',1,1,'urgent', DATE_SUB(NOW(), INTERVAL 20 DAY),'Ward 4',NULL,'fulfilled',5,DATE_SUB(NOW(), INTERVAL 22 DAY)),
(15,2,'B+',1,0,'normal',  DATE_ADD(NOW(), INTERVAL 20 HOUR),'Ward 9','Patient shifted','cancelled',5,DATE_SUB(NOW(), INTERVAL 25 DAY)),
(16,3,'O-',2,0,'urgent',  DATE_ADD(NOW(), INTERVAL 10 HOUR),'ER','Duplicate request','cancelled',5,DATE_SUB(NOW(), INTERVAL 27 DAY)),
(17,4,'A+',1,0,'normal',  DATE_SUB(NOW(), INTERVAL 30 DAY),'Ward 2',NULL,'expired',5,DATE_SUB(NOW(), INTERVAL 32 DAY)),
(18,5,'B-',1,0,'urgent',  DATE_SUB(NOW(), INTERVAL 33 DAY),'Ward 3',NULL,'expired',5,DATE_SUB(NOW(), INTERVAL 35 DAY)),
(19,2,'O+',1,0,'normal',  DATE_ADD(NOW(), INTERVAL 48 HOUR),'Ward 8',NULL,'open',5,DATE_SUB(NOW(), INTERVAL 1 HOUR)),
(20,4,'A+',2,0,'urgent',  DATE_ADD(NOW(), INTERVAL 7 HOUR),'Ward 5',NULL,'open',5,DATE_SUB(NOW(), INTERVAL 2 HOUR));

INSERT INTO request_matches (id, request_id, donor_id, score, status, decline_reason, responded_at) VALUES
(1, 1, 7, 92.50,'notified',NULL,NULL),
(2, 1, 8, 90.00,'accepted',NULL,NOW()),
(3, 1,10, 78.00,'notified',NULL,NULL),
(4, 2,11, 88.00,'notified',NULL,NULL),
(5, 2,12, 85.00,'declined','Travelling this week',NOW()),
(6, 2,15, 70.00,'notified',NULL,NULL),
(7, 3, 9, 86.00,'notified',NULL,NULL),
(8, 3,16, 84.00,'accepted',NULL,NOW()),
(9, 4,21, 91.00,'notified',NULL,NULL),
(10,11,22, 80.00,'accepted',NULL,DATE_SUB(NOW(), INTERVAL 10 DAY)),
(11,12,24, 79.00,'accepted',NULL,DATE_SUB(NOW(), INTERVAL 14 DAY)),
(12,13,23, 82.00,'accepted',NULL,DATE_SUB(NOW(), INTERVAL 18 DAY)),
(13,13,27, 81.00,'accepted',NULL,DATE_SUB(NOW(), INTERVAL 18 DAY)),
(14,14,26, 77.00,'accepted',NULL,DATE_SUB(NOW(), INTERVAL 20 DAY));

INSERT INTO donations (match_id, units, donated_on, verified_by) VALUES
(10,1,DATE_SUB(CURDATE(), INTERVAL 10 DAY),2),
(11,1,DATE_SUB(CURDATE(), INTERVAL 14 DAY),3),
(12,1,DATE_SUB(CURDATE(), INTERVAL 18 DAY),4),
(13,1,DATE_SUB(CURDATE(), INTERVAL 18 DAY),4),
(14,1,DATE_SUB(CURDATE(), INTERVAL 20 DAY),5);

INSERT INTO blood_inventory (hospital_id, blood_group, units_available)
SELECT h.user_id, g.code, FLOOR(5 + RAND() * 20)
FROM hospitals h CROSS JOIN blood_groups g
WHERE h.verification_status = 'verified';

INSERT INTO notifications (user_id, message, is_read) VALUES
(7,'New Critical request: A+ blood needed in Karachi',0),
(8,'New Critical request: A+ blood needed in Karachi',1),
(2,'Donor accepted your A+ request',0);

INSERT INTO audit_logs (user_id, action, entity, entity_id, old_value, new_value, ip_address) VALUES
(1,'hospital_verified','hospital',2,'pending','verified','127.0.0.1'),
(1,'hospital_verified','hospital',3,'pending','verified','127.0.0.1'),
(2,'request_created','blood_request',1,NULL,'open','127.0.0.1'),
(8,'match_accepted','request_match',2,'notified','accepted','127.0.0.1');