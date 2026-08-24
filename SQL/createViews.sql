-- SQL/createViews.sql
USE university_enrollment;

CREATE VIEW v_enrollments AS
SELECT 
    e.id               AS enrollment_id,
    s.student_number,
    s.full_name        AS student_name,
    c.course_code,
    c.course_name,
    d.department_name,
    sem.semester_name,
    sem.year,
    e.grade,
    e.enrolled_at
FROM enrollments e, students s, courses c, departments d, semesters sem
WHERE e.student_id   = s.id
	AND e.course_id    = c.id
	AND c.department_id = d.id
	AND e.semester_id  = sem.id;


CREATE VIEW v_student_avg AS
SELECT 
    s.id AS student_id,
    s.student_number,
    s.full_name,
    AVG(e.grade)  AS avg_grade,
    COUNT(e.id)   AS courses_count
FROM students s, enrollments e
WHERE e.student_id = s.id
GROUP BY s.id, s.student_number, s.full_name;


CREATE VIEW v_department_courses AS
SELECT 
    d.id AS department_id,
    d.department_name,
    COUNT(c.id) AS courses_count
FROM departments d, courses c
WHERE c.department_id = d.id
GROUP BY d.id, d.department_name;
