<?php

namespace App\Model;

use Nette\Database\Table\Selection;

class ScrollItemsManager extends BaseManager
{
    public function getTableName(): string {
        return "scrollItem";
    }

    public function getByDeviceType(int $mobileList = 0): Selection {
        if ($mobileList === 1) {
            return parent::getbyColumnName("mobile", "1");
        }
    return parent::getbyColumnName("mobile", "0");
        
    }
}