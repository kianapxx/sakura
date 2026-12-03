CREATE DATABASE IF NOT EXISTS sakura CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sakura;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS site_visits; DROP TABLE IF EXISTS appointments; DROP TABLE IF EXISTS services; DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS=1;
CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,email VARCHAR(190) NOT NULL UNIQUE,phone VARCHAR(40) NOT NULL,password_hash VARCHAR(255) NOT NULL,role ENUM('client','admin') NOT NULL DEFAULT 'client',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB;
CREATE TABLE services (id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL,category VARCHAR(60) NOT NULL,price INT NOT NULL,description TEXT) ENGINE=InnoDB;
CREATE TABLE appointments (id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,service_id INT NOT NULL,master_name VARCHAR(100) NOT NULL,appointment_date DATE NOT NULL,appointment_time TIME NOT NULL,status ENUM('Ожидает','Подтверждена','Выполнена','Отменена') NOT NULL DEFAULT 'Ожидает',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(user_id) REFERENCES users(id),FOREIGN KEY(service_id) REFERENCES services(id),UNIQUE KEY uq_master_time(master_name,appointment_date,appointment_time)) ENGINE=InnoDB;
INSERT INTO users(id,name,email,phone,password_hash,role) VALUES
(1,'Администратор SAKURA','admin@sakura.ru','+7 900 000-00-00','$2y$12$sAoebLuBCCeQUzpULwGbA.xiJKsZpAPJhNbPwghvy29/Ss1Fyaudi','admin'),
(2,'Анастасия Иванова','client@sakura.ru','+7 999 000-00-01','$2y$12$D0MLSs.Fabr3cZ2bnqY.X.5SYtO0RfATmzZzJ8vB9TnyUNsjR2mo2','client'),
(3,'Елена Смирнова','elena@sakura.ru','+7 999 000-00-02','$2y$12$D0MLSs.Fabr3cZ2bnqY.X.5SYtO0RfATmzZzJ8vB9TnyUNsjR2mo2','client');
INSERT INTO services(id,name,category,price,description) VALUES
(1,'Маникюр с покрытием','Маникюр',1500,'Маникюр с однотонным покрытием'),(2,'Комби','Маникюр',1500,'Комбинированный маникюр'),(3,'Hard дизайн','Маникюр',2000,'Сложный дизайн ногтей'),(4,'Стрижка','Парикмахерские услуги',1500,'Стрижка и укладка'),(5,'Однотонное окрашивание','Парикмахерские услуги',2000,'Окрашивание в один тон'),(6,'Необычное окрашивание','Парикмахерские услуги',3000,'Сложное окрашивание'),(7,'Снятие покрытия','Маникюр',300,'Снятие старого покрытия');
INSERT INTO appointments(id,user_id,service_id,master_name,appointment_date,appointment_time,status) VALUES
(1,2,1,'Марина','2026-12-02','10:00','Подтверждена'),(2,3,2,'Кира','2026-12-02','12:00','Ожидает'),(3,2,4,'Лея','2026-12-02','14:00','Подтверждена'),(4,3,5,'Женя','2026-12-03','16:00','Ожидает'),(5,2,3,'Марина','2026-12-03','18:00','Подтверждена');
-- Демо-доступ: admin@sakura.ru / admin123; client@sakura.ru / client123.

CREATE TABLE site_visits (
 id INT AUTO_INCREMENT PRIMARY KEY,
 page VARCHAR(120) NOT NULL,
 visitor_hash CHAR(64) NOT NULL,
 visited_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_site_visits_date (visited_at)
) ENGINE=InnoDB;
