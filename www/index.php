<?php

// Let PHP's built-in server serve existing CSS, JS and image files directly.
// Without this, every asset request reaches the Nette router and has no route.
if (PHP_SAPI === 'cli-server') {
	$requestedPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
	$documentRoot = realpath(__DIR__);
	$requestedFile = realpath(__DIR__ . '/' . ltrim((string) $requestedPath, '/'));
	if ($documentRoot && $requestedFile && str_starts_with($requestedFile, $documentRoot . DIRECTORY_SEPARATOR) && is_file($requestedFile)) {
		return false;
	}
}

// Uncomment this line if you must temporarily take down your site for maintenance.
// require '.maintenance.php';
define('WWW_DIR', __DIR__);
$container = require __DIR__ . '/../app/bootstrap.php';

$container->getService('application')->run();
