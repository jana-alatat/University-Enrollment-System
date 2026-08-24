-- SQL/createIndexes.sql
USE university_enrollment;

-- Students indexes
CREATE INDEX idx_student_number ON students(student_number);
CREATE INDEX idx_student_email   ON students(email);

-- Courses indexes
CREATE INDEX idx_course_code       ON courses(course_code);
CREATE INDEX idx_course_department ON courses(department_id);

-- Enrollments indexes
CREATE INDEX idx_enr_student  ON enrollments(student_id);
CREATE INDEX idx_enr_course   ON enrollments(course_id);
CREATE INDEX idx_enr_semester ON enrollments(semester_id);


-- A unique index is automatically created on students.student_number and courses.course_code due to the UNIQUE constraint.

-- Additional non-unique indexes were created on students.email, courses.course_name, and courses.course_code to speed up search queries and reporting.

-- Foreign key constraints on enrollments.student_id, enrollments.course_id, and enrollments.semester_id automatically generate supporting indexes used for joins.