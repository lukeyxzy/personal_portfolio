<?php

namespace App\Components\Contact\Extended;

use Nette\Application\UI\Control as NetteControl;
use App\Components\Contact\Form\ControlFactory as ItemControlFactory;

class Control extends NetteControl
{

    public function __construct(private ItemControlFactory $contactExtendedFormControlFactory)
    {

    }

    public function createComponentContactExtendedForm(): NetteControl
    {
        return $this->contactExtendedFormControlFactory->create(true);
    }


    public function render(): void
    {
        $this->template->render(__DIR__ . '/default.latte');
    }




}