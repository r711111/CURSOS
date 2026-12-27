<?php
declare(strict_types=1);
require_once __DIR__ . '/config/bootstrap.php';
$slug = $_GET['curso'] ?? '';
if (!valid_course_slug($slug)) { http_response_code(404); exit('Curso no encontrado.'); }
$config = read_course_config();
$settings = $config[$slug] ?? [];
if (empty($settings['enabled']) || empty($settings['password_hash'])) { header('Location: acceso.php?curso='.rawurlencode($slug)); exit; }
if (empty($_SESSION['cursos_autorizados'][$slug]['hash']) || !hash_equals((string)$settings['password_hash'], (string)$_SESSION['cursos_autorizados'][$slug]['hash'])) { unset($_SESSION['cursos_autorizados'][$slug]); header('Location: acceso.php?curso='.rawurlencode($slug)); exit; }
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
$file = __DIR__ . '/' . COURSE_LIST[$slug]['file'];
if (!is_file($file)) { http_response_code(500); exit('No se encontró el contenido del curso.'); }
require $file;
