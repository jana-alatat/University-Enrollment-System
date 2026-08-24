<?php
require 'db.php';
include 'header.php';

// ==========================
// Fetch Departments
// ==========================
$departments = $pdo->query("
    SELECT * 
    FROM departments 
    ORDER BY department_name
")->fetchAll(PDO::FETCH_ASSOC);

// ==========================
// ✅ Add Course
// ==========================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_course'])) {

    $course_code   = $_POST['course_code'] ?? '';
    $course_name   = $_POST['course_name'] ?? '';
    $credits       = $_POST['credits'] ?? '';
    $department_id = $_POST['department_id'] ?? '';

    if ($course_code && $course_name && $credits && $department_id) {

        try {
            $stmt = $pdo->prepare("
                INSERT INTO courses (course_code, course_name, credits, department_id)
                VALUES (:code, :name, :credits, :dept)
            ");
            $stmt->execute([
                ':code'    => $course_code,
                ':name'    => $course_name,
                ':credits' => $credits,
                ':dept'    => $department_id
            ]);

            $message = "✅ Course added successfully.";

        } catch (Exception $e) {
            $message = "❌ Error adding course: " . $e->getMessage();
        }

    } else {
        $message = "❌ All fields are required.";
    }
}

// ==========================
// ✅ ✅ ✅ Delete Course using DATABASE PROCEDURE
// ==========================
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    try {
        // Call stored procedure (handles transaction inside DB)
        $stmt = $pdo->prepare("CALL delete_course_safe(:id)");
        $stmt->execute([':id' => $id]);

        header("Location: courses.php");
        exit;

    } catch (Exception $e) {
        $message = "❌ Delete failed: " . $e->getMessage();
    }
}

// ==========================
// Fetch all courses with department name
// ==========================
$courses = $pdo->query("
    SELECT c.*, d.department_name
    FROM courses c
    LEFT JOIN departments d ON c.department_id = d.id
    ORDER BY c.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="card">
    <h2>Courses</h2>

    <?php if (!empty($message)): ?>
        <div class="alert"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <!-- ✅ Add Course Form -->
    <form method="post" class="form-grid">
        <input type="hidden" name="add_course" value="1">

        <div>
            <label>Course Code *</label>
            <input type="text" name="course_code" required>
        </div>

        <div>
            <label>Course Name *</label>
            <input type="text" name="course_name" required>
        </div>

        <div>
            <label>Credits *</label>
            <input type="number" name="credits" min="1" max="10" required>
        </div>

        <div>
            <label>Department *</label>
            <select name="department_id" required>
                <option value="">-- select department --</option>
                <?php foreach ($departments as $d): ?>
                    <option value="<?= $d['id']; ?>">
                        <?= htmlspecialchars($d['department_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit">Add Course</button>
        </div>
    </form>
</section>

<!-- ✅ Courses Table -->
<section class="card">
    <h3>All Courses</h3>

    <table class="data-table">
        <thead>
        <tr>
            <th>#</th>
            <th>Code</th>
            <th>Course Name</th>
            <th>Credits</th>
            <th>Department</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>

        <?php if ($courses): ?>
            <?php foreach ($courses as $c): ?>
                <tr>
                    <td><?= $c['id']; ?></td>
                    <td><?= htmlspecialchars($c['course_code']); ?></td>
                    <td><?= htmlspecialchars($c['course_name']); ?></td>
                    <td><?= htmlspecialchars($c['credits']); ?></td>
                    <td><?= htmlspecialchars($c['department_name']); ?></td>
                    <td>
                        <a href="courses.php?delete=<?= $c['id']; ?>"
                           onclick="return confirm('Delete this course?');">
                            Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6">No courses found.</td></tr>
        <?php endif; ?>

        </tbody>
    </table>
</section>

<?php include 'footer.php'; ?>
