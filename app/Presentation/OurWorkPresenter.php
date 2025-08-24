<?php

declare(strict_types=1);

namespace App\Presentation;

use App\Components\SubSite\Banner\PresenterTrait as BannerTrait;

final class OurWorkPresenter extends BasePresenter
{
    // define subsite_id for sub_banner load;
    private int $subsite_id = 1;

    use BannerTrait;

       public function renderDefault():void {
        $this->template->title = 'Naše práce - Unolab | Ústí nad Orlicí 🌐';
        $this->template->description = 'Úspěšně vytvořené webové stránky pro naše klienty. U nás má zákazník vždy poslední slovo. Podívejte se na naše reference, které mluví za vše.';
        $this->template->keywords = 'naše webové stránky, reference, naše projekty, naše tvorba, webová tvorba, naše grafika, zrealizované stránky, tvorba webu pro kadeřnictví, webové stránky pro živnostníky, weby pro podnikatele';

   }

}