<?php
require_once '../config.php';
require_once '../includes/functions.php';

requireAdmin();

$messageStatement = $shopConnection->prepare("SELECT * FROM contact_messages ORDER BY created_at DESC");
$messageStatement->execute();
$messages = $messageStatement->fetchAll();

$pageTitle = 'Contact messages';
$basePath = '../';
include '../includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <p class="eyebrow">ADMIN / INBOX</p>
        <h1>Contact <em>messages.</em></h1>
    </div>
</section>

<section class="section container">
    <?php if (count($messages) === 0) { ?>
        <div class="empty-state">
            <h2>No messages yet</h2>
        </div>
    <?php } else { ?>
        <div class="row g-3">
            <?php foreach ($messages as $message) { ?>
                <div class="col-md-6">
                    <div class="message-card">
                        <div class="message-card-heading">
                            <h3><?php echo escape($message['name']); ?></h3>
                            <span><?php echo escape(date('d M Y', strtotime($message['created_at']))); ?></span>
                        </div>
                        <p class="message-email"><?php echo escape($message['email']); ?></p>
                        <p><?php echo nl2br(escape($message['message'])); ?></p>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } ?>
</section>

<?php include '../includes/footer.php'; ?>
