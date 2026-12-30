<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Documentosdestino */

$this->title = 'Update Documentosdestino: ' . $model->id_documentosdestino;
$this->params['breadcrumbs'][] = ['label' => 'Documentosdestinos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_documentosdestino, 'url' => ['view', 'id' => $model->id_documentosdestino]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="documentosdestino-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
