<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/bootstrap.php';
if (admin_is_configured()) { header('Location: login.php'); exit; }
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 if (!csrf_valid()) $error='La solicitud expiró. Recarga la página.';
 else {
  $p=$_POST['password']??''; $p2=$_POST['confirm']??'';
  if (!is_string($p) || strlen($p)<12) $error='La contraseña debe tener al menos 12 caracteres.';
  elseif ($p!==$p2) $error='Las contraseñas no coinciden.';
  else {
   $hash=password_hash($p,PASSWORD_DEFAULT);
   $content="<?php\n// Credencial administrativa: no compartir este archivo.\nreturn ['password_hash' => ".var_export($hash,true)."];\n";
   if (file_put_contents(admin_config_path(),$content,LOCK_EX)!==false) { session_regenerate_id(true); $_SESSION['admin_authenticated']=true; header('Location: index.php'); exit; }
   $error='No se pudo guardar la configuración. Revisa permisos de la carpeta config.';
  }
 }
}
?><!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Configurar administrador</title><style>body{font-family:Segoe UI,Arial;background:#f3f5f9;display:grid;place-items:center;min-height:100vh;margin:0;padding:20px}.box{background:white;padding:30px;border-radius:14px;max-width:480px;width:100%;box-shadow:0 8px 30px #0001}h1{color:#101d35}label{display:block;margin:14px 0 6px;font-weight:600}input{width:100%;padding:12px;border:1px solid #ccd4df;border-radius:7px;box-sizing:border-box}button{margin-top:20px;background:#101d35;color:white;border:0;padding:13px;border-radius:7px;width:100%;font-weight:bold}.err{color:#a32920;background:#fff0ef;padding:10px;border-radius:7px}</style></head><body><main class="box"><h1>Configurar administrador</h1><p>Crea la contraseña privada que utilizarás para administrar los accesos de los nueve cursos. Debe tener al menos 12 caracteres.</p><?php if($error):?><p class="err"><?=h($error)?></p><?php endif;?><form method="post"><input type="hidden" name="csrf_token" value="<?=h(csrf_token())?>"><label>Nueva contraseña administrativa</label><input type="password" name="password" minlength="12" required autocomplete="new-password"><label>Confirmar contraseña</label><input type="password" name="confirm" minlength="12" required autocomplete="new-password"><button type="submit">Crear administrador</button></form></main></body></html>
