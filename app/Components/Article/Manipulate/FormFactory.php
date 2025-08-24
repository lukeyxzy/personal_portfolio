<?php

namespace App\Components\Article\Manipulate;

use Nette\Application\UI\Form;
use App\Model\ArticleManager;
use App\Model\CategoryManager;
use Nette\Utils\Strings;

class FormFactory {

   private array $article;
    public function __construct(private ArticleManager $articleManager, private CategoryManager $categoryManager) {}

    public function create(array $article): Form {
      $this->article = $article;

       $form = new Form();
       $form->addText("title", "Název: ")->setRequired("Povinné pole.");
       $form->addUpload('img_file_name', 'Obrázek:')->addRule($form::MIME_TYPE, 'webp nahraj more', ['image/webp'])
           ->addRule($form::MAX_FILE_SIZE, 'Maximální velikost souboru je 2MB', 2 * 1024 * 1024)
           ->setRequired("Povinné pole.");
       $form->addTextArea("description", "Popis: ")->setHtmlAttribute("class", "editor")->setRequired("Povinné pole.");
       $form->addSelect("category_id", "Kategorie:", $this->getCategories())->setRequired("Povinné pole.");;
       $form->addSubmit("send", "Odeslat");
       $form->onSuccess[] = [$this, "onSuccess"];
       $form->setDefaults($article);
       return $form;
    }

 public function onSuccess(Form $form, array $values): void {
    $article_id = $this->article["id"] ?? null;
    $values["slug"] = Strings::webalize($values["title"]);    
    $image = $form['img_file_name']->getValue();

    if ($image->isOk() && $image->isImage()) {
        $uploadDir = __DIR__ . '/../../../../www/uploads/article_images/';
        $newFileName = uniqid() . '-' . $image->getSanitizedName(); // bezpečný název
        $image->move($uploadDir . $newFileName);
        $values['img_file_name'] = $newFileName;
    } else {
        // Při editaci, pokud nebyl uploadnut nový obrázek, zachovej ten původní
        if ($article_id && isset($this->article['img_file_name'])) {
            $values['img_file_name'] = $this->article['img_file_name'];
        }
    }

    if ($article_id > 0) {
        $this->articleManager->update($article_id, $values);
    } else {
        $this->articleManager->add($values);
    }
}

    public function getCategories(): array {
       $categories = $this->categoryManager->getAll();
       $options = [];

       foreach($categories as $category) {
        $options[$category->id] = $category->title;
       }
       return $options;
    }

}