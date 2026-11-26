
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'wallies_burgers';

try {

    $connection = new PDO(
        "mysql:host=$host;dbname=$database;charset=utf8mb4",
        $username,
        $password
    );

    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $connection->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $connection->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

    $accountsConnection = $connection;

    $shopConnection = $connection;

} catch (PDOException $error) {

    error_log($error->getMessage());

    die('Database connection failed. Check XAMPP and make sure wallies_burgers exists in phpMyAdmin.');

}

?>
