<?php
session_start();
require_once __DIR__ . '/config/db.php';

$errors   = [];
$success  = false;
$toast_msg  = '';
$toast_type = '';

// ---- Handle POST ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email']    ?? '');

    // Validasi kosong
    if ($username === '') {
        $errors['username'] = 'Please fill out this field.';
    }
    if ($email === '') {
        $errors['email'] = 'Please fill out this field.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email address.';
    }

    // Jika tidak ada error format, cek duplikat
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        $existing = $stmt->fetch();

        if ($existing) {
            // Cek spesifik duplikat username atau email
            $stmtU = $pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmtU->execute([$username]);
            if ($stmtU->fetch()) {
                $errors['username'] = 'This username is already registered. Please try another.';
            }

            $stmtE = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmtE->execute([$email]);
            if ($stmtE->fetch()) {
                $errors['email'] = 'This email is already registered. Please try another.';
            }
        } else {
            // INSERT
            $stmt = $pdo->prepare("INSERT INTO users (username, email) VALUES (?, ?)");
            $stmt->execute([$username, $email]);
            $success    = true;
            $toast_msg  = 'User has been successfully inserted.';
            $toast_type = 'success';
            $username   = '';
            $email      = '';
        }
    }

    if (!empty($errors)) {
        $toast_msg  = 'Please fix the errors below.';
        $toast_type = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Data – PHP CRUD</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body data-toast-msg="<?= htmlspecialchars($toast_msg) ?>" data-toast-type="<?= htmlspecialchars($toast_type) ?>">

<!-- Toast Container -->
<div id="toast-container"></div>

<!-- Delete Confirm Modal (not used here, kept for consistency) -->
<div id="modal-overlay">
    <div class="modal-box">
        <h3>Konfirmasi</h3>
        <p>Apakah Anda yakin ingin menghapus data ini?</p>
        <div class="modal-actions">
            <button class="btn-cancel" id="btn-cancel-modal">Cancel</button>
            <button class="btn-confirm-delete" id="btn-confirm-delete">OK</button>
        </div>
    </div>
</div>

<div class="card">
    <h2>Create Data</h2>

    <form method="POST" action="create.php" id="crud-form" novalidate>
        <!-- Username -->
        <div class="form-group">
            <label for="username">Name:</label>
            <input
                type="text"
                id="username"
                name="username"
                placeholder="Your name"
                value="<?= htmlspecialchars($username ?? '') ?>"
                class="<?= isset($errors['username']) ? 'is-invalid' : '' ?>"
                autocomplete="off"
            >
            <div class="alert-inline error <?= isset($errors['username']) ? 'show' : '' ?>" id="alert-username">
                <?= htmlspecialchars($errors['username'] ?? '') ?>
            </div>
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email">Email:</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Your email"
                value="<?= htmlspecialchars($email ?? '') ?>"
                class="<?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                autocomplete="off"
            >
            <div class="alert-inline error <?= isset($errors['email']) ? 'show' : '' ?>" id="alert-email">
                <?= htmlspecialchars($errors['email'] ?? '') ?>
            </div>
        </div>

        <?php if ($success): ?>
        <div class="alert-inline success show">User has been successfully inserted.</div>
        <?php endif; ?>

        <button type="submit" class="btn-primary">Insert</button>
    </form>

    <!-- Nav Tabs -->
    <div class="nav-tabs">
        <a href="create.php" class="active">CREATE</a>
        <a href="read.php">READ</a>
    </div>
</div>

<script src="assets/js/app.js"></script>
</body>
</html>
