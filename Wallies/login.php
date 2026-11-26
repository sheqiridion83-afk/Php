<?php
require_once 'config.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    if (isAdmin()) {
        redirectTo('admin/dashboard.php');
    }

    redirectTo('account.php');
}

$errorMessage = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkToken();

    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    $loginStatement = $accountsConnection->prepare("SELECT * FROM users WHERE email = :email AND is_active = 1");
    $loginStatement->execute([':email' => $email]);
    $user = $loginStatement->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);

        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_name'] = $user['name'] . ' ' . $user['surname'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            redirectTo('admin/dashboard.php');
        }

        redirectTo('account.php');
    } else {
        $errorMessage = 'Email or password is incorrect.';
    }
}

$pageTitle = 'Sign in';
include 'includes/header.php';
?>

<section class="section container form-page-container">
    <div class="form-card signup-card">
        <p class="eyebrow">GOOD TO SEE YOU</p>
        <h1>Welcome <em>back.</em></h1>
        <p class="form-intro">Sign in to check your account and orders.</p>

        <?php if ($errorMessage !== '') { ?>
            <div class="alert alert-danger">
                <?php echo escape($errorMessage); ?>
            </div>
        <?php } ?>

        <form class="form-signin" action="login.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo escape(createToken()); ?>">

            <div class="mb-3">
                <label for="inputEmail" class="form-label">Email</label>
                <input type="email" id="inputEmail" class="form-control" placeholder="Email" name="email" value="<?php echo escape($email); ?>" required autofocus>
            </div>

            <div class="mb-3">
                <label for="inputPassword" class="form-label">Password</label>
                <input type="password" id="inputPassword" class="form-control" placeholder="Password" name="password" required>
            </div>

            <button class="btn btn-orange w-100" type="submit" name="submit">Sign in</button>
        </form>

        <p class="form-bottom">New around here? <a href="register.php">Create an account</a></p>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
