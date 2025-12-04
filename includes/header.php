<?php require_once __DIR__.'/config.php'; ?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>CityLink — Official</title>
  <link rel="stylesheet" href="/citylink_ui_exact/assets/css/styles.css">
  <meta name="viewport" content="width=device-width,initial-scale=1">
</head>
<body>
<header class="main-header">
  <div class="container header-row">
    <a class="brand" href="/citylink_ui_exact/">CityLink</a>
    <nav class="top-nav">
      <a href="/citylink_ui_exact/">Home</a>
      <?php if(is_logged_in()): ?>
        <a href="/citylink_ui_exact/user/dashboard.php">Dashboard</a>
        <?php if(is_admin()): ?><a href="/citylink_ui_exact/admin/dashboard.php">Admin</a><?php endif; ?>
        <a href="/citylink_ui_exact/auth/logout.php">Logout</a>
      <?php else: ?>
        <a href="/citylink_ui_exact/auth/login.php">Login</a>
        <a href="/citylink_ui_exact/auth/register.php" class="btn">Register</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
