<?php 
require 'db.php'; 
include 'header.php'; 

// ✅ Count Students
$students_count = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();

// ✅ Count Courses
$courses_count = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();

// ✅ Count Enrollments
$enrollments_count = $pdo->query("SELECT COUNT(*) FROM enrollments")->fetchColumn();

// ✅ Latest 5 students 
$latest_students = $pdo->query("
    SELECT student_number, full_name, email, created_at
    FROM students 
    ORDER BY id DESC 
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

// ✅ Latest 5 enrollments 
$latest_enrollments = $pdo->query("
    SELECT 
        s.full_name,
        c.course_code,
        c.course_name,
        e.grade,
        e.enrolled_at
    FROM enrollments e
    JOIN students s ON e.student_id = s.id
    JOIN courses c ON e.course_id = c.id
    ORDER BY e.enrolled_at DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="dashboard">

    <!-- ✅ Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <h3><?php echo $students_count; ?></h3>
            <p>Total Students</p>
        </div>

        <div class="stat-card">
            <h3><?php echo $courses_count; ?></h3>
            <p>Total Courses</p>
        </div>

        <div class="stat-card">
            <h3><?php echo $enrollments_count; ?></h3>
            <p>Total Enrollments</p>
        </div>
    </div>

    <!-- ✅ Tables -->
    <div class="tables-grid">

        <!-- ✅ Latest Students -->
        <div class="table-card">
            <h3>Latest Students</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Student #</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($latest_students as $s): ?>
                    <tr>
                        <td><?php echo $s['student_number']; ?></td>
                        <td><?php echo $s['full_name']; ?></td>
                        <td><?php echo $s['email']; ?></td>
                        <td><?php echo $s['created_at']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- ✅ Latest Enrollments -->
        <div class="table-card">
            <h3>Latest Enrollments</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Grade</th>
                        <th>Enrolled At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($latest_enrollments as $e): ?>
                    <tr>
                        <td><?php echo $e['full_name']; ?></td>
                        <td><?php echo $e['course_code']; ?> - <?php echo $e['course_name']; ?></td>
                        <td><?php echo $e['grade']; ?></td>
                        <td><?php echo $e['enrolled_at']; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

<?php include 'footer.php'; ?>
