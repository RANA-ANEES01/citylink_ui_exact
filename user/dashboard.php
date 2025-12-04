<?php require_once __DIR__.'/../includes/config.php'; require_login(); include __DIR__.'/../includes/header.php'; ?>
<div class="container" style="margin-top:18px;">
  <h2>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></h2>
  <div class="card" style="display:flex;gap:10px;margin-top:12px;">
    <a class="btn" href="submit_complaint.php">Submit Complaint</a>
    <a class="btn" href="view_complaints.php">My Complaints</a>
    <a class="btn" href="profile.php">Edit Profile</a>
  </div>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>