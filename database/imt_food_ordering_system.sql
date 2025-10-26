
CREATE DATABASE IF NOT EXISTS imt_food_ordering_system;
USE imt_food_ordering_system;
CREATE TABLE IF NOT EXISTS admins ( id INT AUTO_INCREMENT PRIMARY KEY, admin_name VARCHAR(150), email VARCHAR(150) UNIQUE, password VARCHAR(255) );
CREATE TABLE IF NOT EXISTS students ( id INT AUTO_INCREMENT PRIMARY KEY, student_name VARCHAR(150), reg_no VARCHAR(100) UNIQUE, department VARCHAR(100), email VARCHAR(150), date_registered DATETIME DEFAULT CURRENT_TIMESTAMP );
CREATE TABLE IF NOT EXISTS foods ( id INT AUTO_INCREMENT PRIMARY KEY, food_name VARCHAR(150), description TEXT, price DECIMAL(10,2), image VARCHAR(255), date_added DATETIME DEFAULT CURRENT_TIMESTAMP );
CREATE TABLE IF NOT EXISTS cart ( id INT AUTO_INCREMENT PRIMARY KEY, student_id INT, food_id INT, quantity INT DEFAULT 1, date_added DATETIME DEFAULT CURRENT_TIMESTAMP );
CREATE TABLE IF NOT EXISTS orders ( id INT AUTO_INCREMENT PRIMARY KEY, student_id INT, food_id INT, quantity INT, total_price DECIMAL(10,2), order_status VARCHAR(50) DEFAULT 'pending', order_date DATETIME DEFAULT CURRENT_TIMESTAMP );
CREATE TABLE IF NOT EXISTS messages ( id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(150), email VARCHAR(150), subject VARCHAR(255), message TEXT, created_at DATETIME );
INSERT INTO admins (admin_name,email,password) VALUES ('AmarachiAdmin','ilokaamarachi060@gmail.com','admin123');
INSERT INTO students (student_name,reg_no,department,email) VALUES ('Test Student','imt2021/001','Computer Science','student@example.com');
INSERT INTO foods (food_name,description,price,image) VALUES ('Rice','A delicious plate of white rice with stew',1200,'rice.jpg'),('Fried Rice','Well-spiced fried rice with mixed vegetables',1500,'fried_rice.jpg'),('Noodles','Tasty instant noodles with egg and vegetables',1000,'noodles.jpg'),('Swallow','Fufu served with rich vegetable soup',1200,'swallow.jpg'),('Chicken','Well-seasoned fried chicken',1200,'chicken.jpg'),('Salad','Fresh vegetable salad with creamy dressing',1500,'salad.jpg'),('Beef','Tender, juicy beef served hot',500,'beef.jpg');
