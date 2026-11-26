<?php
require_once 'config.php';
require_once 'includes/functions.php';

$pageTitle = 'Contact';
$errors = [];
$name = '';
$email = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkToken();

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (strlen($name) < 2) {
        $errors[] = 'Please enter your name.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (strlen($message) < 5) {
        $errors[] = 'Your message must contain at least 5 characters.';
    }

    if (count($errors) === 0) {
        $insertMessage = $shopConnection->prepare(
            "INSERT INTO contact_messages (name, email, message) VALUES (:name, :email, :message)"
        );

        $insertMessage->execute([
            ':name' => $name,
            ':email' => $email,
            ':message' => $message
        ]);

        setMessage('Thanks for contacting Wallies. Your message has been saved.');
        redirectTo('contact.php');
    }
}

include 'includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <p class="eyebrow">SAY HELLO</p>
        <h1>Let's <em>talk.</em></h1>
        <p>Questions, feedback or just a quick hello — we are listening.</p>
    </div>
</section>

<section class="section container contact-layout">
    <div>
        <h2>Come hungry.<br><em>Leave happy.</em></h2>
        <p>Find us in your neighbourhood or send us a message using the form.</p>
        <p><strong>Opening hours</strong><br>Every day · 11:00 – 23:00</p>
        <p><strong>Email</strong><br>hello@walliesburgers.example</p>
    </div>

    <div class="form-card">
        <h2>Send a message</h2>

        <?php if (count($errors) > 0) { ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error) { ?>
                    <p class="mb-1"><?php echo escape($error); ?></p>
                <?php } ?>
            </div>
        <?php } ?>

        <form action="contact.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo escape(createToken()); ?>">

            <div class="mb-3">
                <label for="contactName" class="form-label">Name</label>
                <input type="text" id="contactName" name="name" class="form-control" value="<?php echo escape($name); ?>" required>
            </div>

            <div class="mb-3">
                <label for="contactEmail" class="form-label">Email</label>
                <input type="email" id="contactEmail" name="email" class="form-control" value="<?php echo escape($email); ?>" required>
            </div>

            <div class="mb-3">
                <label for="contactMessage" class="form-label">Message</label>
                <textarea id="contactMessage" name="message" class="form-control" rows="5" required><?php echo escape($message); ?></textarea>
            </div>

            <button type="submit" name="send_message" class="btn btn-orange w-100">Send message &rarr;</button>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
