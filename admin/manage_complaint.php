<?php 
require_once __DIR__ . '/../includes/config.php'; 

// Check admin access
if (!is_admin()) { 
    header('Location: /citylink_ui_exact/auth/login.php'); 
    exit; 
}

// Get complaint ID
$id = intval($_GET['id'] ?? 0);
$msg = '';

// Handle POST (update status)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $status = $_POST['status'] ?? 'Pending';

    $up = $mysqli->prepare("
        UPDATE complaints 
        SET status = ?, updated_at = NOW() 
        WHERE id = ?
    ");

    $up->bind_param('si', $status, $id);

    if ($up->execute()) {
        $msg = 'Updated';
    } else {
        $msg = 'DB error';
    }
}

// Fetch complaint details
$stm = $mysqli->prepare("
    SELECT c.*, u.name
    FROM complaints c
    JOIN users u ON c.user_id = u.id
    WHERE c.id = ?
");

$stm->bind_param('i', $id);
$stm->execute();
$res = $stm->get_result();
$complaint = $res->fetch_assoc();

include __DIR__ . '/../includes/header.php';
?>

<div class="container" style="margin-top:18px;">
    <h2>Manage Complaint #<?= $id ?></h2>

    <?php if ($msg): ?>
        <p class="success"><?= htmlspecialchars($msg) ?></p>
    <?php endif; ?>

    <?php if ($complaint): ?>

        <p><strong>Title:</strong> <?= htmlspecialchars($complaint['title']) ?></p>
        <p><strong>User:</strong> <?= htmlspecialchars($complaint['name']) ?></p>
        <p><strong>Description:</strong> 
            <?= nl2br(htmlspecialchars($complaint['description'])) ?>
        </p>

        <form method="post" class="card">
            <label>Status</label>
            <select name="status">
                <option <?= $complaint['status'] === 'Pending' ? 'selected' : '' ?>>
                    Pending
                </option>

                <option <?= $complaint['status'] === 'In Progress' ? 'selected' : '' ?>>
                    In Progress
                </option>

                <option <?= $complaint['status'] === 'Resolved' ? 'selected' : '' ?>>
                    Resolved
                </option>
            </select>

            <button class="btn">Update</button>
        </form>

    <?php else: ?>

        <p class="error">Not found</p>

    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
