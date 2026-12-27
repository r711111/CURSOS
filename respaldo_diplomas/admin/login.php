<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/bootstrap.php';
if (!admin_is_configured()) { header('Location: instalar.php'); exit; }
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 if (!csrf_valid()) $error='La solicitud expiró. Recarga la página.';
 else { $admin=require admin_config_path(); $p=$_POST['password']??'';
  if (is_string($p) && password_verify($p,$admin['password_hash'])) { session_regenerate_id(true); $_SESSION['admin_authenticated']=true; header('Location: index.php'); exit; }
  $error='Contraseña administrativa incorrecta.';
 }
}
?><!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Administración de cursos</title><style>body{font-family:Segoe UI,Arial;background:#f3f5f9;display:grid;place-items:center;min-height:100vh;margin:0;padding:20px}.box{background:white;padding:30px;border-radius:14px;max-width:430px;width:100%;box-shadow:0 8px 30px #0001}h1{color:#101d35}label{display:block;margin:14px 0 6px;font-weight:600}input{width:100%;padding:12px;border:1px solid #ccd4df;border-radius:7px;box-sizing:border-box}button{margin-top:20px;background:#101d35;color:white;border:0;padding:13px;border-radius:7px;width:100%;font-weight:bold}.err{color:#a32920;background:#fff0ef;padding:10px;border-radius:7px}</style></head><body><main class="box"><h1>Administración de cursos</h1><p>Ingresa tu contraseña administrativa.</p><?php if($error):?><p class="err"><?=h($error)?></p><?php endif;?><form method="post"><input type="hidden" name="csrf_token" value="<?=h(csrf_token())?>"><label>Contraseña</label><input type="password" name="password" required autofocus autocomplete="current-password"><button type="submit">Ingresar</button></form></main></body></html>
