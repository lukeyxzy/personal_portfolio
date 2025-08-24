<?php

namespace App\Components\ScrollItem\Grid;

trait PresenterTrait {
    
    private ControlFactory $scrollGridControlFactory;
    public function injectScrollGridControlFactory(ControlFactory $scrollGridControlFactory): void { 
        $this->scrollGridControlFactory = $scrollGridControlFactory;
     }

     
     public function createComponentScrollGrid(): Control {
        return $this->scrollGridControlFactory->create();
     }
     public function createComponentScrollMobile(): Control {
      // 1 for mobile list
        return $this->scrollGridControlFactory->create(1);
     }
}