<?php

namespace App\Components\Article\Manipulate;


trait PresenterTrait{
    
    private ControlFactory $manipulateControlFactory;
    private array $articleToArray = ["id" => 0];
    public function injectManipulateControlFactory(ControlFactory $controlFactory): void { 
        $this->manipulateControlFactory = $controlFactory;
     }


    public function createComponentManipulateArticle(): Control {
               if (!$this->user->isLoggedIn()) {
                $this->flashMessage("Nejdříve se prosím přihlašte");
        }
        
        return $this->manipulateControlFactory->create([$this, "onSuccessManipulate"], $this->articleToArray);
    }

    public function onSuccessManipulate() {
        $this->flashMessage("Úspěšně odesláno");
        $this->redirect("Home:default");
    }

}