-- DATA/insertData.sql
USE university_enrollment;

--departments
INSERT INTO departments(department_name) VALUES
('Computer Science'),
('Engineering'),
('Business'),
('Mathematics'),
('Arts');

--semesters
INSERT INTO semesters(semester_name, year) VALUES
('Fall', 2024),
('Spring', 2025),
('Summer', 2025);

--students
INSERT INTO students(student_number, full_name, email) VALUES
('110510', 'Jana Al Atat', 'jana.alatat@uni.com'),
('110511', 'Ali Sibaii', 'ali.sibaii@uni.com'),
('110512', 'Abbass Al Hourani', 'abbass.hourani@uni.com');

--courses
INSERT INTO courses(course_code, course_name, credits, department_id) VALUES
('CS101', 'Programming I', 3, 1),
('CS201', 'Database Systems', 3, 1),
('CS301', 'Operating Systems', 3, 1),
('ENG101', 'Introduction to Engineering', 2, 2),
('BUS101', 'Principles of Management', 3, 3),
('MATH201', 'Calculus II', 4, 4),
('ART105', 'Introduction to Design', 2, 5);

--enrollments
--since we don't know the auto-generated IDs, we use subqueries to get them
-- Jana (110510)
INSERT INTO enrollments(student_id, course_id, semester_id, grade)
SELECT s.id, c.id, sem.id, 95
FROM students s, courses c, semesters sem
WHERE s.student_number = '110510'
    AND c.course_code = 'CS101'
    AND sem.semester_name = 'Fall' 
    AND sem.year = 2024;

INSERT INTO enrollments(student_id, course_id, semester_id, grade)
SELECT s.id, c.id, sem.id, 92
FROM students s, courses c, semesters sem
WHERE s.student_number = '110510'
    AND c.course_code = 'CS201'
    AND sem.semester_name = 'Spring'
    AND sem.year = 2025;

INSERT INTO enrollments(student_id, course_id, semester_id, grade)
SELECT s.id, c.id, sem.id, 88
FROM students s, courses c, semesters sem
WHERE s.student_number = '110510'
    AND c.course_code = 'CS301'
    AND sem.semester_name = 'Spring'
    AND sem.year = 2025;

-- Ali (110511)
INSERT INTO enrollments(student_id, course_id, semester_id, grade)
SELECT s.id, c.id, sem.id, 90
FROM students s, courses c, semesters sem
WHERE s.student_number = '110511'
    AND c.course_code = 'CS101'
    AND sem.semester_name = 'Fall'
    AND sem.year = 2024;

INSERT INTO enrollments(student_id, course_id, semester_id, grade)
SELECT s.id, c.id, sem.id, 85
FROM students s, courses c, semesters sem
WHERE s.student_number = '110511'
    AND c.course_code = 'ENG101'
    AND sem.semester_name = 'Spring'
    AND sem.year = 2025;

-- Abbass (110512)
INSERT INTO enrollments(student_id, course_id, semester_id, grade)
SELECT s.id, c.id, sem.id, 78
FROM students s, courses c, semesters sem
WHERE s.student_number = '110512'
    AND c.course_code = 'CS201'
    AND sem.semester_name = 'Fall'
    AND sem.year = 2024;

INSERT INTO enrollments(student_id, course_id, semester_id, grade)
SELECT s.id, c.id, sem.id, 88
FROM students s, courses c, semesters sem
WHERE s.student_number = '110512'
    AND c.course_code = 'MATH201'
    AND sem.semester_name = 'Spring'
    AND sem.year = 2025;
