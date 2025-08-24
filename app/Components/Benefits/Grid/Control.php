<?php

namespace App\Components\Benefits\Grid;

use Nette\Application\UI\Control as NetteControl;
use App\Model\BenefitsManager;
use App\Components\Benefits\Grid\Item\ControlFactory as ItemControlFactory;
use Nette\Application\UI\Multiplier;
use Nette\Database\Table\Selection;

class Control extends NetteControl
{

    private Selection $benefits;
    public function __construct(private BenefitsManager $benefitsManager, private ItemControlFactory $itemControlFactory, ?int $limitBenefits = null)  { 
        if($limitBenefits !== null)
        {
            $this->benefits = $benefitsManager->getAll()->limit($limitBenefits);
        }
        else {
            $this->benefits = $benefitsManager->getAll();
        }
      }

    public function render(): void    {
        $this->template->benefits = $this->benefits;
        $this->template->render(__DIR__ . '/default.latte');
    }


    public function createComponentItem(): Multiplier {
        $benefits = $this->benefits;
        $factory = $this->itemControlFactory;
        
        return new Multiplier(function(string $id) use ($benefits, $factory) {
            return $factory->create($benefits[(int) $id]);
        });
    }




    
}