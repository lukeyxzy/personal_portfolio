<?php

namespace App\Components\Success\Grid;

use Nette\Application\UI\Control as NetteControl;
use App\Model\SuccessManager;
use App\Components\Success\Grid\Item\ControlFactory as ItemControlFactory;
use Nette\Application\UI\Multiplier;
use Nette\Database\Table\Selection;

class Control extends NetteControl
{

    private Selection $successes;
    public function __construct(private SuccessManager $successManager, private ItemControlFactory $itemControlFactory, int $limitSuccessItems = 0)  { 

        if($limitSuccessItems > 0) {
              $this->successes = $successManager->getAll()->limit($limitSuccessItems);
        } else {
                  $this->successes = $successManager->getAll();
      }
    }
    
    public function render(): void    {
        $this->template->successes = $this->successes;
        $this->template->render(__DIR__ . '/default.latte');
    }


    public function createComponentItem(): Multiplier {
        $successes = $this->successes;
        $factory = $this->itemControlFactory;
        
        return new Multiplier(function(string $id) use ($successes, $factory) {
            return $factory->create($successes[(int) $id]);
        });
    }




    
}