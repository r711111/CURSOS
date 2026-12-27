<?php
declare(strict_types=1);
require_once __DIR__ . '/config/bootstrap.php';
$slug = $_GET['curso'] ?? '';
if (!valid_course_slug($slug)) { http_response_code(404); exit('Curso no encontrado.'); }
$config = read_course_config();
$course = COURSE_LIST[$slug];
$settings = $config[$slug] ?? [];
$error = $_GET['error'] ?? '';
if (!empty($_SESSION['cursos_autorizados'][$slug]) && !empty($settings['enabled']) && !empty($settings['password_hash'])) {
    header('Location: curso.php?curso=' . rawurlencode($slug)); exit;
}
$available = !empty($settings['enabled']) && !empty($settings['password_hash']);
?><!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Acceso al curso | Academia Jurídica</title>
<style>
:root{--navy:#101d35;--navy2:#243d62;--gold:#c9a44c;--pale:#f3f5f9}*{box-sizing:border-box}body{margin:0;min-height:100vh;background:var(--pale);font-family:Segoe UI,Arial,sans-serif;color:#25334a;display:grid;place-items:center;padding:22px}.card{width:min(100%,480px);background:#fff;border-radius:16px;box-shadow:0 12px 38px #101d3520;overflow:hidden}.head{background:linear-gradient(120deg,var(--navy),var(--navy2));border-bottom:4px solid var(--gold);color:white;padding:27px}.head small{color:#f0d58d;letter-spacing:1.5px}.head h1{font-size:23px;margin:10px 0 0}.body{padding:28px}.body p{color:#687589;line-height:1.55}.body label{display:block;font-weight:600;margin:18px 0 8px}.body input{width:100%;padding:14px;border:1px solid #ccd4df;border-radius:8px;font-size:16px}.btn{display:block;width:100%;border:0;border-radius:8px;background:var(--navy);color:#fff;padding:14px;font-weight:700;font-size:15px;margin-top:16px;cursor:pointer}.btn:hover{background:#29466f}.back{display:inline-block;margin-top:20px;color:#80601b;text-decoration:none}.alert{padding:12px;border-radius:8px;background:#fff0ef;color:#a32920;margin:14px 0}.notice{padding:14px;background:#fff8e6;border:1px solid #ead8a8;border-radius:8px;color:#725719}
</style></head><body><main class="card"><header class="head"><small>ACADEMIA JURÍDICA Y DE COMPUTACIÓN</small><h1>Acceso al curso</h1></header><section class="body"><h2><?= h($course['name']) ?></h2><p>Introduce la contraseña que te proporcionó el administrador para ingresar al contenido del curso.</p>
<?php if ($error === 'incorrecta'): ?><div class="alert">La contraseña no es correcta. Verifica e inténtalo nuevamente.</div><?php elseif ($error === 'intentos'): ?><div class="alert">Se alcanzó el límite temporal de intentos. Espera 15 minutos antes de volver a intentarlo.</div><?php endif; ?>
<?php if (!$available): ?><div class="notice">Este curso todavía no está habilitado para el acceso. Consulta con el administrador.</div><?php else: ?>
<form method="post" action="validar_acceso.php"><input type="hidden" name="curso" value="<?= h($slug) ?>"><input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>"><label for="password">Contraseña del curso</label><input type="password" id="password" name="password" required autocomplete="current-password" autofocus><button class="btn" type="submit">Ingresar al curso</button></form>
<?php endif; ?><a class="back" href="index.php">← Regresar al Dashboard</a></section></main></body></html>
