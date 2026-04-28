<?php

require_once __DIR__ . '/bootstrap.php';

$page   = $_GET['page']   ?? 'dashboard';
$action = $_GET['action'] ?? 'index';

$routes = [
    'login'    => ['controller' => 'AuthController',     'actions' => ['index' => 'showLogin', 'post' => 'login']],
    'register' => ['controller' => 'AuthController',     'actions' => ['index' => 'showRegister', 'post' => 'register']],
    'logout'   => ['controller' => 'AuthController',     'actions' => ['index' => 'logout']],
    'dashboard'=> ['controller' => 'DashboardController','actions' => ['index' => 'index']],
    'schedule' => ['controller' => 'ScheduleController', 'actions' => ['index' => 'index','store' => 'store','update' => 'update','delete' => 'delete','get' => 'getOne','get_today_json' => 'getTodayJson']],
    'tasks'    => ['controller' => 'TaskController',     'actions' => ['index' => 'index','store' => 'store','update' => 'update','delete' => 'delete','status' => 'updateStatus','get' => 'getOne','get_deadline_json' => 'getDeadlineJson']],
    'tracker'  => ['controller' => 'TrackerController',  'actions' => ['index' => 'index','start' => 'start','stop' => 'stop','delete' => 'delete','status' => 'status']],
    'calendar' => ['controller' => 'CalendarController', 'actions' => ['index' => 'index','day' => 'getDay']],
    'reports'  => ['controller' => 'ReportController',   'actions' => ['index' => 'index']],
    'profile'  => ['controller' => 'ProfileController',  'actions' => ['index' => 'index','update' => 'update','password' => 'changePassword']],
    'notes'    => ['controller' => 'NoteController',     'actions' => ['index' => 'index','store' => 'store','update' => 'update','delete' => 'delete','pin' => 'pin','get' => 'getOne']],
];

if (!isset($routes[$page])) {
    if (Auth::check()) {
        header('Location: ?page=dashboard');
    } else {
        header('Location: ?page=login');
    }
    exit;
}

$route      = $routes[$page];
$controller = new $route['controller']();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($route['actions']['post'])) {
    $method = $route['actions']['post'];
} elseif (isset($route['actions'][$action])) {
    $method = $route['actions'][$action];
} else {
    $method = $route['actions']['index'];
}

$controller->$method();
