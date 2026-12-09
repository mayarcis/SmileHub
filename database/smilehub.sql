-- SmileHub database schema + sample clinic data (MySQL 8+ / MariaDB 10.4+)
-- Demo user accounts are created by install.php (passwords are hashed with PHP password_hash).

CREATE DATABASE IF NOT EXISTS smilehub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smilehub;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS login_attempts;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS doctor_schedules;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS doctors;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
 user_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 phone VARCHAR(30) NULL,
 password_hash VARCHAR(255) NULL,
 google_id VARCHAR(255) NULL UNIQUE,
 role ENUM('patient','admin','doctor') NOT NULL DEFAULT 'patient',
 preferred_language ENUM('en','ar') NOT NULL DEFAULT 'en',
 is_active BOOLEAN NOT NULL DEFAULT TRUE,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE doctors (
 doctor_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NULL UNIQUE,
 full_name VARCHAR(120) NOT NULL,
 full_name_ar VARCHAR(120) NULL,
 specialty VARCHAR(120) NOT NULL,
 specialty_ar VARCHAR(120) NULL,
 bio TEXT NULL,
 bio_ar TEXT NULL,
 photo_url VARCHAR(500) NULL,
 is_active BOOLEAN NOT NULL DEFAULT TRUE,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_doctors_user FOREIGN KEY(user_id) REFERENCES users(user_id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE services (
 service_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 service_name VARCHAR(120) NOT NULL,
 service_name_ar VARCHAR(120) NULL,
 description TEXT NULL,
 description_ar TEXT NULL,
 icon VARCHAR(40) NOT NULL DEFAULT 'bi-stars',
 price DECIMAL(10,2) NOT NULL DEFAULT 0,
 duration_minutes SMALLINT UNSIGNED NOT NULL,
 is_active BOOLEAN NOT NULL DEFAULT TRUE,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CHECK(price >= 0), CHECK(duration_minutes > 0)
) ENGINE=InnoDB;

CREATE TABLE doctor_schedules (
 schedule_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 doctor_id BIGINT UNSIGNED NOT NULL,
 day_of_week TINYINT UNSIGNED NOT NULL COMMENT '1=Monday ... 7=Sunday',
 start_time TIME NOT NULL,
 end_time TIME NOT NULL,
 is_active BOOLEAN NOT NULL DEFAULT TRUE,
 CONSTRAINT fk_schedule_doctor FOREIGN KEY(doctor_id) REFERENCES doctors(doctor_id) ON DELETE CASCADE ON UPDATE CASCADE,
 CHECK(day_of_week BETWEEN 1 AND 7), CHECK(start_time < end_time),
 INDEX idx_schedule_doctor_day(doctor_id,day_of_week,is_active)
) ENGINE=InnoDB;

CREATE TABLE appointments (
 appointment_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 patient_id BIGINT UNSIGNED NOT NULL,
 doctor_id BIGINT UNSIGNED NOT NULL,
 service_id BIGINT UNSIGNED NOT NULL,
 start_at DATETIME NOT NULL,
 end_at DATETIME NOT NULL,
 status ENUM('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
 patient_notes TEXT NULL,
 admin_notes TEXT NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_appointment_patient FOREIGN KEY(patient_id) REFERENCES users(user_id) ON DELETE RESTRICT ON UPDATE CASCADE,
 CONSTRAINT fk_appointment_doctor FOREIGN KEY(doctor_id) REFERENCES doctors(doctor_id) ON DELETE RESTRICT ON UPDATE CASCADE,
 CONSTRAINT fk_appointment_service FOREIGN KEY(service_id) REFERENCES services(service_id) ON DELETE RESTRICT ON UPDATE CASCADE,
 CHECK(start_at < end_at),
 INDEX idx_appointment_doctor_time(doctor_id,start_at,end_at,status),
 INDEX idx_appointment_patient(patient_id,created_at),
 INDEX idx_appointment_status(status)
) ENGINE=InnoDB;

CREATE TABLE contact_messages (
 message_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL,
 subject VARCHAR(190) NOT NULL,
 message TEXT NOT NULL,
 is_read BOOLEAN NOT NULL DEFAULT FALSE,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_contact_read(is_read,created_at)
) ENGINE=InnoDB;

CREATE TABLE login_attempts (
 attempt_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 email VARCHAR(190) NOT NULL,
 ip_address VARCHAR(45) NOT NULL,
 attempted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_attempts_lookup(email,ip_address,attempted_at)
) ENGINE=InnoDB;

INSERT INTO doctors(full_name,full_name_ar,specialty,specialty_ar,bio,bio_ar,photo_url) VALUES
('Dr. Adam Khalil','د. آدم خليل','General Dentistry','طب الأسنان العام','General dental care and preventive treatments.','رعاية أسنان عامة وعلاجات وقائية.','https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=800&q=85'),
('Dr. Sarah Nasser','د. سارة ناصر','Orthodontics','تقويم الأسنان','Orthodontic consultations and teeth alignment.','استشارات تقويم الأسنان وتصحيح الاصطفاف.','https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=800&q=85'),
('Dr. Omar Haddad','د. عمر حداد','Cosmetic Dentistry','تجميل الأسنان','Cosmetic dental consultations and smile care.','استشارات تجميل الأسنان والعناية بالابتسامة.','https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&w=800&q=85');

INSERT INTO services(service_name,service_name_ar,description,description_ar,icon,price,duration_minutes) VALUES
('Routine Check-up','فحص دوري','A complete oral examination and personalised advice.','فحص شامل للفم والأسنان مع نصائح مخصصة لك.','bi-search-heart',15.00,20),
('Dental Cleaning','تنظيف الأسنان','Routine professional teeth cleaning.','تنظيف احترافي دوري للأسنان واللثة.','bi-shield-check',25.00,30),
('Teeth Whitening','تبييض الأسنان','A cosmetic consultation and whitening session.','استشارة تجميلية وجلسة تبييض للأسنان.','bi-stars',80.00,60),
('Dental Filling','حشو الأسنان','Treatment for a tooth cavity.','علاج تسوس الأسنان بالحشوات.','bi-heart-pulse',40.00,45),
('Orthodontic Consultation','استشارة تقويم الأسنان','Initial consultation about braces and alignment.','استشارة أولية حول التقويم واصطفاف الأسنان.','bi-emoji-smile',20.00,30);

INSERT INTO doctor_schedules(doctor_id,day_of_week,start_time,end_time)
SELECT doctor_id, days.day_no,'09:00:00','17:00:00'
FROM doctors CROSS JOIN (
 SELECT 7 day_no UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4
) days;
