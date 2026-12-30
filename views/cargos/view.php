<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Cargos */

//$this->title = $model->id_cargo;
$this->params['breadcrumbs'][] = ['label' => 'Cargos', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Ver información';
\yii\web\YiiAsset::register($this);
?>
<style>
    table thead {
        background-color: #B8C7CD;
    }

    table thead a {
        color: #222D32;
    }
</style>
<div class="row">
    <div class="col-md-6">
        <div class="card-body">
            <h5 style="color:#0B4C5F;" ><i class="glyphicon glyphicon-eye-open" style="font-size:30pt;" ></i>&nbsp;&nbsp;&nbsp;
                <b><u style="font-size: 18pt;">Ver informaci&oacute;n de registro</u></b>
            </h5>
        </div>
    </div>
    <div class="col-md-6">

    </div>
</div>
<br>

<div class="cargos-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('<i class="glyphicon glyphicon-ban-circle"></i> Cancelar', ['index'], ['class' => 'btn btn-warning active']) ?>
        <?= Html::a('<i class="glyphicon glyphicon-file"></i> Nuevo Registro', ['create'], ['class' => 'btn btn-success active']) ?>
        <?= Html::a('<span class="fa fa-paint-brush"></span> Modificar', ['update', 'id' => $model->id_cargo], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('<span class="glyphicon glyphicon-trash"></span> Eliminar', ['delete', 'id' => $model->id_cargo], [
                'class' => 'btn btn-danger',
                'data' => [
                        'confirm' => 'Esta seguro que desea eliminar este registro?',
                        'method' => 'post',
                ],
        ]) ?>

    </p>

    <?= DetailView::widget([
            'model' => $model,
            'options' => [
                    'class' => 'table table-bordered table-hover table-sm detail-view',
                    'style' => 'background-color: #ffffff;',
            ],
        // Opcional: plantilla común para label (th) y value (td)
            'template' => '<tr{options}><th style="width: 28%; background-color: #f4f6f9; color: #334155;">{label}</th><td style="color: #1e293b;">{value}</td></tr>',
            'attributes' => [
                //'id_cargo',
                    [
                            'attribute' => 'nombre_cargo',
                            'captionOptions' => ['style' => 'font-weight: 700;'],
                            'contentOptions' => ['style' => 'font-weight: 600; color: #0f172a;'],
                    ],
                    'descripcion:ntext',
                    [
                            'attribute' => 'cargo_asignado',
                            'format' => 'raw',
                            'value' => function ($model) {
                                return (int) $model->cargo_asignado === 1
                                        ? '<span class="label label-success">Asignado</span>'
                                        : '<span class="label label-warning">No asignado</span>';
                            },
                    ],
                    [
                            'attribute' => 'fk_area',
                            'format' => 'raw',
                            'value' => function ($model) {
                                return $model->fkArea->area;
                            },
                    ],
                    //'fk_area',
                //'fk_usuario',
                    //'fecha_creacion',
                    [
                            'attribute' => 'fecha_creacion',
                            'format' => 'raw',
                            'value' => function ($model) {
                                if (empty($model->fecha_creacion)) {
                                    return '';
                                }
                                // Con hora, minutos y segundos (ej. 17/12/2026 12:02:00)
                                return Yii::$app->formatter->asDatetime($model->fecha_creacion, 'php:d/m/Y H:i:s');
                            },
                    ],

                    [
                            'attribute' => 'activo',
                            'format' => 'raw',
                            'value' => function ($model) {
                                return (int) $model->activo === 1
                                        ? '<span class="label label-primary">Activo</span>'
                                        : '<span class="label label-danger">Inactivo</span>';
                            },
                    ],
            ],
    ]) ?>

</div>
