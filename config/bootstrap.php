<?php
declare(strict_types=1);

// Configuración común de sesiones y seguridad.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('ACADEMIA_CURSO_SESSID');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.gc_maxlifetime', '28800'); // 8 horas de inactividad como máximo.
    session_set_cookie_params([
        'lifetime' => 0, // Cookie de sesión: termina al cerrar el navegador.
        'path' => '/curso_demandas_cnpcf/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

const COURSE_LIST = [
    'demandas' => ['name' => 'Redacción de Demandas Civiles y Familiares', 'file' => 'Curso_Redaccion_de_Demandas_Civiles_y_Familiares.html'],
    'laboral' => ['name' => 'Derecho Laboral', 'file' => 'curso_derecho_laboral.html'],
    'familiar' => ['name' => 'Derecho Familiar', 'file' => 'Curso_Derecho_Familiar.html'],
    'penal' => ['name' => 'Derecho Penal', 'file' => 'Curso_Derecho_Penal.html'],
    'windows' => ['name' => 'Windows', 'file' => 'Curso_Windows.html'],
    'word' => ['name' => 'Microsoft Word', 'file' => 'Curso_Word.html'],
    'excel' => ['name' => 'Microsoft Excel', 'file' => 'Curso_Excel.html'],
    'access' => ['name' => 'Microsoft Access', 'file' => 'Curso_Access.html'],
    'powerpoint' => ['name' => 'Microsoft PowerPoint', 'file' => 'Curso_PowerPoint.html'],
];

function h($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function course_config_path(): string { return dirname(__DIR__) . '/data/cursos.json'; }
function read_course_config(): array {
    $path = course_config_path();
    if (!is_file($path)) return [];
    $data = json_decode((string)file_get_contents($path), true);
    return is_array($data) ? $data : [];
}
function save_course_config(array $data): bool {
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    return $json !== false && file_put_contents(course_config_path(), $json, LOCK_EX) !== false;
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function csrf_valid(): bool {
    return isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && is_string($_POST['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}
function admin_config_path(): string { return __DIR__ . '/admin.php'; }
function admin_is_configured(): bool { return is_file(admin_config_path()); }
function require_admin(): void {
    if (empty($_SESSION['admin_authenticated'])) {
        header('Location: login.php');
        exit;
    }
}
function valid_course_slug($slug): bool {
    return is_string($slug) && isset(COURSE_LIST[$slug]);
}
