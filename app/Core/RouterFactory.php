<?php

declare(strict_types=1);

namespace App\Core;

use Nette;
use Nette\Application\Routers\RouteList;


final class RouterFactory
{
	use Nette\StaticClass;

	public static function createRouter(): RouteList
	{
		$router = new RouteList;
		$router->addRoute('sitemap.xml', 'Sitemap:default');
		$router->addRoute('admin', 'Sign:in');
		$router->addRoute('reference', 'OurWork:default');
		$router->addRoute('sluzby', 'Services:default');
		$router->addRoute('o-nas', 'AboutUs:default');
		$router->addRoute('kontakt', 'Contact:default');
		$router->addRoute('tvorba-webovych-stranek-<slug>', 'City:default');
		$router->addRoute('clanky', 'Blog:default');
		$router->addRoute('clanek/<slug>', 'Article:default');
		$router->addRoute('<presenter>/<action>[/<id>]', 'Home:default');
		return $router;
	}
}