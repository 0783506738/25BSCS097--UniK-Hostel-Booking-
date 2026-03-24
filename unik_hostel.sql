-- ============================================================
--  UniK Hostel Booking System — Database Setup
--  Run this in phpMyAdmin → Import tab
--  Safe to re-run: drops and recreates all tables cleanly
-- ============================================================

DROP DATABASE IF EXISTS unik_hostel;
CREATE DATABASE unik_hostel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE unik_hostel;

-- ── ADMINS ──────────────────────────────────────────────────
CREATE TABLE admins (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(120) NOT NULL,
  email      VARCHAR(120) NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,
  role       ENUM('admin','warden','bursar') DEFAULT 'admin',
  initials   VARCHAR(3),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── HOSTELS ─────────────────────────────────────────────────
CREATE TABLE hostels (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(120) NOT NULL,
  gender      ENUM('Male','Female','Mixed') NOT NULL,
  warden      VARCHAR(120),
  floors      INT DEFAULT 1,
  rooms       INT DEFAULT 0,
  location    VARCHAR(120),
  description TEXT,
  image       VARCHAR(255) DEFAULT NULL,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── ROOMS ───────────────────────────────────────────────────
CREATE TABLE rooms (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  hostel_id  INT NOT NULL,
  hostel     VARCHAR(120),
  number     VARCHAR(20) NOT NULL UNIQUE,
  type       ENUM('Single','Double','Triple','Quad') NOT NULL,
  floor      INT DEFAULT 1,
  status     ENUM('Available','Occupied') DEFAULT 'Available',
  price      INT DEFAULT 0,
  image      VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (hostel_id) REFERENCES hostels(id) ON DELETE CASCADE
);

-- ── STUDENTS ────────────────────────────────────────────────
CREATE TABLE students (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  reg        VARCHAR(30) NOT NULL UNIQUE,
  name       VARCHAR(120) NOT NULL,
  gender     ENUM('Male','Female') NOT NULL,
  dept       VARCHAR(120),
  year       INT DEFAULT 1,
  room       VARCHAR(20) DEFAULT '—',
  payment    ENUM('Paid','Unpaid') DEFAULT 'Unpaid',
  photo      VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── BOOKINGS ────────────────────────────────────────────────
CREATE TABLE bookings (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  student    VARCHAR(120) NOT NULL,
  room       VARCHAR(20)  NOT NULL,
  hostel     VARCHAR(120),
  sem        VARCHAR(30),
  checkin    DATE,
  checkout   DATE,
  status     ENUM('Pending','Confirmed','Cancelled') DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── PAYMENTS ────────────────────────────────────────────────
CREATE TABLE payments (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  student    VARCHAR(120) NOT NULL,
  amount     INT NOT NULL,
  method     ENUM('Mobile Money','Bank Transfer','Cash') DEFAULT 'Mobile Money',
  ref        VARCHAR(50),
  date       DATE,
  status     ENUM('Pending','Confirmed','Failed') DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── MAINTENANCE ─────────────────────────────────────────────
CREATE TABLE maintenance (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  room        VARCHAR(20),
  issue       VARCHAR(120),
  priority    ENUM('Low','Medium','High','Urgent') DEFAULT 'Medium',
  reporter    VARCHAR(120),
  assignee    VARCHAR(120),
  status      ENUM('Open','In Progress','Resolved') DEFAULT 'Open',
  description TEXT,
  date        DATE,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── DEMAND NOTES ────────────────────────────────────────────
CREATE TABLE demand_notes (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  ref        VARCHAR(20) NOT NULL UNIQUE,
  student    VARCHAR(120) NOT NULL,
  amount     INT NOT NULL,
  sem        VARCHAR(30),
  due_date   DATE,
  sent_on    DATE,
  status     ENUM('Sent','Paid','Cancelled') DEFAULT 'Sent',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
--  SEED DATA
-- ============================================================

-- Admins  (password for both: admin123 / warden123)
INSERT INTO admins (name, email, password, role, initials) VALUES
('Maurice Semuga', 'admin@unik.ac.ug',  '$2b$12$MZ3jqhfJp2CMauWttJkbkuyIIa.lu.To3pvEA8rgXH.yGU4cvxV5u', 'admin',  'MS'),
('Grace Nakabugo', 'grace@unik.ac.ug',  '$2b$12$U4GxEJ1.B7VMmbpLE2PuruzSTeVN0CoZqhijGEyuMTZYRKjxsQ2tu', 'warden', 'GN');

-- Hostels (images pre-loaded from uploads/hostels/)
INSERT INTO hostels (name, gender, warden, floors, rooms, location, description, image) VALUES
('St. Joseph Male Hostel', 'Male',   'Peter Ssebunya', 2, 5, 'North Wing', 'Main male hostel block',   'uploads/hostels/hostel_1.jpg'),
('Our Lady Female Hostel', 'Female', 'Grace Nakabugo', 2, 4, 'South Wing', 'Main female hostel block', 'uploads/hostels/hostel_2.jpg'),
('New Block A',            'Male',   'Peter Ssebunya', 1, 2, 'East Wing',  'New annex block A',        'uploads/hostels/hostel_3.jpg'),
('New Block B',            'Female', 'Grace Nakabugo', 1, 2, 'East Wing',  'New annex block B',        'uploads/hostels/hostel_4.jpg');

-- Rooms
INSERT INTO rooms (hostel_id, hostel, number, type, floor, status, price) VALUES
(1,'St. Joseph Male Hostel','SJ-101','Single',1,'Available',900000),
(1,'St. Joseph Male Hostel','SJ-102','Double',1,'Occupied', 600000),
(1,'St. Joseph Male Hostel','SJ-103','Quad',  1,'Available',450000),
(1,'St. Joseph Male Hostel','SJ-201','Double',2,'Available',600000),
(1,'St. Joseph Male Hostel','SJ-202','Quad',  2,'Available',450000),
(2,'Our Lady Female Hostel','OL-101','Single',1,'Available',900000),
(2,'Our Lady Female Hostel','OL-102','Double',1,'Occupied', 600000),
(2,'Our Lady Female Hostel','OL-103','Quad',  1,'Available',450000),
(2,'Our Lady Female Hostel','OL-201','Double',2,'Available',600000),
(3,'New Block A',           'NA-101','Double',1,'Available',650000),
(3,'New Block A',           'NA-102','Quad',  1,'Available',480000),
(4,'New Block B',           'NB-101','Double',1,'Occupied', 650000),
(4,'New Block B',           'NB-102','Quad',  1,'Available',480000);

-- Students
INSERT INTO students (reg, name, gender, dept, year, room, payment) VALUES
('UNiK/2022/0001','Philip Ssekandi','Male',  'Information Technology',3,'SJ-102','Paid'),
('UNiK/2023/0045','Diana Namukasa', 'Female','Nursing',               2,'OL-102','Paid'),
('UNiK/2022/0089','Brian Okello',   'Male',  'Computer Science',      3,'—',     'Unpaid'),
('UNiK/2024/0012','Sandra Nantume', 'Female','Business Admin',        1,'NB-101','Paid');

-- Bookings
INSERT INTO bookings (student, room, hostel, sem, checkin, checkout, status) VALUES
('Philip Ssekandi','SJ-102','St. Joseph',  'Semester 1','2025-08-15','2025-12-20','Confirmed'),
('Diana Namukasa', 'OL-102','Our Lady',    'Semester 1','2025-08-15','2025-12-20','Confirmed'),
('Brian Okello',   'SJ-103','St. Joseph',  'Semester 1','2025-08-15','2025-12-20','Pending'),
('Sandra Nantume', 'NB-101','New Block B', 'Full Year', '2025-08-15','2026-05-30','Confirmed'),
('James Kaggwa',   'NA-101','New Block A', 'Semester 1','2025-09-01','2026-01-15','Pending'),
('Agnes Nakato',   'OL-201','Our Lady',    'Semester 2','2026-01-20','2026-05-30','Pending');

-- Payments
INSERT INTO payments (student, amount, method, ref, date, status) VALUES
('Philip Ssekandi',600000,'Mobile Money', 'MTN-TXN-0001','2025-08-15','Confirmed'),
('Diana Namukasa', 600000,'Mobile Money', 'MTN-TXN-0002','2025-08-15','Confirmed'),
('Sandra Nantume', 650000,'Bank Transfer','UBA-TXN-0004','2025-08-16','Confirmed'),
('Brian Okello',   450000,'Mobile Money', 'MTN-TXN-0005','2025-09-01','Pending'),
('James Kaggwa',   650000,'Cash',         'CASH-0006',   '2025-09-02','Pending');

-- Maintenance
INSERT INTO maintenance (room, issue, priority, reporter, assignee, status, date) VALUES
('SJ-102','Plumbing',  'Medium','Philip Ssekandi','David Kato','Open',       '2025-08-20'),
('OL-101','Electrical','High',  'Diana Namukasa', 'David Kato','In Progress','2025-08-22');

-- Demand Notes
INSERT INTO demand_notes (ref, student, amount, sem, due_date, sent_on, status) VALUES
('DN-001','Brian Okello',450000,'Semester 1','2025-09-30','2025-09-01','Sent'),
('DN-002','James Kaggwa',650000,'Semester 1','2025-10-05','2025-09-05','Sent');

-- ============================================================
--  tbl_content — Dynamic Content Table
--  Powers: Login page feature list + Dashboard notice board
--  Task requirement: id, title, description, image_url
--  Admin can add rows in phpMyAdmin and they appear instantly.
-- ============================================================
CREATE TABLE tbl_content (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(160)  NOT NULL,
  description TEXT          NOT NULL,
  image_url   VARCHAR(255)  DEFAULT NULL,   -- FontAwesome class OR image path
  content_type ENUM('feature','notice','announcement') DEFAULT 'feature',
  icon        VARCHAR(80)   DEFAULT 'fa-star',
  sort_order  INT           DEFAULT 0,
  is_active   TINYINT(1)    DEFAULT 1,
  created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
);

-- ── Seed: Login page feature bullets (content_type = 'feature') ─────────
INSERT INTO tbl_content (title, description, image_url, content_type, icon, sort_order) VALUES
('Hostel Management',    'Manage all hostel blocks with photos, wardens and room counts',       NULL, 'feature', 'fa-building',         1),
('Student Records',      'Add, edit, search and delete student profiles with photo upload',     NULL, 'feature', 'fa-user-graduate',    2),
('Room Booking',         'Book rooms on behalf of students and approve or reject requests',     NULL, 'feature', 'fa-calendar-check',   3),
('Payments & Receipts',  'Record payments, verify transfers and generate printable receipts',   NULL, 'feature', 'fa-money-bill-wave',  4),
('Maintenance Tracking', 'Log, assign and resolve hostel maintenance issues by priority',       NULL, 'feature', 'fa-tools',            5),
('Demand Notes',         'Auto-generate and send accommodation fee demand notices to students', NULL, 'feature', 'fa-file-invoice',     6);

-- ── Seed: Dashboard notice board (content_type = 'notice') ──────────────
INSERT INTO tbl_content (title, description, image_url, content_type, icon, sort_order) VALUES
('Semester 1 Bookings Open',    'Accommodation bookings for Semester 1 2025/2026 are now open. Students should book early to secure preferred rooms.',         NULL, 'notice', 'fa-bell',          1),
('Fee Payment Deadline',        'All students must clear hostel fees by 30th September 2025. Unpaid students risk losing their room allocation.',              NULL, 'notice', 'fa-exclamation-triangle', 2),
('Maintenance Day — Block A',   'Scheduled maintenance in New Block A on Saturday 5th October. Students in NA-101 and NA-102 should plan accordingly.',        NULL, 'notice', 'fa-tools',         3),
('Welcome Back Students',       'The University of Kisubi warmly welcomes all returning and new students for the 2025/2026 academic year. IN VIRTUE WE EDUCATE.', NULL, 'notice', 'fa-heart',      4);
