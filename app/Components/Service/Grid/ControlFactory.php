<?php

namespace App\Components\Service\Grid;

interface ControlFactory {
    public function create(int $detail_layout = 0): Control;
}