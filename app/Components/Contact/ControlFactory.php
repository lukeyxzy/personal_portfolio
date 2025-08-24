<?php


namespace App\Components\Contact;
interface ControlFactory {
    public function create(): Control;
}