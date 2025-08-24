<?php

namespace App\Components\SubSite\Banner;

use Nette\Application\UI\Control;

trait PresenterTrait
{
    private ControlFactory $bannerControlFactory;

    public function injectServiceBannerFactory(ControlFactory $bannerControlFactory): void
    {
        $this->bannerControlFactory = $bannerControlFactory;
    }

    public function createComponentSubSiteBanner(): Control
    {
        $subsiteId = $this->subsite_id;
        $cityId = null;

        if (property_exists($this, 'city') && isset($this->city->id)) {
            $cityId = $this->city->id;
        }

        return $this->bannerControlFactory->create($subsiteId, $cityId);
    }
}