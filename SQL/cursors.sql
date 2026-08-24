-- SQL/cursors.sql
USE university_enrollment;

DELIMITER $$

CREATE PROCEDURE cursor_students()
BEGIN
    DECLARE done INT DEFAULT 0;
    DECLARE sname VARCHAR(100);

    DECLARE cur CURSOR FOR 
        SELECT full_name FROM students;

    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1;

    OPEN cur;

    read_loop: LOOP
        FETCH cur INTO sname;
        IF done = 1 THEN
            LEAVE read_loop;
        END IF;

        SELECT sname AS student_name;
    END LOOP;

    CLOSE cur;
END$$

CREATE PROCEDURE cursor_courses()
BEGIN
    DECLARE done INT DEFAULT 0;
    DECLARE cname VARCHAR(100);

    DECLARE cur CURSOR FOR 
        SELECT course_name FROM courses;

    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1;

    OPEN cur;

    read_loop: LOOP
        FETCH cur INTO cname;
        IF done = 1 THEN
            LEAVE read_loop;
        END IF;

        SELECT cname AS course_name;
    END LOOP;

    CLOSE cur;
END$$

CREATE PROCEDURE cursor_enrollments()
BEGIN
    DECLARE done INT DEFAULT 0;
    DECLARE g DECIMAL(5,2);

    DECLARE cur CURSOR FOR 
        SELECT grade FROM enrollments;

    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1;

    OPEN cur;

    read_loop: LOOP
        FETCH cur INTO g;
        IF done = 1 THEN
            LEAVE read_loop;
        END IF;

        SELECT g AS grade_value;
    END LOOP;

    CLOSE cur;
END$$

DELIMITER ;
