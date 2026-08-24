-- SQL/functions.sql
USE university_enrollment;

DELIMITER $$

CREATE FUNCTION get_student_avg(p_id INT)
RETURNS DECIMAL(5,2)
DETERMINISTIC
BEGIN
    DECLARE avg_val DECIMAL(5,2);
    SELECT AVG(grade) INTO avg_val
    FROM enrollments
    WHERE student_id = p_id;
    RETURN avg_val;
END$$

CREATE FUNCTION total_courses()
RETURNS INT
DETERMINISTIC
BEGIN
    DECLARE c INT;
    SELECT COUNT(*) INTO c FROM courses;
    RETURN c;
END$$

CREATE FUNCTION student_exists(p_num VARCHAR(20))
RETURNS BOOLEAN
DETERMINISTIC
BEGIN
    DECLARE c INT;
    SELECT COUNT(*) INTO c 
    FROM students 
    WHERE student_number = p_num;
    RETURN c > 0;
END$$

DELIMITER ;
