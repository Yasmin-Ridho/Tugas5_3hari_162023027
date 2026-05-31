<?php
session_start();
require_once __DIR__ . '/config/db.php';

// Ambil semua user
$stmt  = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();

// Toast dari session (dikirim redirect dari delete/update)
$toast_msg  = $_SESSION['toast_msg']  ?? '';
$toast_type = $_SESSION['toast_type'] ?? '';
unset($_SESSION['toast_msg'], $_SESSION['toast_type']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Read Data – PHP CRUD</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body data-toast-msg="<?= htmlspecialchars($toast_msg) ?>" data-toast-type="<?= htmlspecialchars($toast_type) ?>">

<!-- Toast Container -->
<div id="toast-container"></div>

<!-- Delete Confirmation Modal -->
<div id="modal-overlay">
    <div class="modal-box">
        <h3>localhost</h3>
        <p>Are you sure?</p>
        <div class="modal-actions">
            <button class="btn-cancel" id="btn-cancel-modal">Cancel</button>
            <button class="btn-confirm-delete" id="btn-confirm-delete">OK</button>
        </div>
    </div>
</div>

<div class="card read-card">
    <h2>Read Data</h2>

    <div class="user-list">
        <?php if (empty($users)): ?>
            <div class="empty-state">Belum ada data pengguna.</div>
        <?php else: ?>
            <?php foreach ($users as $user): ?>
            <div class="user-item">
                <div class="user-info">
                    <span class="username"><?= htmlspecialchars($user['username']) ?></span>
                    <span class="email"><?= htmlspecialchars($user['email']) ?></span>
                </div>
                <div class="user-actions">
                    <a href="update.php?id=<?= $user['id'] ?>" class="btn-edit">Edit</a>
                    <button
                        class="btn-delete"
                        data-url="delete.php?id=<?= $user['id'] ?>">Delete</button>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Nav Tabs -->
    <div class="nav-tabs">
        <a href="create.php">CREATE</a>
        <a href="read.php" class="active">READ</a>
    </div>
</div>

<script src="assets/js/app.js"></script>
</body>
</html>
