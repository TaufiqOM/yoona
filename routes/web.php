<?php

require_once __DIR__ . '/../app/autoload.php';

Auth::start();

$router = new Router();

// Middleware
$router->middleware('auth', function() {
    if (!Auth::check()) {
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
        
        if ($isAjax) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        
        Response::redirect(View::url('/login'));
        return false;
    }
    return true;
    return true;
});

$router->middleware('admin', function() {
    if (!Auth::check()) {
        Response::redirect(View::url('/login'));
        return false;
    }
    
    if (Auth::user()['role'] !== 'admin') {
        // If not admin, redirect to POS or show unauthorized
        Response::redirect(View::url('/pos'));
        return false;
    }
    
    return true;
});

// Guest Routes
$router->get('/', function() {
    if (Auth::check()) {
        if (Auth::user()['role'] === 'admin') {
            Response::redirect(View::url('/dashboard'));
        } else {
            Response::redirect(View::url('/pos'));
        }
    } else {
        Response::redirect(View::url('/login'));
    }
});

$router->get('/login', [
    'controller' => 'AuthController',
    'action' => 'showLoginForm'
]);

$router->post('/login', [
    'controller' => 'AuthController',
    'action' => 'login'
]);

$router->post('/logout', [
    'controller' => 'AuthController',
    'action' => 'logout',
    'middleware' => ['auth']
]);

// Protected Routes
$router->get('/dashboard', [
    'controller' => 'DashboardController',
    'action' => 'index',
    'middleware' => ['auth', 'admin']
]);

// Product Routes
$router->get('/products', [
    'controller' => 'ProductController',
    'action' => 'index',
    'middleware' => ['auth', 'admin']
]);

$router->get('/products/create', [
    'controller' => 'ProductController',
    'action' => 'create',
    'middleware' => ['auth', 'admin']
]);

$router->post('/products', [
    'controller' => 'ProductController',
    'action' => 'store',
    'middleware' => ['auth', 'admin']
]);

$router->get('/products/{id}/edit', [
    'controller' => 'ProductController',
    'action' => 'edit',
    'middleware' => ['auth', 'admin']
]);

$router->post('/products/{id}', [
    'controller' => 'ProductController',
    'action' => 'update',
    'middleware' => ['auth', 'admin']
]);

$router->post('/products/{id}/delete', [
    'controller' => 'ProductController',
    'action' => 'delete',
    'middleware' => ['auth', 'admin']
]);

// POS Routes
$router->get('/pos', [
    'controller' => 'PosController',
    'action' => 'index',
    'middleware' => ['auth']
]);

$router->post('/pos', [
    'controller' => 'PosController',
    'action' => 'store',
    'middleware' => ['auth']
]);

// Report Routes
$router->get('/reports', [
    'controller' => 'ReportController',
    'action' => 'index',
    'middleware' => ['auth', 'admin']
]);

return $router;
