<?php

require __DIR__ . '/../vendor/autoload.php';
\Kdyby\Replicator\Container::register();

$configurator = new Nette\Configurator;

$configurator->setDebugMode(array('147.231.26.31'));  // debug mode MUST NOT be enabled on production server

$configurator->enableDebugger(__DIR__ . '/../log');

$configurator->setTempDirectory(__DIR__ . '/../temp');

	$configurator->createRobotLoader()
		->addDirectory(__DIR__)
		->addDirectory(__DIR__ . '/../vendor/kdyby')
		->addDirectory(__DIR__ . '/../vendor/mesour')
	->register();

$configurator->addConfig(__DIR__ . '/config/config.neon');
$configurator->addConfig(__DIR__ . '/config/config.product.neon');
$dockerConfig = __DIR__ . '/config/config.docker.neon';
if (getenv('SKYQUALITY_DOCKER') === '1' && is_file($dockerConfig)) {
	$configurator->addConfig($dockerConfig);
}
$localConfig = __DIR__ . '/config/config.local.neon';
if (is_file($localConfig)) {
	$configurator->addConfig($localConfig);
}

$container = $configurator->createContainer();

return $container;
