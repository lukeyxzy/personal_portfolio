<?php

declare(strict_types=1);

namespace App\Presentation;

use App\Components\SubSite\Banner\PresenterTrait as bannerTrait;
use App\Components\Service\Grid\PresenterTrait as serviceGridTrait;
use App\Components\Contact\Extended\PresenterTrait as ContactExtendedTrait;
use App\Components\Contact\PresenterTrait as ContactTrait;

final class ServicesPresenter extends BasePresenter
{
    // define subsite_id for sub_banner load;
    private int $subsite_id = 2;

    use bannerTrait;
   use serviceGridTrait;
   use ContactExtendedTrait;
   use ContactTrait;
   
   public function renderDefault():void {
        $this->template->title = 'Naše služby - Unolab | Ústí nad Orlicí 🌐';
        $this->template->description = 'Prezenční weby, realitní weby, rezervační systémy, realtní weby a další služby, které nabízíme. Podívejte se na naše portfolio.';
        $this->template->keywords = 'prezenční web, realitní web, rezervační systémy, web pro kadeřnictví, weby pro živnostníky, e-shop, služby, naše služby, portfolio, co nabízíme, unolab weby, typy webů, jak děláme weby';

   }

}