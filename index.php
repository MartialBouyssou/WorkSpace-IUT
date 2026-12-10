<?php
require __DIR__ . '/vendor/autoload.php';

session_start();
$autorises = ['Auth', 'Espace', 'Reservation'];
$c = $_GET['c'] ?? 'Espace';
$a = $_GET['a'] ?? 'index';
$classe = 'App\\Controllers\\' . $c . 'Controller';
if (in_array($c, $autorises, true) && class_exists($classe) && !str_starts_with($a, '_')) {
    $controleur = new $classe();
    if (is_callable([$controleur, $a])) {
        $controleur->$a();
        exit;
    }
}
$_SESSION['message'] = ['danger' => 'Page non trouvée'];
header('Location: index.php');
