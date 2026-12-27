<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/bootstrap.php';
unset($_SESSION['admin_authenticated']);
header('Location: login.php'); exit;
