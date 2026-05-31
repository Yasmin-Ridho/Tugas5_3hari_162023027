<?php
session_start();
require_once __DIR__ . '/config/db.php';

// Ambil ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header('Location: read.php');
    exit;
}

// Ambil data user
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    $_SESSION['toast_msg']  = 'Data tidak ditemukan.';
    $_SESSION['toast_type'] = 'error';
    header('Location: read.php');
    exit;
}

$errors     = [];
$toast_msg  = '';
$toast_type = '';

$username = $user['username'];
$email    = $user['email'];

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

    // Cek duplikat (exclude current id)
    if (empty($errors)) {
        $stmtU = $pdo->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
        $stmtU->execute([$username, $id]);
        if ($stmtU->fetch()) {
            $errors['username'] = 'This username is already registered. Please try another.';
        }

        $stmtE = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmtE->execute([$email, $id]);
        if ($stmtE->fetch()) {
            $errors['email'] = 'This email is already registered. Please try another.';
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
        $stmt->execute([$username, $email, $id]);

        $_SESSION['toast_msg']  = 'User has been successfully updated.';
        $_SESSION['toast_type'] = 'success';
        header('Location: read.php');
        exit;
    } else {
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
    <title>Update User – PHP CRUD</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body data-toast-msg="<?= htmlspecialchars($toast_msg) ?>" data-toast-type="<?= htmlspecialchars($toast_type) ?>">

<!-- Toast Container -->
<div id="toast-container"></div>

<!-- Modal placeholder -->
<div id="modal-overlay">
    <div class="modal-box">
        <h3>Konfirmasi</h3>
        <p>Apakah Anda yakin?</p>
        <div class="modal-actions">
            <button class="btn-cancel" id="btn-cancel-modal">Cancel</button>
            <button class="btn-confirm-delete" id="btn-confirm-delete">OK</button>
        </div>
    </div>
</div>

<div class="card">
    <h2>Update User</h2>

    <form method="POST" action="update.php?id=<?= $id ?>" id="crud-form" novalidate>
        <!-- Username -->
        <div class="form-group">
            <label for="username">Name:</label>
            <input
                type="text"
                id="username"
                name="username"
                placeholder="Your name"
                value="<?= htmlspecialchars($username) ?>"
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
                value="<?= htmlspecialchars($email) ?>"
                class="<?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                autocomplete="off"
            >
            <div class="alert-inline error <?= isset($errors['email']) ? 'show' : '' ?>" id="alert-email">
                <?= htmlspecialchars($errors['email'] ?? '') ?>
            </div>
        </div>

        <button type="submit" class="btn-primary">Update</button>
    </form>

    <!-- Nav Tabs -->
    <div class="nav-tabs">
        <a href="create.php">CREATE</a>
        <a href="read.php" class="active">READ</a>
    </div>
</div>

<script src="assets/js/app.js"></script>
</body>
</html>
