<?php

namespace App\Components\AboutUs;

use Nette\Application\UI\Control;

trait PresenterTrait
{
    private ControlFactory $aboutUsControlFactory;

    public function injectAboutUsFactory(ControlFactory $aboutUsControlFactory): void
    {
        $this->aboutUsControlFactory = $aboutUsControlFactory;
    }

    public function createComponentAboutUs(): Control
    {
        return $this->aboutUsControlFactory->create();
    }
}