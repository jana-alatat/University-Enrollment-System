<?php
require 'db.php';
include 'header.php';

// Add Department
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_department'])) {
    $name = $_POST['department_name'] ?? '';

    if ($name) {
        $stmt = $pdo->prepare("INSERT INTO departments (department_name) VALUES (:name)");
        $stmt->execute([':name' => $name]);
        $message = "✅ Department added successfully.";
    } else {
        $message = "❌ Department name is required.";
    }
}

// Delete Department
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM departments WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header("Location: departments.php");
    exit;
}

// Fetch Departments
$departments = $pdo->query("SELECT * FROM departments ORDER BY department_name")
                   ->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="card">
    <h2>Departments</h2>

    <?php if (!empty($message)): ?>
        <div class="alert"><?= htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="post" class="form-grid">
        <input type="hidden" name="add_department" value="1">

        <div>
            <label>Department Name *</label>
            <input type="text" name="department_name" required>
        </div>

        <div class="form-actions">
            <button type="submit">Add Department</button>
        </div>
    </form>
</section>

<section class="card">
    <h3>All Departments</h3>

    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Department Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($departments): ?>
            <?php foreach ($departments as $d): ?>
                <tr>
                    <td><?= $d['id']; ?></td>
                    <td><?= htmlspecialchars($d['department_name']); ?></td>
                    <td>
                        <a href="departments.php?delete=<?= $d['id']; ?>"
                           onclick="return confirm('Delete this department?');">
                            Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="3">No departments found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>

<?php include 'footer.php'; ?>
