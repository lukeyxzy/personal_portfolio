<?php

declare(strict_types=1);

namespace App\Presentation;

use App\Model\CityManager;
use App\Components\SubSite\Banner\PresenterTrait as bannerTrait;
use App\Components\AboutUs\PresenterTrait as AboutUsTrait;
use Nette\Database\Table\ActiveRow;
use App\Components\Service\Grid\PresenterTrait as serviceGridTrait;
use App\Components\WhyUs\PresenterTrait as WhyUsTrait;
use App\Components\Contact\PresenterTrait as ContactTrait;
use App\Components\Contact\Extended\PresenterTrait as ContactExtendedTrait;

final class CityPresenter extends BasePresenter
{
       use bannerTrait;
       use AboutUsTrait;
       use serviceGridTrait;
      use WhyUsTrait;
      use ContactTrait;
      use ContactExtendedTrait;

      
    private ActiveRow $city;
    private int $subsite_id = 1;
   public function __construct(private CityManager $cityManager)
   {
   }

    
    public function actionDefault(string $slug): void {
        $this->city = $this->cityManager->getBySlug($slug);
    }



       public function renderDefault():void {
      $this->template->city = $this->city;
      $this->template->title = 'Tvorba webů ' . $this->city->title . ' | Unolab 🌐';
        $this->template->description = 'Tvoříme webové stránky ' . $this->city->sesty_pad . '. Pro lokální živnostníky a firmy budujeme weby & e-shopy s unikátní grafikou, která Vás odliší od konkurence.';
        $this->template->keywords = $this->city->title . ', tvorba webů ' . $this->city->sesty_pad . ', web pro kadeřnictví ' . $this->city->title . ', web pro autoservis ' . $this->city->title . ',tvorba webu pro Autoškolu ' . $this->city->sesty_pad . ', tvorba stránek ' . $this->city->sesty_pad . ', weby ' . $this->city->title;

   }

}