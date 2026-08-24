-- SQL/security.sql
USE university_enrollment;

DROP USER IF EXISTS 'admin_user'@'localhost';
DROP USER IF EXISTS 'staff_user'@'localhost';
DROP USER IF EXISTS 'student_user'@'localhost';

CREATE USER 'admin_user'@'localhost' IDENTIFIED BY '1234';
GRANT ALL PRIVILEGES ON university_enrollment.* TO 'admin_user'@'localhost';

CREATE USER 'staff_user'@'localhost' IDENTIFIED BY '1234';
GRANT SELECT, INSERT, UPDATE ON university_enrollment.* TO 'staff_user'@'localhost';

CREATE USER 'student_user'@'localhost' IDENTIFIED BY '1234';
GRANT SELECT ON university_enrollment.* TO 'student_user'@'localhost';

