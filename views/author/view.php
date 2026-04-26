<?php

use app\models\Subscription;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Author $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Authors', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="author-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'full_name',
        ],
    ]) ?>

    <?php 
        if (Yii::$app->user->isGuest) {
            $subscriptionModel = new Subscription();
            $form = ActiveForm::begin(['action' => ['author/subscribe', 'id' => $model->id]]);
            echo $form->field($subscriptionModel, 'phone')->textInput(['placeholder' => '+7 123 456 78 90']);
            echo \yii\helpers\Html::submitButton('Подписаться', ['class' => 'btn btn-primary']);
            ActiveForm::end();
        }
    ?>
</div>
