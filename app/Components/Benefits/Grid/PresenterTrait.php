<?php

namespace App\Components\Benefits\Grid;

trait PresenterTrait {
    
    private ControlFactory $benefitsGridControlFactory;
    public function injectServiceGridControlFactory(ControlFactory $benefitsGridControlFactory): void { 
        $this->benefitsGridControlFactory = $benefitsGridControlFactory;
     }

     
     public function createComponentBenefitsGrid(): Control {
        return $this->benefitsGridControlFactory->create($this->limitBenefits);
     }

}