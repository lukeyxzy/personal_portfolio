<?php


namespace App\Model;

use Nette\Database\SqlLiteral;

class ArticleManager extends BaseManager {

    public function getTableName(): string {
        return "article";
    }
    

    public function saveVisit(int $articleId) {
            $this->getAll()->where('id', $articleId)->update(['visits' => new SqlLiteral('visits + 1'),
        ]);
    }

}