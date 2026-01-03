<?php
// public/index.php
session_start();

// Get URL parameters
$page = isset($_GET['page']) ? $_GET['page'] : 'auth';
$action = isset($_GET['action']) ? $_GET['action'] : 'login';

// Route the request
if ($page == 'auth') {
    require_once __DIR__ . '/../app/Controllers/AuthController.php';
    $controller = new AuthController();
    
    if ($action == 'login') {
        $controller->login();
    } elseif ($action == 'register') {
        $controller->register();
    } elseif ($action == 'authenticate') {
        $controller->authenticate();
    } elseif ($action == 'store') {
        $controller->store();
    } elseif ($action == 'logout') {
        $controller->logout();
    } else {
        $controller->login();
    }
    
} elseif ($page == 'student') {
    require_once __DIR__ . '/../app/Controllers/StudentController.php';
    $controller = new StudentController();

    if ($action == 'index') {
        $controller->index();
    } elseif ($action == 'create') {
        $controller->create();
    } elseif ($action == 'store') {
        $controller->store();
    } elseif ($action == 'edit') {
        $controller->edit();
    } elseif ($action == 'update') {
        $controller->update();
    } elseif ($action == 'delete') {
        $controller->delete();
    } else {
        $controller->index();
    }
} else {
    echo "404 - Page Not Found";
}
?>