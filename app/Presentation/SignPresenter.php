<?php

declare(strict_types=1);

namespace App\Presentation;

use App\Components\Sign\In\PresenterTrait as SignInTrait;

class SignPresenter extends BasePresenter
{
    use SignInTrait;    

    public function actionOut() {
        $this->getUser()->logOut(true);
        $this->flashMessage("Byli jste odhlášeni.");
        $this->redirect("Home:default");
    }

public function beforeRender(): void
{
    parent::beforeRender();
    $this->setLayout(false);
}

}