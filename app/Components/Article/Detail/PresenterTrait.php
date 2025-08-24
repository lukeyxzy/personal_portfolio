<?php


namespace App\Components\Article\Detail;



trait PresenterTrait{
    
    private ControlFactory $controlFactory;
    public function injectControlFactory(ControlFactory $controlFactory): void { 
        $this->controlFactory = $controlFactory;
     }
    
    public function createComponentArticleDetail(): Control {
        return $this->controlFactory->create($this->article);
    }

}