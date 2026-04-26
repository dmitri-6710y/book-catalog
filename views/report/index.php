<?php

use yii\helpers\Url;
?>
<h1>10 авторов с наибольшим количеством книг за <?= $year ?> год</h1>
<form method="get" action="<?= Url::to(['report/index']) ?>">
    <input type="number" name="year" value="<?= $year ?>">
    <button>Показать</button>
</form>
<table class="table">
    <thead><tr><th>Автор</th><th>Кол-во книг</th></tr></thead>
    <tbody>
        <?php foreach ($authors as $author): ?>
        <tr>
            <td><?= $author->full_name ?></td>
            <td><?= $author->book_count ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>