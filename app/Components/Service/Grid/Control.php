<?php
namespace App\Components\Service\Grid;

use Nette\Application\UI\Control as NetteControl;
use App\Model\ServiceManager;
use App\Components\Service\Grid\Item\ControlFactory as ItemControlFactory;
use Nette\Application\UI\Multiplier;
use Nette\Database\Table\Selection;

class Control extends NetteControl
{

    private Selection $services;
    private int $detail_layout;
    public function __construct(private ServiceManager $serviceManager, private ItemControlFactory $itemControlFactory, int $detail_layout = 0)  { 
        $this->services = $serviceManager->getAll();
        $this->detail_layout = $detail_layout;
      }

    public function render(): void    {
        $this->template->services = $this->services;
        $this->template->render(__DIR__ . '/default.latte');
    }


    public function createComponentItem(): Multiplier {
        $services = $this->services;
        $factory = $this->itemControlFactory;
        $detail_layout = $this->detail_layout;
        
        return new Multiplier(function(string $id) use ($services, $factory, $detail_layout) {
            return $factory->create($services[(int) $id], $detail_layout);
        });
    }




    
}