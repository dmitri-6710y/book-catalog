<?php

namespace app\controllers;

use app\models\Author;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;

class ReportController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'access' => [
                    'class' => AccessControl::class,
                    'rules' => [
                        [
                            'allow' => true,
                            'roles' => ['?', '@'], // разрешить и гостям, и авторизованным
                        ],
                    ],
                ],

            ]
        );
    }

    /**
     * Lists all Author models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $year = Yii::$app->request->get('year', date('Y'));
        $query = Author::find()
            ->select(['author.*', 'COUNT(book.id) as book_count'])
            ->leftJoin('book_author', 'book_author.author_id = author.id')
            ->leftJoin('book', 'book.id = book_author.book_id AND book.year = :year', [':year' => $year])
            ->groupBy('author.id')
            ->orderBy(['book_count' => SORT_DESC, 'author.full_name' => SORT_ASC])
            ->limit(10);

        $authors = $query->all();

        return $this->render('index', [
            'authors' => $authors,
            'year' => $year,
        ]);
    }
}
