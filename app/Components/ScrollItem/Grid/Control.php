<?php

namespace App\Components\ScrollItem\Grid;

use Nette\Application\UI\Control as NetteControl;
use App\Model\ScrollItemsManager;
use App\Components\ScrollItem\Grid\Item\ControlFactory as ItemControlFactory;
use Nette\Application\UI\Multiplier;
use Nette\Database\Table\Selection;

class Control extends NetteControl
{

    private Selection $scrollItems;
    public function __construct(private ScrollItemsManager $scrollItemsManager, private ItemControlFactory $itemControlFactory, private int $mobileList = 0)  { 
        $this->scrollItems = $scrollItemsManager->getByDeviceType($mobileList);
      }

    public function render(): void    {
        $this->template->scrollItems = $this->scrollItems;
        $this->template->render(__DIR__ . '/default.latte');
    }


    public function createComponentItem(): Multiplier {
        $scrollItems = $this->scrollItems;
        $factory = $this->itemControlFactory;
        
        return new Multiplier(function(string $id) use ($scrollItems, $factory) {
            return $factory->create($scrollItems[(int) $id]);
        });
    }




    
}