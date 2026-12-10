<?php
require __DIR__ . '/../vendor/autoload.php';

session_start();

$autorises = ['auth', 'espace', 'reservation'];
$c = $_GET['c'] ?? 'espace';
$a = $_GET['a'] ?? 'index';

if (is_string($c) && is_string($a)) {
    $c = strtolower($c);
    $classe = 'App\\Controllers\\' . ucfirst($c) . 'Controller';

    if (in_array($c, $autorises, true) && class_exists($classe) && !str_starts_with($a, '_')) {
        $controleur = new $classe();

        if (is_callable([$controleur, $a])) {
            $controleur->$a();
            exit;
        }
    }
}

http_response_code(404);
echo 'Page non trouvée';
