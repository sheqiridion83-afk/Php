<?php
require_once 'config.php';

$adminName = 'Wallies';
$adminSurname = 'Administrator';
$adminUsername = 'walliesadmin';
$adminEmail = 'admin@walliesburgers.local';
$adminPassword = 'WalliesAdmin2026!';

$checkAdmin = $accountsConnection->prepare("SELECT id FROM users WHERE email = :email");
$checkAdmin->execute([':email' => $adminEmail]);
$existingAdmin = $checkAdmin->fetch();

if (!$existingAdmin) {
    $hashedPassword = password_hash($adminPassword, PASSWORD_DEFAULT);

    $insertAdmin = $accountsConnection->prepare(
        "INSERT INTO users (name, surname, username, email, password, role) VALUES (:name, :surname, :username, :email, :password, 'admin')"
    );

    $insertAdmin->execute([
        ':name' => $adminName,
        ':surname' => $adminSurname,
        ':username' => $adminUsername,
        ':email' => $adminEmail,
        ':password' => $hashedPassword
    ]);

    echo '<h2>Admin account created.</h2>';
} else {
    echo '<h2>Admin account already exists.</h2>';
}

?>
<p>Email: <?php echo htmlspecialchars($adminEmail); ?></p>
<p>Password: <?php echo htmlspecialchars($adminPassword); ?></p>
<p>Open <a href="login.php">the login page</a>. Delete create_admin.php after the account has been created.</p>
