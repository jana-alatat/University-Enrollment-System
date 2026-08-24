<?php
require 'db.php';
include 'header.php';

// Add Semester
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_semester'])) {
    $name = $_POST['semester_name'] ?? '';
    $year = $_POST['year'] ?? '';

    if ($name && $year) {
        $stmt = $pdo->prepare("
            INSERT INTO semesters (semester_name, year)
            VALUES (:name, :year)
        ");
        $stmt->execute([
            ':name' => $name,
            ':year' => $year
        ]);
        $message = "✅ Semester added successfully.";
    } else {
        $message = "❌ Semester name and year are required.";
    }
}

// Delete Semester
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM semesters WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header("Location: semesters.php");
    exit;
}

// Fetch Semesters
$semesters = $pdo->query("SELECT * FROM semesters ORDER BY year DESC")
                 ->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="card">
    <h2>Semesters</h2>

    <?php if (!empty($message)): ?>
        <div class="alert"><?= htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="post" class="form-grid">
        <input type="hidden" name="add_semester" value="1">

        <div>
            <label>Semester Name *</label>
            <input type="text" name="semester_name" placeholder="Fall / Spring" required>
        </div>

        <div>
            <label>Year *</label>
            <input type="number" name="year" min="2020" max="2100" required>
        </div>

        <div class="form-actions">
            <button type="submit">Add Semester</button>
        </div>
    </form>
</section>

<section class="card">
    <h3>All Semesters</h3>

    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Semester</th>
                <th>Year</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($semesters): ?>
            <?php foreach ($semesters as $s): ?>
                <tr>
                    <td><?= $s['id']; ?></td>
                    <td><?= htmlspecialchars($s['semester_name']); ?></td>
                    <td><?= htmlspecialchars($s['year']); ?></td>
                    <td>
                        <a href="semesters.php?delete=<?= $s['id']; ?>"
                           onclick="return confirm('Delete this semester?');">
                            Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">No semesters found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>

<?php include 'footer.php'; ?>
