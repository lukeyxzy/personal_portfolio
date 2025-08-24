<?php


namespace App\Components\Contact\Form;


interface ControlFactory {
    public function create(bool $extendedTemplate = false): Control;
}