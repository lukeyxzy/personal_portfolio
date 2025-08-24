<?php

namespace App\Components\Service\Grid;

trait PresenterTrait {
    
    private ControlFactory $serviceGridControlFactory;
    public function injectSuberviceGridControlFactory(ControlFactory $serviceGridControlFactory): void { 
        $this->serviceGridControlFactory = $serviceGridControlFactory;
     }

     
     public function createComponentServiceGrid(): Control {
        return $this->serviceGridControlFactory->create();
     }

     public function createComponentServiceGridDetailed(): Control {
      // 1 for detail layout
        return $this->serviceGridControlFactory->create(1);
     }

}