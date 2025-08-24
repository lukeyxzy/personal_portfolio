<?php

declare(strict_types=1);

namespace App\Presentation;


use App\Components\Benefits\Grid\PresenterTrait as benefitsGridTrait;
use App\Components\Faq\Grid\PresenterTrait as faqGridTrait;
use App\Components\Service\Grid\PresenterTrait as serviceGridTrait;
use App\Components\Success\Grid\PresenterTrait as successGridTrait;
use App\Components\ScrollItem\Grid\PresenterTrait as scrollItemGridTrait;
use App\Components\Contact\PresenterTrait as ContactTrait;
use App\Components\Contact\Extended\PresenterTrait as ContactExtendedTrait;
use App\Components\WhyUs\PresenterTrait as WhyUsTrait;

final class HomePresenter extends BasePresenter
{
    use benefitsGridTrait;
    use faqGridTrait;
    use serviceGridTrait;
    use successGridTrait;
    use scrollItemGridTrait;
     use ContactTrait;
     use ContactExtendedTrait;
     use WhyUsTrait;

     public function __construct() {
          
     }


   private int $limitSuccessItems = 6;
   private int $limitBenefits = 4;
   public function renderDefault():void {
          $this->template->canonical = 'https://www.unolab.cz/';
        $this->template->title = 'Tvorba webových stránek a e-shopů - Unolab | Ústí nad Orlicí 🌐';
        $this->template->description = 'Postavíme Vám web, který předběhne konkurenci - Od návrhu až po realizaci. 🌐 Zabýváme se tvorbou webových stránek, e-shopů, SEO optimalizací a unikátní grafiky.';
        $this->template->keywords = 'webové stránky, prezenční weby, realitní weby, e-shopové řešení, webové stránky pro živnostníky, weby pro malé firmy, weby pro kadeřnictví, web pro autoservis, webovky, vytvoření webu, web pro prezentaci, grafika, SEO, e-shopy, sociální sítě, tvorba webu, optimalizace pro vyhledávače';
   }

}