<?php

namespace App\Components\Article\Grid;


trait PresenterTrait {

    private ControlFactory $articleGridControlFactory;
    public function injectProductGridControlFactory(ControlFactory $articleGridControlFactory) {
        $this->articleGridControlFactory = $articleGridControlFactory;
    }

    protected function getCategoryId(): int {
        return 0;
    }

    public function createComponentArticleGrid(): Control {
        return $this->articleGridControlFactory->create($this->getCategoryId());
    }


}