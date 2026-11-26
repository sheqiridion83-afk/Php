<?php
require_once '../config.php';
require_once '../includes/functions.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('users.php');
}

checkToken();

$userId = (int)($_POST['user_id'] ?? 0);
$newStatus = (int)($_POST['new_status'] ?? 0);

if ($userId > 0 && $userId !== (int)$_SESSION['user_id'] && ($newStatus === 0 || $newStatus === 1)) {
    $updateUser = $accountsConnection->prepare("UPDATE users SET is_active = :is_active WHERE id = :id AND role != 'admin'");
    $updateUser->execute([
        ':is_active' => $newStatus,
        ':id' => $userId
    ]);

    setMessage('The customer account status has been updated.');
} else {
    setMessage('That account could not be changed.', 'warning');
}

redirectTo('users.php');
