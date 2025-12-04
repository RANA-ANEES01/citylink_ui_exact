<?php require_once __DIR__.'/../includes/config.php'; require_login();
$uid=$_SESSION['user_id']; $stm=$mysqli->prepare('SELECT id,title,category,status,created_at,attachment FROM complaints WHERE user_id=? ORDER BY created_at DESC'); $stm->bind_param('i',$uid); $stm->execute(); $res=$stm->get_result(); include __DIR__.'/../includes/header.php'; ?>
<div class="container" style="margin-top:18px;">
  <h2>My Complaints</h2>
  <table class="table">
    <tr><th>#</th><th>Title</th><th>Category</th><th>Status</th><th>Attachment</th><th>Created</th></tr>
    <?php while($r=$res->fetch_assoc()): ?>
    <tr>
      <td><?= $r['id'] ?></td>
      <td><?= htmlspecialchars($r['title']) ?></td>
      <td><?= htmlspecialchars($r['category']) ?></td>
      <td><?= $r['status'] ?></td>
      <td><?php if($r['attachment']): ?><a href="/citylink_ui_exact/uploads/<?= htmlspecialchars($r['attachment']) ?>" target="_blank">View</a><?php else: echo '—'; endif; ?></td>
      <td><?= $r['created_at'] ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>