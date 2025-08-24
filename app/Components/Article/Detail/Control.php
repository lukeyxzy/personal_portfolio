<?php

namespace App\Components\Article\Detail;

use Nette\Application\UI\Control as NetteControl;
use Nette\Database\Table\ActiveRow;


class Control extends NetteControl {

    public function __construct(private ActiveRow $article) {}



    public function render() {
        $this->template->article = $this->article;
        $this->template->render(__DIR__ . "/default.latte");
    }



}