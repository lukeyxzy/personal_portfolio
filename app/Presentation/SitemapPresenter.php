<?php

namespace App\Presentation;

use App\Model\Url;
use App\Model\ArticleManager;
use App\Model\CityManager;
use Nette\Application\UI\Presenter;

class SitemapPresenter extends Presenter
{

    public function __construct(private ArticleManager $articleManager, private CityManager $cityManager)
    {    }
    
	public function renderDefault(): void
{
    $this->getHttpResponse()->setHeader('Content-Type', 'text/xml');

    //Staticke urls
    $urls = [
        new Url($this->link('//Home:default'), new \DateTime(), 'always', 1),
        new Url($this->link('//Services:default'), new \DateTime(), 'always', 1),
        new Url($this->link('//OurWork:default'), new \DateTime(), 'always', 1),
        new Url($this->link('//Contact:default'), new \DateTime(), 'always', 1),
        new Url($this->link('//AboutUs:default'), new \DateTime(), 'always', 1),
    ];

    $articles = $this->articleManager->getAll();
            foreach ($articles as $article) {
            $url = $this->link('//Article:default', ['slug' => $article->slug]);

            $urls[] = new Url($url, $article->created_at, 'weekly', 0.8);
        }
    $cities = $this->cityManager->getAll();
    foreach($cities as $city) {
             $url = $this->link('//City:default', ['slug' => $city->slug]);

            $urls[] = new Url($url, new \DateTime(), 'always', 0.8);
    }
        $this->template->urls = $urls;
    }
    
}
    