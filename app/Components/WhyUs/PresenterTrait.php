<?php

namespace App\Components\WhyUs;

use Nette\Application\UI\Control;

trait PresenterTrait
{
    private ControlFactory $whyUsControlFactory;

    public function injectWhyUsFactory(ControlFactory $whyUsControlFactory): void
    {
        $this->whyUsControlFactory = $whyUsControlFactory;
    }

    public function createComponentWhyUs(): Control
    {
        return $this->whyUsControlFactory->create();
    }
}