<?php

namespace App\Components\Success\Grid;

interface ControlFactory {
    public function create(int $limitSuccessItems = 0): Control;
}