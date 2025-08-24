<?php

declare(strict_types=1);

namespace App\Presentation;


final class PrivacyPolicyPresenter extends BasePresenter
{
  
   
       public function renderDefault():void {
        $this->template->title = 'Zásady zpracování osobních údajů - Unolab | Ústí nad Orlicí 🌐';
        $this->template->description = 'Naše podmínky zpracování osobních údajů.';
        $this->template->keywords = 'podmínky webu, podmínky spolupráce, podmínky realizace';

   }

}