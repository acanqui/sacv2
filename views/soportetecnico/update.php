<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Soportetecnico */

$this->title = 'Update Soportetecnico: ' . $model->id_soportetecnico;
$this->params['breadcrumbs'][] = ['label' => 'Soportetecnicos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_soportetecnico, 'url' => ['view', 'id' => $model->id_soportetecnico]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="soportetecnico-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
