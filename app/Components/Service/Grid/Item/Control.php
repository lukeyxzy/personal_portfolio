<?php

namespace App\Components\Service\Grid\Item;

use Nette\Application\UI\Control as NetteControl;
use Nette\Database\Table\ActiveRow;


class Control extends NetteControl{

    public function __construct(private ActiveRow $item, private int $default_layout) {}
  
    public function render():void {
        $this->template->service = $this->item;
        $this->template->benefits = $this->item->related("benefits");
        if($this->default_layout == 1) {
                    $this->template->render(__DIR__ . "/default.latte");
        }
        else {
                    $this->template->render(__DIR__ . "/button.latte");
        }

    }

}