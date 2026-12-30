<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Correspondencia */

$this->title = 'Detalle de Correspondencia #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Correspondencia', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="box box-primary">
    <div class="box-header with-border">
        <h3 class="box-title"><?= Html::encode($this->title) ?></h3>
        <div class="box-tools pull-right">
            <?= Html::a('<i class="fa fa-arrow-left"></i> Volver', ['index'], ['class' => 'btn btn-default btn-sm']) ?>
        </div>
    </div>
    <div class="box-body">
        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                'id_seguimiento',
                'derivado_por',
                'proveido',
                'fecha_derivacion:datetime',
                // Agrega aquí las demás columnas reales de tu tabla
            ],
        ]) ?>
    </div>
</div>