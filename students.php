<?php
require 'db.php';
include 'header.php';

// ==========================
// Add student
// ==========================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_student'])) {
    $number = $_POST['student_number'] ?? '';
    $name   = $_POST['full_name'] ?? '';
    $email  = $_POST['email'] ?? null;

    if ($number && $name) {
        $stmt = $pdo->prepare("
            INSERT INTO students (student_number, full_name, email)
            VALUES (:num, :name, :email)
        ");
        $stmt->execute([
            ':num'   => $number,
            ':name'  => $name,
            ':email' => $email
        ]);
        $message = "✅ Student added successfully.";
    } else {
        $message = "❌ Student Number and Name are required.";
    }
}

// ==========================
// Fetch students + AVG
// ==========================
$students = $pdo->query("
    SELECT 
        s.*,
        get_student_avg(s.id) AS avg_grade
    FROM students s
    ORDER BY s.full_name
")->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="card">
    <h2>Students</h2>

    <?php if (!empty($message)): ?>
        <div class="alert"><?= htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="post" class="form-grid">
        <input type="hidden" name="add_student" value="1">

        <div>
            <label>Student Number *</label>
            <input type="text" name="student_number" required>
        </div>

        <div>
            <label>Full Name *</label>
            <input type="text" name="full_name" required>
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email">
        </div>

        <div class="form-actions">
            <button type="submit">Add Student</button>
        </div>
    </form>
</section>

<section class="card">
    <h3>All Students</h3>

    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Student Number</th>
                <th>Name</th>
                <th>Email</th>
                <th>Average</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($students): ?>
            <?php foreach ($students as $s): ?>
                <tr>
                    <td><?= $s['id']; ?></td>
                    <td><?= htmlspecialchars($s['student_number']); ?></td>
                    <td><?= htmlspecialchars($s['full_name']); ?></td>
                    <td><?= htmlspecialchars($s['email']); ?></td>
                    <td><?= $s['avg_grade'] !== null ? round($s['avg_grade'], 2) : '—'; ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5">No students found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>

<?php include 'footer.php'; ?>
