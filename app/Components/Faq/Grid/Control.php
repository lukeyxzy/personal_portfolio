<?php

namespace App\Components\Faq\Grid;

use Nette\Application\UI\Control as NetteControl;
use App\Model\FaqManager;
use App\Components\Faq\Grid\Item\ControlFactory as ItemControlFactory;
use Nette\Application\UI\Multiplier;
use Nette\Database\Table\Selection;

class Control extends NetteControl
{

    private Selection $faqs;
    public function __construct(private FaqManager $faqManager, private ItemControlFactory $itemControlFactory)  { 
        $this->faqs = $faqManager->getAll();
      }

    public function render(): void    {
        $this->template->faqs = $this->faqs;
        $this->template->render(__DIR__ . '/default.latte');
    }


    public function createComponentItem(): Multiplier {
        $faqs = $this->faqs;
        $factory = $this->itemControlFactory;
        
        return new Multiplier(function(string $id) use ($faqs, $factory) {
            return $factory->create($faqs[(int) $id]);
        });
    }




    
}