<?php
function escape($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirectTo($page)
{
    header('Location: ' . $page);
    exit;
}

function isLoggedIn()
{
    if (isset($_SESSION['user_id'])) {
        return true;
    }

    return false;
}

function isAdmin()
{
    // Local demo access: allow the admin dashboard only from this computer.
    // This makes the school project easy to demonstrate without an admin login.
    $remoteAddress = $_SERVER['REMOTE_ADDR'] ?? '';
    $hostName = strtolower($_SERVER['HTTP_HOST'] ?? '');

    if (in_array($remoteAddress, ['127.0.0.1', '::1'], true)
        && in_array($hostName, ['localhost', 'localhost:80', 'localhost:8080'], true)) {
        return true;
    }

    if (isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        return true;
    }

    return false;
}

function requireLogin()
{
    if (!isLoggedIn()) {
        setMessage('Please sign in before continuing.', 'warning');
        redirectTo('login.php');
    }
}

function requireAdmin()
{
    if (!isAdmin()) {
        setMessage('You do not have permission to open that page.', 'warning');
        redirectTo('../login.php');
    }
}

function setMessage($message, $type = 'success')
{
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
}

function displayMessage()
{
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        $type = $_SESSION['message_type'] ?? 'success';

        echo '<div class="alert alert-' . escape($type) . ' alert-dismissible fade show" role="alert">';
        echo escape($message);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
        echo '</div>';

        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
    }
}

function createToken()
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function checkToken()
{
    $submittedToken = $_POST['csrf_token'] ?? '';

    if (!hash_equals(createToken(), $submittedToken)) {
        http_response_code(419);
        exit('The form expired. Go back and try again.');
    }
}

function formatPrice($price)
{
    return '€' . number_format((float)$price, 2);
}

function getCartQuantity()
{
    $quantity = 0;

    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $itemQuantity) {
            $quantity = $quantity + (int)$itemQuantity;
        }
    }

    return $quantity;
}

function getCartProducts($connection)
{
    $cartProducts = [];

    if (!isset($_SESSION['cart']) || count($_SESSION['cart']) === 0) {
        return $cartProducts;
    }

    $productIds = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($productIds), '?'));

    $sql = "SELECT * FROM products WHERE id IN ($placeholders) AND is_available = 1";
    $statement = $connection->prepare($sql);
    $statement->execute($productIds);

    $products = $statement->fetchAll();

    foreach ($products as $product) {
        $productId = $product['id'];
        $product['quantity'] = (int)$_SESSION['cart'][$productId];
        $product['line_total'] = $product['price'] * $product['quantity'];
        $cartProducts[] = $product;
    }

    return $cartProducts;
}

function calculateSubtotal($products)
{
    $subtotal = 0;

    foreach ($products as $product) {
        $subtotal = $subtotal + $product['line_total'];
    }

    return $subtotal;
}

function saveProductPhoto($file)
{
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return '';
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return '';
    }

    if ($file['size'] > 4 * 1024 * 1024) {
        return '';
    }

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $fileInformation = finfo_open(FILEINFO_MIME_TYPE);
    $fileType = finfo_file($fileInformation, $file['tmp_name']);
    finfo_close($fileInformation);

    if (!array_key_exists($fileType, $allowedTypes)) {
        return '';
    }

    $newFileName = 'wallies_' . bin2hex(random_bytes(8)) . '.' . $allowedTypes[$fileType];
    $uploadFolder = __DIR__ . '/../assets/images/';
    $destination = $uploadFolder . $newFileName;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return 'assets/images/' . $newFileName;
    }

    return '';
}
