<?php

namespace App\Components\Article\Detail;

use Nette\Database\Table\ActiveRow;

interface ControlFactory {

    public function create(ActiveRow $article): Control;
}