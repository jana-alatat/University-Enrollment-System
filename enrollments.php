<?php
require 'db.php';
include 'header.php';

// ==========================
// Fetch students, courses, semesters
// ==========================
$students = $pdo->query("
    SELECT id, student_number, full_name 
    FROM students 
    ORDER BY full_name
")->fetchAll(PDO::FETCH_ASSOC);

$courses  = $pdo->query("
    SELECT id, course_code, course_name 
    FROM courses 
    ORDER BY course_code
")->fetchAll(PDO::FETCH_ASSOC);

$semesters = $pdo->query("
    SELECT * FROM semesters ORDER BY year DESC
")->fetchAll(PDO::FETCH_ASSOC);

// ==========================
// Add enrollment
// ==========================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_enrollment'])) {

    $student_id  = $_POST['student_id'] ?? '';
    $course_id   = $_POST['course_id'] ?? '';
    $semester_id = $_POST['semester_id'] ?? '';
    $grade       = $_POST['grade'] !== '' ? $_POST['grade'] : null;

    if ($student_id && $course_id && $semester_id) {

        $stmt = $pdo->prepare("
            INSERT INTO enrollments (student_id, course_id, semester_id, grade)
            VALUES (:student, :course, :semester, :grade)
        ");
        $stmt->execute([
            ':student'  => $student_id,
            ':course'   => $course_id,
            ':semester' => $semester_id,
            ':grade'    => $grade
        ]);

        $message = "✅ Enrollment added successfully.";

    } else {
        $message = "❌ Student, Course and Semester are required.";
    }
}

// ==========================
// Fetch enrollments (NO VIEW)
// ==========================
$enrollments = $pdo->query("
    SELECT 
        s.student_number,
        s.full_name AS student_name,
        c.course_code,
        c.course_name,
        e.grade,
        sem.semester_name,
        sem.year,
        e.enrolled_at
    FROM enrollments e
    JOIN students s  ON e.student_id  = s.id
    JOIN courses c   ON e.course_id   = c.id
    JOIN semesters sem ON e.semester_id = sem.id
    ORDER BY e.enrolled_at DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="card">
    <h2>Enrollments</h2>

    <?php if (!empty($message)): ?>
        <div class="alert"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="post" class="form-grid">
        <input type="hidden" name="add_enrollment" value="1">

        <!-- Student -->
        <div>
            <label>Student *</label>
            <select name="student_id" required>
                <option value="">-- select student --</option>
                <?php foreach ($students as $s): ?>
                    <option value="<?= $s['id']; ?>">
                        <?= htmlspecialchars($s['student_number'] . ' - ' . $s['full_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Course -->
        <div>
            <label>Course *</label>
            <select name="course_id" required>
                <option value="">-- select course --</option>
                <?php foreach ($courses as $c): ?>
                    <option value="<?= $c['id']; ?>">
                        <?= htmlspecialchars($c['course_code'] . ' - ' . $c['course_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Semester -->
        <div>
            <label>Semester *</label>
            <select name="semester_id" required>
                <option value="">-- select semester --</option>
                <?php foreach ($semesters as $sem): ?>
                    <option value="<?= $sem['id']; ?>">
                        <?= htmlspecialchars($sem['semester_name'] . ' ' . $sem['year']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Grade -->
        <div>
            <label>Grade (optional)</label>
            <input type="number" name="grade" min="0" max="100" step="0.01">
        </div>

        <div class="form-actions">
            <button type="submit">Add Enrollment</button>
        </div>
    </form>
</section>

<section class="card">
    <h3>All Enrollments</h3>
    <table class="data-table">
        <thead>
        <tr>
            <th>Student #</th>
            <th>Name</th>
            <th>Course</th>
            <th>Semester</th>
            <th>Grade</th>
            <th>Enrolled At</th>
        </tr>
        </thead>
        <tbody>
        <?php if ($enrollments): ?>
            <?php foreach ($enrollments as $e): ?>
                <tr>
                    <td><?= htmlspecialchars($e['student_number']); ?></td>
                    <td><?= htmlspecialchars($e['student_name']); ?></td>
                    <td><?= htmlspecialchars($e['course_code'] . ' - ' . $e['course_name']); ?></td>
                    <td><?= htmlspecialchars($e['semester_name'] . ' ' . $e['year']); ?></td>
                    <td><?= htmlspecialchars($e['grade']); ?></td>
                    <td><?= htmlspecialchars($e['enrolled_at']); ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6">No enrollments found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>

<?php include 'footer.php'; ?>
