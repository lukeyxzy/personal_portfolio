<?php


namespace App\Components\SubSite\Banner;

interface ControlFactory {
    public function create(int $subsite_id, ?int $city_id = null): Control;
}