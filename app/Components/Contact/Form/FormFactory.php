<?php


namespace App\Components\Contact\Form;

use Nette\Application\UI\Form;
use App\Model\MailManager;
use stdClass;

class FormFactory {

   public function __construct(private MailManager $mailManager) {}

    public function create(): Form {
       $form = new Form();
        $form->addText('name', 'Jméno')
            ->setRequired('Vyplňte prosím své jméno.')
                ->setHtmlAttribute('placeholder', 'Vaše jméno');

        $form->addEmail('email', 'E-mail')
            ->setRequired('Vyplňte prosím svůj e-mail.')
                ->setHtmlAttribute('placeholder', 'vas@email.cz');

        $form->addText('phone', 'Telefon')
            ->setRequired('Vyplňte prosím své telefonní číslo.')
                ->setHtmlAttribute('placeholder', '+420 123 456 789');

        $form->addTextArea('message')
            ->setRequired('Napište prosím zprávu.');

        $form->addSubmit('send');
       $form->onSuccess[] = [$this, "onSuccess"];
       return $form;
    }

    public function onSuccess(Form $form, stdClass $values): void {
     $this->mailManager->send($values);
    }




}