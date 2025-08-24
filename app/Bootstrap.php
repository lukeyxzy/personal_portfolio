<?php



declare(strict_types=1);



namespace App;



use Nette;

use Nette\Bootstrap\Configurator;



class Bootstrap

{

	private Configurator $configurator;

	private string $rootDir;



	public function __construct()

	{

		$this->rootDir = dirname(__DIR__);

		$this->configurator = new Configurator;



		$this->configurator->setTempDirectory($this->rootDir . '/temp');

	}



	public function bootWebApplication(): Nette\DI\Container

	{

		$this->initializeEnvironment();

		$this->setupContainer();



		$container = $this->configurator->createContainer();



		$this->enforceHttps();



		return $container;

	}



	public function initializeEnvironment(): void

	{

$this->configurator->setDebugMode('109.81.90.18'); // Tvoje IP

		$this->configurator->enableTracy($this->rootDir . '/log');



		$this->configurator->createRobotLoader()

			->addDirectory(__DIR__)

			->register();

	}



	private function setupContainer(): void

	{

		$configDir = $this->rootDir . '/config';

		$this->configurator->addConfig($configDir . '/common.neon');

		$this->configurator->addConfig($configDir . '/services.neon');

		$this->configurator->addConfig($configDir . '/local.neon');

	}



/**

	 * Vynutí HTTPS přesměrování

	 */

	private function enforceHttps(): void

	{

		if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off') {

			$uri = 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

			header('Location: ' . $uri, true, 301);

			exit;

		}

	}



	

}

	