<?php

namespace App\Components\Article\Grid;

use Nette\Application\UI\Multiplier;
use Nette\Application\UI\Control as NetteControl;
use App\Model\ArticleManager;
use App\Components\Article\Grid\Item\ControlFactory as ItemControlFactory;
use Nette\Database\Table\Selection;

class Control extends NetteControl{


    private Selection $articles;
    public function __construct(private ArticleManager $articleManager, private ItemControlFactory $controlFactory, int $category_id) {

        $this->articles = $this->getArticles($category_id)->order("created_at DESC");
    }
  
    private function getArticles(int $category_id): Selection {
                if($category_id > 0) {
                    return $this->articleManager->getbyColumnName("category_id", $category_id);
                }
                else {
                    return $this->articleManager->getAll();
                }

    }

    public function render():void {
        $this->template->articles = $this->articles;
        $this->template->render(__DIR__ . "/default.latte");
    }


    public function createComponentItem(): Multiplier {
        $articles = $this->articles;
        $factory = $this->controlFactory;
 
        return new Multiplier(function (string $id) use ($articles, $factory) {
            return $factory->create($articles[(int) $id]);
        });
    }
}