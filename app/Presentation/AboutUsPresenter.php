<?php

declare(strict_types=1);

namespace App\Presentation;

use \App\Components\SubSite\Banner\PresenterTrait as bannerTrait;
use App\Components\Contact\PresenterTrait as ContactTrait;
use App\Components\AboutUs\PresenterTrait as AboutUsTrait;

final class AboutUsPresenter extends BasePresenter
{
    // define subsite_id for sub_banner load;
    private int $subsite_id = 3;
    use bannerTrait;
    use ContactTrait;
   use AboutUsTrait;
   
       public function renderDefault():void {
        $this->template->title = 'O našem týmu - Unolab | Ústí nad Orlicí 🌐';
        $this->template->description = 'Jsme fantaici ve světě webů a e-shopů. Náš tým se postará se o Vaší online vizitku. Jsme unolab, webová agentura z Ústí nad Orlicí';
        $this->template->keywords = 'Ústí nad Orlicí, webové stránky Ústí nad Orlicí, marketingová agentura Ústí nad Orlicí, grafika Ústí nad Orlicí, náš tým z Ústí nad Orlicí';
        $this->template->ogImage = $this->getHttpRequest()->getUrl()->getBaseUrl() . '/uploads/socialImage.webp';
   }

}