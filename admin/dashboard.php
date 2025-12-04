<?php 
require_once __DIR__ . '/../includes/config.php'; 

if (!is_admin()) { 
    header('Location: /citylink_ui_exact/auth/login.php'); 
    exit; 
}

include __DIR__ . '/../includes/header.php';

$stm = $mysqli->prepare("
    SELECT 
        c.id,
        c.title,
        c.status,
        u.name
    FROM complaints c 
    JOIN users u ON c.user_id = u.id 
    ORDER BY c.created_at DESC
");

$stm->execute();
$res = $stm->get_result();
?>

<div class="container" style="margin-top:18px;">
    <h2>Admin Dashboard</h2>

    <table class="table">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>User</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php while ($r = $res->fetch_assoc()): ?>
            <tr>
                <td><?= $r['id'] ?></td>
                <td><?= htmlspecialchars($r['title']) ?></td>
                <td><?= htmlspecialchars($r['name']) ?></td>
                <td><?= $r['status'] ?></td>
                <td>
                    <a href="manage_complaint.php?id=<?= $r['id'] ?>">
                        Manage
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
