<?php

declare(strict_types=1);

namespace App\Presentation;

use App\Components\SubSite\Banner\PresenterTrait as bannerTrait;
use App\Components\Contact\PresenterTrait as ContactTrait;

final class ContactPresenter extends BasePresenter
{
    // define subsite_id for sub_banner load;
    private int $subsite_id = 4;

    use bannerTrait;
      use ContactTrait;
   
       public function renderDefault():void {
        $this->template->title = 'Kontaktujte nás - Unolab | Ústí nad Orlicí 🌐';
        $this->template->description = 'Spojte se s námi pro vytvoření poutavého webu, který zákazníky přiláká k Vaším službám';
        $this->template->keywords = 'kontaktní formulář, kontakt unolab, unolab telefon, Váš e-mail, unolab sídlo, kontakty na firmu, poptávka, poptávkový formulář';

   }

}