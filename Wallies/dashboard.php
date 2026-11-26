<?php
require_once 'config.php';
require_once 'includes/functions.php';

if (isAdmin()) {
    redirectTo('admin/dashboard.php');
}

if (isLoggedIn()) {
    redirectTo('account.php');
}

redirectTo('login.php');
