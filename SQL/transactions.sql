-- SQL/transactions.sql
USE university_enrollment;

START TRANSACTION;
    INSERT INTO students(student_number, full_name, email)
    VALUES ('110513', 'Farah', 'farah@gmail.com');
    INSERT INTO enrollments(student_id, course_id, semester_id, grade)
    VALUES (LAST_INSERT_ID(), 2, 2, 70);
COMMIT;

START TRANSACTION;
    INSERT INTO students(student_number, full_name, email)
    VALUES ('110516', 'Zahraa', 'zahraa@gmail.com');
    INSERT INTO enrollments(student_id, course_id, semester_id, grade)
    VALUES (LAST_INSERT_ID(), 1, 3, 50);
COMMIT;

START TRANSACTION;
INSERT INTO students(student_number, full_name, email)
VALUES ('110515', 'Omar', 'omar@gmail.com');
INSERT INTO enrollments(student_id, course_id, semester_id, grade)
VALUES (LAST_INSERT_ID(), 3, 1, 90);
COMMIT;
