<?php

namespace App\Components\Contact\Form;

use Nette\Application\UI\Control as NetteControl;
use Nette\Application\UI\Form;
use stdClass;

class Control extends NetteControl
{
    private string $renderTemplate;

    public function __construct(
        private FormFactory $formFactory,
        bool $extendedTemplate
    ) {
        $this->renderTemplate = $extendedTemplate
            ? __DIR__ . '/extended.latte'
            : __DIR__ . '/default.latte';
    }

    public function render(): void
    {
        $this->template->render($this->renderTemplate);
    }

    public function createComponentContactForm(): Form
    {
        $form = $this->formFactory->create();
        $form->onSuccess[] = [$this, 'onSuccessContactForm'];
        return $form;
    }

    public function onSuccessContactForm(Form $form, stdClass $values): void
    {
        $this->getPresenter()->flashMessage(
            'Úspěšně odesláno! Ozveme se Vám co nejdříve to bude možné.',
            'success'
        );

        if ($this->getPresenter()->isAjax()) {
            $form->setValues([], true);
            $this->redrawControl('contactForm');
            $this->getPresenter()->redrawControl('flashes');
        }
    }
}