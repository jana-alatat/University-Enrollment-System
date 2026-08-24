-- SQL/triggers.sql
USE university_enrollment;

DELIMITER $$

CREATE TRIGGER trg_grade_limit_insert
BEFORE INSERT ON enrollments
FOR EACH ROW
BEGIN
    IF NEW.grade IS NOT NULL AND NEW.grade > 100 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Grade cannot exceed 100';
    END IF;
END$$

CREATE TRIGGER trg_grade_limit_update
BEFORE UPDATE ON enrollments
FOR EACH ROW
BEGIN
    IF NEW.grade IS NOT NULL AND NEW.grade < 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Grade cannot be negative';
    END IF;
END$$

CREATE TRIGGER trg_auto_email
BEFORE INSERT ON students
FOR EACH ROW
BEGIN
    IF NEW.email IS NULL OR NEW.email = '' THEN
        SET NEW.email = CONCAT(NEW.student_number, '@uni.com');
    END IF;
END$$

DELIMITER ;
