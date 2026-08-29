<?php

namespace Test;

use App\RouterFactory;
use Nette\Application\Routers\RouteList;
use Tester;
use Tester\Assert;

$container = require __DIR__ . '/bootstrap.php';

class MigrationSmokeTest extends Tester\TestCase
{
	public function testContainerAndRouter(): void
	{
		Assert::type(\Nette\DI\Container::class, $this->container);
		$router = (new RouterFactory)->createRouter();
		Assert::type(RouteList::class, $router);
	}

	private \Nette\DI\Container $container;

	public function __construct(\Nette\DI\Container $container)
	{
		$this->container = $container;
	}
}

(new MigrationSmokeTest($container))->run();
