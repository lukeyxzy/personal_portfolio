<?php

namespace App\Components\Contact\Extended;

use Nette\Application\UI\Control;

trait PresenterTrait
{
    private ControlFactory $contactExtendedControlFactory;

    public function injectContactExtendedFactory(ControlFactory $contactExtendedControlFactory): void
    {
        $this->contactExtendedControlFactory = $contactExtendedControlFactory;
    }

    public function createComponentContactExtended(): Control
    {
        return $this->contactExtendedControlFactory->create();
    }


}