<?php require_once __DIR__.'/../includes/config.php'; require_login();
$uid=$_SESSION['user_id']; $msg=''; if($_SERVER['REQUEST_METHOD']==='POST'){ $name=trim($_POST['name']); $phone=trim($_POST['phone']); $address=trim($_POST['address']); $up=$mysqli->prepare('UPDATE users SET name=?, phone=?, address=? WHERE id=?'); $up->bind_param('sssi',$name,$phone,$address,$uid); if($up->execute()){ $msg='Updated'; $_SESSION['user_name']=$name; } else $msg='DB error'; }
$stm=$mysqli->prepare('SELECT name,email,phone,address FROM users WHERE id=?'); $stm->bind_param('i',$uid); $stm->execute(); $stm->bind_result($name,$email,$phone,$address); $stm->fetch(); include __DIR__.'/../includes/header.php'; ?>
<div class="container" style="margin-top:18px;">
  <h2>Edit Profile</h2>
  <?php if($msg) echo '<p class="success">'.htmlspecialchars($msg).'</p>'; ?>
  <form method="post" class="card">
    <label>Name</label><input name="name" value="<?= htmlspecialchars($name) ?>" required>
    <label>Email</label><input value="<?= htmlspecialchars($email) ?>" disabled>
    <label>Phone</label><input name="phone" value="<?= htmlspecialchars($phone) ?>">
    <label>Address</label><textarea name="address"><?= htmlspecialchars($address) ?></textarea>
    <button class="btn">Save</button>
  </form>
</div>
<?php include __DIR__.'/../includes/footer.php'; ?>