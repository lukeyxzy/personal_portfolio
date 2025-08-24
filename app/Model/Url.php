<?php

namespace App\Model;


class Url {
	public $loc;
	public $lastmod;
	public $frequency;
	public $priority;

	public function __construct(string $loc, \DateTime $lastmod, string $frequency, float $priority)
	{
		$this->loc = $loc;
		$this->lastmod = $lastmod;
		$this->frequency = $frequency;
		$this->priority = $priority;
	}
}