<?php

namespace App\Components\Contact;

use Nette\Application\UI\Control;

trait PresenterTrait
{
    private ControlFactory $contactControlFactory;

    public function injectContactFactory(ControlFactory $contactControlFactory): void
    {
        $this->contactControlFactory = $contactControlFactory;
    }

    public function createComponentContact(): Control
    {
        return $this->contactControlFactory->create();
    }


}