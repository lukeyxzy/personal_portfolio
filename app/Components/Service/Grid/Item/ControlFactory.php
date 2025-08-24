<?php

namespace App\Components\Service\Grid\Item;

use Nette\Database\Table\ActiveRow;

class ControlFactory {

    public function __construct() {}

    public function create(ActiveRow $item, int $detail_layout): Control {
        return new Control($item, $detail_layout);
    }
}