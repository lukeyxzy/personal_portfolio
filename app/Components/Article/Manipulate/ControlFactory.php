<?php

namespace App\Components\Article\Manipulate;



interface ControlFactory {
    public function create(callable $callback, array $article): Control;
}