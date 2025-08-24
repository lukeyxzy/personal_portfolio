<?php

declare(strict_types=1);

namespace App\Presentation;

use App\Components\SubSite\Banner\PresenterTrait as bannerTrait;
use App\Components\Article\Grid\PresenterTrait as gridPresenterTrait;
   

final class BlogPresenter extends BasePresenter
{
    // define subsite_id for sub_banner load;
    private int $subsite_id = 5;

    use bannerTrait;
    use gridPresenterTrait;

       public function renderDefault():void {
        $this->template->title = 'Naše články - Unolab | Ústí nad Orlicí 🌐';
        $this->template->description = 'Přečtěte si náš blog o novinkách ze světa internetu. Poradíme Vám, jak být úspěšný v online světě, jak být na prvních příčkách ve vyhledávání a hlavně, jak přivádět zákazníky přes Váš web.';
        $this->template->keywords = 'SEO Optimalizace, online marketing, jak zlepšit seo, jak zrychlit web, jak získat poptávky z webu';
   }




    public function getCategoryBadgeClass(int $id): string {
    return match($id) {
        1 => 'bg-primary',
        2 => 'bg-success',
        3 => 'bg-info',
        4 => 'bg-danger',
        default => 'bg-warning',
    };
}


}