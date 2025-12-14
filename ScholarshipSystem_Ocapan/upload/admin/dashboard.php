<?php
// Fix file paths
require_once __DIR__ . '/../../../function.php';
require_admin();

// Handle approve/reject actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['app_id'];
    $action = $_POST['action'];
    $status = $action === 'approve' ? 'approved' : 'rejected';

    $stmt = $pdo->prepare('UPDATE applications SET status=? WHERE id=?');
    $stmt->execute([$status, $id]);

    header('Location: ' . $_SERVER['PHP_SELF']); // Redirect to the same page
    exit;
}

// Fetch all applications with LEFT JOIN to include missing users or scholarships
$stmt = $pdo->query(
    'SELECT a.*, u.full_name, u.email, u.program, u.gpa, s.title AS scholarship
     FROM applications a
     LEFT JOIN users u ON u.id = a.user_id
     LEFT JOIN scholarships s ON s.id = a.scholarship_id
     ORDER BY a.submitted_at DESC'
);
$apps = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../public/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h2>Applications Management</h2>
    <a href="logout.php" class="btn btn-danger mb-3">Logout</a>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Applicant</th>
                <th>Email</th>
                <th>Program</th>
                <th>GPA</th>
                <th>Scholarship</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($apps as $a): ?>
            <tr>
                <td><?= e($a['full_name'] ?? 'Unknown') ?></td>
                <td><?= e($a['email'] ?? '-') ?></td>
                <td><?= e($a['program'] ?? '-') ?></td>
                <td><?= e($a['gpa'] ?? '-') ?></td>
                <td><?= e($a['scholarship'] ?? 'No Scholarship Selected') ?></td>
                <td><?= e($a['status'] ?? 'Pending') ?></td>
                <td>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="app_id" value="<?= $a['id'] ?>">
                        <input type="hidden" name="action" value="approve">
                        <button class="btn btn-sm btn-success" <?= ($a['status'] ?? '') === 'approved' ? 'disabled' : '' ?>>Approve</button>
                    </form>

                    <form method="post" style="display:inline;">
                        <input type="hidden" name="app_id" value="<?= $a['id'] ?>">
                        <input type="hidden" name="action" value="reject">
                        <button class="btn btn-sm btn-danger" <?= ($a['status'] ?? '') === 'rejected' ? 'disabled' : '' ?>>Reject</button>
                    </form>

                    <?php if (!empty($a['document_path'])): ?>
                        <a href="../public/uploads/<?= e($a['document_path']) ?>" target="_blank" class="btn btn-sm btn-outline-info">View Doc</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>