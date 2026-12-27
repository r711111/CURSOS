<?php
declare(strict_types=1);
require_once __DIR__ . '/config/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) { http_response_code(400); exit('Solicitud no válida. Regresa e inténtalo nuevamente.'); }
$slug = $_POST['curso'] ?? '';
if (!valid_course_slug($slug)) { http_response_code(404); exit('Curso no encontrado.'); }
$now = time();
$_SESSION['fallos_curso'] = $_SESSION['fallos_curso'] ?? [];
$attempts = $_SESSION['fallos_curso'][$slug] ?? ['count'=>0,'since'=>$now];
if (($now - (int)$attempts['since']) > 900) $attempts = ['count'=>0,'since'=>$now];
if ((int)$attempts['count'] >= 5) { header('Location: acceso.php?curso='.rawurlencode($slug).'&error=intentos'); exit; }
$config = read_course_config();
$settings = $config[$slug] ?? [];
$password = $_POST['password'] ?? '';
if (empty($settings['enabled']) || empty($settings['password_hash']) || !is_string($password) || !password_verify($password, $settings['password_hash'])) {
    $attempts['count'] = (int)$attempts['count'] + 1;
    $_SESSION['fallos_curso'][$slug] = $attempts;
    header('Location: acceso.php?curso='.rawurlencode($slug).'&error=incorrecta'); exit;
}
session_regenerate_id(true);
$_SESSION['cursos_autorizados'][$slug] = ['at' => time(), 'hash' => $settings['password_hash']];
unset($_SESSION['fallos_curso'][$slug]);
header('Location: curso.php?curso='.rawurlencode($slug)); exit;
