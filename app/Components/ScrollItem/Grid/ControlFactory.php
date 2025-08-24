<?php


namespace App\Components\ScrollItem\Grid;

interface ControlFactory {
    public function create(int $mobileList = 0): Control;
}