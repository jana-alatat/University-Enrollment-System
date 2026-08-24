-- SQL/procedures.sql
USE university_enrollment;

DELIMITER $$

CREATE PROCEDURE add_student(
    IN p_num  VARCHAR(20),
    IN p_name VARCHAR(100),
    IN p_email VARCHAR(100)
)
BEGIN
    INSERT INTO students(student_number, full_name, email)
    VALUES (p_num, p_name, p_email);
END$$


CREATE PROCEDURE enroll_student(
    IN p_student_id INT,
    IN p_course_id  INT,
    IN p_semester_id INT,
    IN p_grade DECIMAL(5,2)
)
BEGIN
    INSERT INTO enrollments(student_id, course_id, semester_id, grade)
    VALUES (p_student_id, p_course_id, p_semester_id, p_grade);
END$$


CREATE PROCEDURE delete_course_safe(IN p_course_id INT)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION 
    BEGIN
        ROLLBACK;
    END;

    START TRANSACTION;

        DELETE FROM enrollments WHERE course_id = p_course_id;
        DELETE FROM courses     WHERE id        = p_course_id;

    COMMIT;
END$$


CREATE PROCEDURE delete_student_safe(IN p_student_id INT)
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
    END;

    START TRANSACTION;

        DELETE FROM enrollments WHERE student_id = p_student_id;
        DELETE FROM students    WHERE id         = p_student_id;

    COMMIT;
END$$

DELIMITER ;
