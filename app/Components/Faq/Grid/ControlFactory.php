<?php


namespace App\Components\Faq\Grid;

interface ControlFactory {
    public function create(): Control;
}