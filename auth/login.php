<?php 
require_once __DIR__ . '/../includes/config.php';

$error = '';

// Handle login submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = trim($_POST['email']);
    $password = $_POST['password'] ?? '';

    // Prepare query
    $stm = $mysqli->prepare("
        SELECT id, password, name, role 
        FROM users 
        WHERE email = ?
    ");

    $stm->bind_param('s', $email);
    $stm->execute();
    $stm->store_result();
    $stm->bind_result($id, $hash, $name, $role);
    $stm->fetch();

    // Verify login
    if ($stm->num_rows === 1 && password_verify($password, $hash)) {

        $_SESSION['user_id']   = $id;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_role'] = $role;

        header("Location: /citylink_ui_exact/user/dashboard.php");
        exit;

    } else {
        $error = "Invalid credentials";
    }

    $stm->close();
}

include __DIR__ . '/../includes/header.php';
?>

<div class="auth card container" style="max-width:520px; margin-top:24px;">
    <h2>Login</h2>

    <?php if (isset($_GET['registered'])): ?>
        <p class="success">Registered successfully. Please login.</p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button class="btn">Login</button>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
