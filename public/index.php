<?php
require_once __DIR__ . '/../autoload.php';

// Para mostrar los errores
error_reporting();
ini_set('display_errors',0);
ini_set('display_startup_errors',0);


date_default_timezone_set('America/Lima');

// Iniciando sesion
session_start();
error_log("INICIO DEL ARCHIVO");

define('BASE_URL', '/sistemaProvale/public/');

// Configurando header para CORS
header("Access-Control-Allow-Origin: *");
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Router
$request_uri = $_SERVER['REQUEST_URI'];
$script_name = dirname($_SERVER['SCRIPT_NAME']);
$path = str_replace($script_name, '', $request_uri);
$path = parse_url($path, PHP_URL_PATH);



if ($path[0] !== '/') {
    $path = '/' . $path;
}

error_log("PATH RECIBIDO" . $path);

switch (true) {
    /*case preg_match('#^/api/login$#', $path):
        $controller = new App\Controllers\UserController();
        $controller->login($path);
        break;*/
    
    case $path === '/' || $path === '/login':
        require __DIR__ . '/../app/views/login.php';
        break;
    
    // Vistas
    case $path === '/dashboard':
        if (!isset($_SESSION['authenticated']) || !$_SESSION['authenticated']) {
            header('Location: /sistemaProvale/public/login' );
            exit;
        }
        require __DIR__ . '/../app/views/dashboard/index.php';
        break;
    
    // RUTA
    default:
        http_response_code(404);
        echo json_encode([
            'error' => 'Ruta no encontrada',
            'path' => $path
        ]);
        break;
}

?>