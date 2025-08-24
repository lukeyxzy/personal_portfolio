<?php

declare(strict_types=1);

namespace App\Presentation;

use App\Model\ArticleManager;
use App\Components\Article\Detail\PresenterTrait AS detailPresenterTrait;
use App\Components\Article\Manipulate\PresenterTrait AS manipulatePresenterTrait;
use Nette\Database\Table\ActiveRow;


final class ArticlePresenter extends BasePresenter
{

    use detailPresenterTrait;
    use manipulatePresenterTrait;

    private ActiveRow $article; 


    public function beforeRender(): void
    {
    parent::beforeRender();

    if ($this->getAction() === 'add' || $this->getAction() === "edit") {
        $this->setLayout(false);
    }
    }

    public function actionDefault(string $slug): void {
        $this->article = $this->articleManager->getBySlug($slug);
        $this->trackVisit();
    }

    public function renderDefault(string $slug): void {
          $this->template->title = $this->article->title . ' | Unolab 🌐';
        $this->template->description = $this->article->seo_description;
        $this->template->keywords = 'náš článek, jak na web, jak uspět v online světě';

    }

    public function startup() {
        parent::startup();
        $article_id = (int) $this->getParameter("id");

        if($article_id) {
                $this->article = $this->checkArticleExistence($article_id);
        }
    }

    
    public function actionEdit(int $id):void {

    } 
    
    
    public function actionDelete(int $id): void {
           if ($this->articleManager->delete($id)){
            $this->flashMessage("Úspěšně odstraněno.");
            $this->redirect("Home:default");
        }
    }

    private function checkArticleExistence(int $id): ActiveRow {
        $article = $this->articleManager->getById($id);
        if(!$article) {
             $this->error("Tento článek neexistuje.", 404);
        }
        return $article;
    }

    private function trackVisit(): void
    {
    if (!$this->getHttpRequest()->getCookie('visited_' . $this->article->id)) {
        $this->articleManager->saveVisit((int) $this->article->id);

        $this->getHttpResponse()->setCookie('visited_' . $this->article->id, '1', time() + 3600);
    }
}
}