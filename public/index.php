<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$inputType = $_GET['type'] ?? ($path === '/json' ? 'json' : 'form');

$view = $inputType === 'json' ? 'json' : 'form';
$pageTitle = $view === 'json' ? 'Versión JSON' : 'Versión HTML';

require __DIR__ . '/../resources/views/layout.php';
