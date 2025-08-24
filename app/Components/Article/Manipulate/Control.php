<?php
namespace App\Components\Article\Manipulate;

use App\Model\ArticleManager;
use App\Model\CategoryManager;
use Nette\Application\UI\Control as NetteControl;
use Nette\Application\UI\Form;

class Control extends NetteControl {

    private $callback;

    public function __construct(callable $callback, private FormFactory $formFactory,private ArticleManager $articleManager, private CategoryManager $categoryManager, private array $article) {
        $this->callback = $callback;
    }


    public function render() {
        $this->template->render(__DIR__ . "/default.latte");
    }


    public function createComponentManipulateForm():Form {
        $form = $this->formFactory->create($this->article);
        $form->onSuccess[] = $this->callback;
        return $form;
    }

}