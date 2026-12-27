<?php
declare(strict_types=1);
require_once __DIR__ . '/config/bootstrap.php';
$slug = $_GET['curso'] ?? '';
if (valid_course_slug($slug)) unset($_SESSION['cursos_autorizados'][$slug]);
header('Location: index.php'); exit;
