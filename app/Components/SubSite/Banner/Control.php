<?php

namespace App\Components\SubSite\Banner;


use Nette\Application\UI\Control as NetteControl;
use App\Model\SubSiteBannerManager;
use Nette\Database\Table\ActiveRow;
use App\Model\CityManager;

class Control extends NetteControl
{

    private ActiveRow $inputData;
    private bool $citySite = false;
    public function __construct(private SubSiteBannerManager $bannerManager, private CityManager $cityManager, private int $subsite_id, private ?int $city_id = null)  { 
        if($city_id) {
            $this->inputData = $this->cityManager->getById($city_id);
           $this->citySite = true;
        }
        else {
               $this->inputData = $bannerManager->getById($subsite_id);
        }
      }

    public function render(): void    {
        $this->template->inputData = $this->inputData;
        $this->template->citySite = $this->citySite;
        $this->template->render(__DIR__ . '/default.latte');
    }
}