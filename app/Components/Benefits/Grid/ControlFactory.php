<?php


namespace App\Components\Benefits\Grid;

interface ControlFactory {
    public function create(?int $limitBenefits = null): Control;
}