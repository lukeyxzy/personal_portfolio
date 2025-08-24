<?php


namespace App\Components\AboutUs;



use Nette\Application\UI\Control as NetteControl;


class Control extends NetteControl
{

    public function __construct()  { 
      }

    public function render(): void    {
        $this->template->render(__DIR__ . '/default.latte');
    }
}