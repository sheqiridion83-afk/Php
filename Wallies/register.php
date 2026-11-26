<?php
require_once 'config.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    redirectTo('account.php');
}

$errors = [];
$name = '';
$surname = '';
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkToken();

    $name = trim($_POST['name'] ?? '');
    $surname = trim($_POST['surname'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (strlen($name) < 2) {
        $errors[] = 'Name must contain at least 2 characters.';
    }

    if (strlen($surname) < 2) {
        $errors[] = 'Surname must contain at least 2 characters.';
    }

    if (strlen($username) < 3) {
        $errors[] = 'Username must contain at least 3 characters.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if (strlen($password) < 8) {
        $errors[] = 'Password must contain at least 8 characters.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'The passwords do not match.';
    }

    $checkUser = $accountsConnection->prepare("SELECT id FROM users WHERE username = :username OR email = :email");
    $checkUser->execute([
        ':username' => $username,
        ':email' => $email
    ]);

    $existingUser = $checkUser->fetch();

    if ($existingUser) {
        $errors[] = 'That username or email address is already registered.';
    }

    if (count($errors) === 0) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $insertUser = $accountsConnection->prepare(
            "INSERT INTO users (name, surname, username, email, password, role) VALUES (:name, :surname, :username, :email, :password, 'customer')"
        );

        $insertUser->execute([
            ':name' => $name,
            ':surname' => $surname,
            ':username' => $username,
            ':email' => $email,
            ':password' => $hashedPassword
        ]);

        session_regenerate_id(true);

        $_SESSION['user_id'] = (int)$accountsConnection->lastInsertId();
        $_SESSION['user_name'] = $name . ' ' . $surname;
        $_SESSION['user_email'] = $email;
        $_SESSION['username'] = $username;
        $_SESSION['role'] = 'customer';

        setMessage('Your Wallies account has been created.');
        redirectTo('account.php');
    }
}

$pageTitle = 'Sign up';
include 'includes/header.php';
?>

<section class="section container form-page-container">
    <div class="form-card signup-card">
        <p class="eyebrow">JOIN THE WALLIES CLUB</p>
        <h1>Create your <em>account.</em></h1>
        <p class="form-intro">Create an account to order your favourites and keep track of your orders.</p>

        <?php if (count($errors) > 0) { ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error) { ?>
                    <p class="mb-1"><?php echo escape($error); ?></p>
                <?php } ?>
            </div>
        <?php } ?>

        <form class="form-signup" action="register.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo escape(createToken()); ?>">

            <div class="mb-3">
                <label for="inputName" class="form-label">Name</label>
                <input type="text" id="inputName" class="form-control" placeholder="Name" name="name" value="<?php echo escape($name); ?>" required autofocus>
            </div>

            <div class="mb-3">
                <label for="inputSurname" class="form-label">Surname</label>
                <input type="text" id="inputSurname" class="form-control" placeholder="Surname" name="surname" value="<?php echo escape($surname); ?>" required>
            </div>

            <div class="mb-3">
                <label for="inputUsername" class="form-label">Username</label>
                <input type="text" id="inputUsername" class="form-control" placeholder="Username" name="username" value="<?php echo escape($username); ?>" required>
            </div>

            <div class="mb-3">
                <label for="inputEmail" class="form-label">Email</label>
                <input type="email" id="inputEmail" class="form-control" placeholder="Email" name="email" value="<?php echo escape($email); ?>" required>
            </div>

            <div class="mb-3">
                <label for="inputPassword" class="form-label">Password</label>
                <input type="password" id="inputPassword" class="form-control" placeholder="Password" name="password" required>
            </div>

            <div class="mb-3">
                <label for="inputConfirmPassword" class="form-label">Confirm password</label>
                <input type="password" id="inputConfirmPassword" class="form-control" placeholder="Confirm password" name="confirm_password" required>
            </div>

            <button class="btn btn-orange w-100" type="submit" name="submit">Sign up</button>
        </form>

        <p class="form-bottom">Already have an account? <a href="login.php">Sign in</a></p>
        <p class="text-muted text-center small mt-4">Wallies Burgers &copy; <?php echo date('Y'); ?></p>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
