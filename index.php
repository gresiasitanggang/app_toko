<?php
session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/vendor/autoload.php';


$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$pathParts = array_values(array_filter(explode('/', trim($path, '/'))));

$baseFolder = 'toko';
if (!empty($pathParts) && $pathParts[0] === $baseFolder) {
    array_shift($pathParts);
}

if (!isset($_SESSION['user_id'])) {
    $page = 'login';
} else {
    $page = $pathParts[0] ?? 'dashboard';
}

$param = $pathParts[1] ?? null;
$id    = $pathParts[2] ?? null;

$allowedControllers = [
    'user',
    'barang',
    'barang_masuk',
    'transaksi',
    'transaksi_detail',
    'login',
    'dashboard'
];

if (!preg_match('/^[a-zA-Z0-9_-]+$/', $page) || !in_array($page, $allowedControllers)) {
    http_response_code(404);
    include __DIR__ . "/app/views/404.php";
    exit;
}

$classBase = str_replace(' ', '', ucwords(str_replace('_', ' ', $page)));

$candidates = [
    __DIR__ . "/app/controllers/" . $classBase . "Controller.php",
    __DIR__ . "/app/controllers/Controller" . $classBase . ".php",
];

$controllerFile = null;
foreach ($candidates as $f) {
    if (file_exists($f)) {
        $controllerFile = $f;
        break;
    }
}

if (!$controllerFile) {
    http_response_code(404);
    include __DIR__ . "/app/views/404.php";
    exit;
}

require_once $controllerFile;

$classCandidates = [
    $classBase . 'Controller',
    'Controller' . $classBase
];

$controller = null;
foreach ($classCandidates as $cc) {
    if (class_exists($cc)) {
        $controller = new $cc($pdo);
        break;
    }
}

if (!$controller) {

    http_response_code(404);
    include __DIR__ . "/app/views/404.php";
    exit;
}

/* /toko/{page}/logout -> method logout() if exists */
if ($param === 'logout' && method_exists($controller, 'logout')) {
    $controller->logout();
    exit;
}


if ($param === 'add' && method_exists($controller, 'add')) {
    $controller->add();
    exit;
}

if ($param === 'edit' && $id && method_exists($controller, 'edit')) {
    $controller->edit($id);
    exit;
}

if ($param === 'hapus' && $id && method_exists($controller, 'hapus')) {
    $controller->hapus($id);
    exit;
}

if ($param === 'view' && method_exists($controller, 'view')) {
    if ($id) {
        $controller->view($id);
    } else {
        $controller->view();
    }
    exit;
}

if (!$param && method_exists($controller, 'view')) {
    $controller->view();
    exit;
}
if ($param === 'export' && method_exists($controller, 'export')) {
    $controller->export();
    exit;
}

if ($param === 'struk' && $id && method_exists($controller, 'struk')) {
    $controller->struk($id);
    exit;
}

if ($param === 'histori' && $id && method_exists($controller, 'histori')) {
    $controller->histori($id);
    exit;
}

http_response_code(404);
include __DIR__ . "/app/views/404.php";
exit;
