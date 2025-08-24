<?php

namespace App\Components\Contact;

use Nette\Application\UI\Control as NetteControl;
use App\Components\Contact\Form\ControlFactory as ItemControlFactory;

class Control extends NetteControl
{

    public function __construct(private ItemControlFactory $contactFormControlFactory)
    {

    }

    public function createComponentContactForm(): NetteControl
    {
        return $this->contactFormControlFactory->create();
    }


    public function render(): void
    {
        $this->template->render(__DIR__ . '/default.latte');
    }




}