<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Soportetecnico */

$this->title = $model->id_soportetecnico;
$this->params['breadcrumbs'][] = ['label' => 'Soportetecnicos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="soportetecnico-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id_soportetecnico], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id_soportetecnico], [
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
            'id_soportetecnico',
            'correlativo',
            'fk_historicousuario_solicitante',
            'medio_solicitud',
            'descripcion_solicitud:ntext',
            'fecha_registro',
            'fk_historicousuario_admin',
            'activo',
        ],
    ]) ?>

</div>
