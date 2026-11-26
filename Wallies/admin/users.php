<?php
require_once '../config.php';
require_once '../includes/functions.php';

requireAdmin();

$userStatement = $accountsConnection->prepare("SELECT id, name, surname, username, email, role, is_active, created_at FROM users ORDER BY created_at DESC");
$userStatement->execute();
$users = $userStatement->fetchAll();

$pageTitle = 'Manage users';
$basePath = '../';
include '../includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <p class="eyebrow">ADMIN / USERS</p>
        <h1>Website <em>users.</em></h1>
        <p>View customer accounts and manage their account status.</p>
    </div>
</section>

<section class="section container">
    <div class="table-responsive">
        <table class="table table-hover align-middle wallies-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Active</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user) { ?>
                    <tr>
                        <td><?php echo (int)$user['id']; ?></td>
                        <td><?php echo escape($user['name'] . ' ' . $user['surname']); ?></td>
                        <td><?php echo escape($user['username']); ?></td>
                        <td><?php echo escape($user['email']); ?></td>
                        <td><?php echo escape(ucfirst($user['role'])); ?></td>
                        <td><?php echo $user['is_active'] ? 'Yes' : 'No'; ?></td>
                        <td>
                            <?php if ((int)$user['id'] !== (int)$_SESSION['user_id']) { ?>
                                <form method="post" action="update_user.php" class="user-action-form">
                                    <input type="hidden" name="csrf_token" value="<?php echo escape(createToken()); ?>">
                                    <input type="hidden" name="user_id" value="<?php echo (int)$user['id']; ?>">
                                    <input type="hidden" name="new_status" value="<?php echo $user['is_active'] ? '0' : '1'; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">
                                        <?php echo $user['is_active'] ? 'Deactivate' : 'Activate'; ?>
                                    </button>
                                </form>
                            <?php } else { ?>
                                Current account
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
