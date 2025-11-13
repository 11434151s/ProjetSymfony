<?php
// public/index.php - minimal front controller for local testing
use Symfony\Component\HttpFoundation\Request;

require __DIR__.'/../vendor/autoload.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Very small router just for this skeleton (for local preview without full Symfony stack)
if ($uri === '/' || $uri === '') {
    require __DIR__.'/../templates/home.html.twig.php';
    exit;
}
if ($uri === '/dashboard') {
    require __DIR__.'/../templates/dashboard.html.twig.php';
    exit;
}
if ($uri === '/evenements') {
    require __DIR__.'/../templates/evenements.html.twig.php';
    exit;
}
if ($uri === '/outils') {
    require __DIR__.'/../templates/outils.html.twig.php';
    exit;
}
if ($uri === '/securite') {
    require __DIR__.'/../templates/securite.html.twig.php';
    exit;
}
if ($uri === '/localisation') {
    require __DIR__.'/../templates/localisation.html.twig.php';
    exit;
}
if ($uri === '/membres') {
    require __DIR__.'/../templates/membres.html.twig.php';
    exit;
}
if ($uri === '/statistiques') {
    require __DIR__.'/../templates/statistiques.html.twig.php';
    exit;
}
if ($uri === '/login') {
    require __DIR__.'/../templates/login.html.twig.php';
    exit;
}
if ($uri === '/signup') {
    require __DIR__.'/../templates/signup.html.twig.php';
    exit;
}
if ($uri === '/profile') {
    require __DIR__.'/../templates/profile.html.twig.php';
    exit;
}

http_response_code(404);
echo "404 - Not Found";
