<?php

namespace App\Components\Success\Grid;

trait PresenterTrait {
    
    private ControlFactory $successGridControlFactory;
    public function injectSuccessGridControlFactory(ControlFactory $successGridControlFactory): void { 
        $this->successGridControlFactory = $successGridControlFactory;
     }

     
     public function createComponentSuccessGrid(): Control {
        return $this->successGridControlFactory->create();
     }


     public function createComponentSuccessGridMobile(): Control {
        return $this->successGridControlFactory->create($this->limitSuccessItems);
     }

}