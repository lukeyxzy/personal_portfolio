<?php

namespace App\Components\Article\Grid;

interface ControlFactory {
    public function create(int $category_id): Control;
}