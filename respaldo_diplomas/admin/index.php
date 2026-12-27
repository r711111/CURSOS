<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/bootstrap.php';
if (!admin_is_configured()) { header('Location: instalar.php'); exit; }
require_admin();
$config=read_course_config(); $message=''; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 if (!csrf_valid()) $error='La solicitud expiró. Recarga la página.';
 else {
  foreach (COURSE_LIST as $slug=>$course) {
   $current=$config[$slug]??['enabled'=>false,'password_hash'=>''];
   $new=$_POST['password'][$slug]??'';
   if (is_string($new) && $new!=='') {
    if (strlen($new)<8) { $error='Las contraseñas de curso deben tener al menos 8 caracteres. No se guardaron los cambios.'; break; }
    $current['password_hash']=password_hash($new,PASSWORD_DEFAULT);
   }
   $current['enabled']=isset($_POST['enabled'][$slug]) && !empty($current['password_hash']);
   $config[$slug]=$current;
  }
  if (!$error) { if (save_course_config($config)) $message='La configuración de accesos se guardó correctamente.'; else $error='No se pudo guardar data/cursos.json. Revisa los permisos de escritura.'; }
 }
}
?><!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Administrar contraseñas</title><style>
:root{--navy:#101d35;--gold:#c9a44c}*{box-sizing:border-box}body{margin:0;background:#f3f5f9;font-family:Segoe UI,Arial,sans-serif;color:#25334a}.top{background:linear-gradient(120deg,#101d35,#243d62);color:white;padding:25px 6%;border-bottom:4px solid var(--gold)}.top h1{margin:0}.top p{color:#dce4ef}.wrap{max-width:1000px;margin:30px auto;padding:0 18px}.intro,.course{background:white;border:1px solid #e2e7ef;border-radius:12px;padding:20px;margin-bottom:15px;box-shadow:0 4px 15px #101d3508}.course{display:grid;grid-template-columns:minmax(0,1fr) minmax(230px,360px);gap:15px;align-items:center}.course h2{font-size:17px;margin:0 0 7px;color:#101d35}.muted{font-size:13px;color:#6b7789}.field label{display:block;font-weight:600;font-size:13px;margin-bottom:6px}.field input[type=password]{width:100%;padding:11px;border:1px solid #cbd4e0;border-radius:7px}.check{display:flex;align-items:center;gap:8px;margin-top:10px;font-size:13px}.btn{background:#101d35;color:white;border:0;border-radius:7px;padding:13px 20px;font-weight:700;cursor:pointer}.actions{display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin:22px 0}.actions a{color:#80601b;text-decoration:none}.ok,.err{padding:12px;border-radius:8px;margin:14px 0}.ok{background:#eaf7ee;color:#20633b}.err{background:#fff0ef;color:#a32920}@media(max-width:650px){.course{grid-template-columns:1fr}}
</style></head><body><header class="top"><h1>Administración de contraseñas</h1><p>ACADEMIA JURÍDICA Y DE COMPUTACIÓN · Control de acceso individual por curso</p></header><main class="wrap"><section class="intro"><strong>Instrucciones</strong><p class="muted">Escribe una contraseña nueva únicamente cuando quieras asignarla o cambiarla. Por seguridad, las contraseñas actuales nunca se muestran. Marca «Habilitar curso» para permitir el acceso. El Dashboard público no requiere contraseña.</p><?php if($message):?><div class="ok"><?=h($message)?></div><?php endif;?><?php if($error):?><div class="err"><?=h($error)?></div><?php endif;?></section><form method="post"><input type="hidden" name="csrf_token" value="<?=h(csrf_token())?>">
<?php foreach(COURSE_LIST as $slug=>$course): $item=$config[$slug]??[]; $has=!empty($item['password_hash']); $enabled=!empty($item['enabled']) && $has; ?>
<section class="course"><div><h2><?=h($course['name'])?></h2><div class="muted"><?= $has ? ($enabled?'Contraseña asignada · Acceso habilitado':'Contraseña asignada · Acceso deshabilitado') : 'Todavía no tiene contraseña asignada' ?></div><label class="check"><input type="checkbox" name="enabled[<?=h($slug)?>]" value="1" <?= $enabled?'checked':'' ?> > Habilitar curso</label></div><div class="field"><label for="pw_<?=h($slug)?>">Asignar o cambiar contraseña</label><input id="pw_<?=h($slug)?>" type="password" name="password[<?=h($slug)?>]" minlength="8" autocomplete="new-password" placeholder="Dejar vacío para conservar la actual"><div class="muted">Mínimo 8 caracteres. Se comparte con los alumnos de este curso.</div></div></section>
<?php endforeach; ?><div class="actions"><button class="btn" type="submit">Guardar configuración</button><a href="logout.php">Cerrar administración</a><a href="../index.php">Ver Dashboard público</a></div></form></main></body></html>
