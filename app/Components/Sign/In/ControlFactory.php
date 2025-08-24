<?php

namespace App\Components\Sign\In;


interface ControlFactory {
    public function create(callable $callback): Control; 
}