<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Documentosdestino */

$this->title = 'Create Documentosdestino';
$this->params['breadcrumbs'][] = ['label' => 'Documentosdestinos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="documentosdestino-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
