<?php
require_once __DIR__ . '/../includes/config.php';

$errors = [];
$old = ['name' => '', 'email' => '', 'phone' => ''];

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    // Keep old values to repopulate form on error
    $old['name']  = $name;
    $old['email'] = $email;
    $old['phone'] = $phone;

    // Basic validation
    if ($password === '') {
        $errors[] = 'Password is required.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email address.';
    }

    if (empty($errors)) {
        // Check existing email
        $s = $mysqli->prepare('SELECT id FROM users WHERE email = ?');
        $s->bind_param('s', $email);
        $s->execute();
        $s->store_result();

        if ($s->num_rows > 0) {
            $errors[] = 'Email already exists. Please login or use another email.';
        } else {
            // Insert user
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $i = $mysqli->prepare('INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)');
            $i->bind_param('ssss', $name, $email, $phone, $hash);

            if ($i->execute()) {
                // Success — redirect to login
                header('Location: /citylink_ui_exact/auth/login.php?registered=1');
                exit;
            } else {
                $errors[] = 'Database error: ' . $mysqli->error;
            }

            $i->close();
        }

        $s->close();
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="auth card container" style="max-width:600px; margin-top:24px;">
    <h2>Register</h2>

    <?php if (!empty($errors)): ?>
        <?php foreach ($errors as $e): ?>
            <p class="error"><?= htmlspecialchars($e) ?></p>
        <?php endforeach; ?>
    <?php endif; ?>

    <form method="post" class="card" novalidate>
        <label>Name</label>
        <input name="name" value="<?= htmlspecialchars($old['name']) ?>" required>

        <label>Email</label>
        <input name="email" type="email" value="<?= htmlspecialchars($old['email']) ?>" required>

        <label>Phone</label>
        <input name="phone" value="<?= htmlspecialchars($old['phone']) ?>">

        <label>Password</label>
        <input name="password" type="password" required>

        <label>Confirm Password</label>
        <input name="confirm" type="password" required>

        <button class="btn">Register</button>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
