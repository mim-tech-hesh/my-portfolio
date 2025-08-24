<?php
// index.php — Front Controller (Simple MVC Router)

declare(strict_types=1);

// Autoload (very simple for this small project)
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/app/controllers/' . $class . '.php',
        __DIR__ . '/app/models/' . $class . '.php',
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// Basic Routing
$page = $_GET['page'] ?? 'home';
$controller = new PagesController();

$allowed = ['home','about','resume','skills','projects','contact'];
if (!in_array($page, $allowed, true)) {
    http_response_code(404);
    $page = 'home';
}

echo $controller->render($page);
