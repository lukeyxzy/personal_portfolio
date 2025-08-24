<?php

declare(strict_types=1);

namespace App\Presentation;

use Nette\Application\UI\Presenter;
use App\Model\ArticleManager;

abstract class BasePresenter extends Presenter
{

    protected ArticleManager $articleManager;
    public function injectArticleManager(ArticleManager $articleManager): void {
        $this->articleManager = $articleManager;
    }

    protected function beforeRender(): void {
        parent::beforeRender();
        $this->template->articleCount = $this->articleManager->getAllCounted();
        $this->template->ogImage = $this->getHttpRequest()->getUrl()->getBaseUrl() . '/uploads/socialImage.webp';
        $this->template->url = $this->getHttpRequest()->getUrl();
    }
    
}