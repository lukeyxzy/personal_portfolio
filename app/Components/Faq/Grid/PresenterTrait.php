<?php

namespace App\Components\Faq\Grid;

trait PresenterTrait {
    
    private ControlFactory $faqGridControlFactory;

    public function injectFaqGridControlFactory(ControlFactory $faqGridControlFactory): void { 
        $this->faqGridControlFactory = $faqGridControlFactory;
    }

    public function createComponentFaqGrid(): Control {
        return $this->faqGridControlFactory->create();
    }

}