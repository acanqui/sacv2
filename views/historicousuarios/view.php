<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\Historicousuarios */

//$this->title = $model->id_historicousuario;
$this->params['breadcrumbs'][] = ['label' => 'Historicousuarios', 'url' => ['index']];
$this->params['breadcrumbs'][] =  'Ver información';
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

<div class="historicousuarios-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('<i class="glyphicon glyphicon-ban-circle"></i> Cancelar', ['index'], ['class' => 'btn btn-warning active']) ?>
        <?= Html::a('<i class="glyphicon glyphicon-file"></i> Nuevo Registro', ['create'], ['class' => 'btn btn-success active']) ?>
        <?= Html::a('<span class="fa fa-paint-brush"></span> Modificar', ['update', 'id' => $model->id_historicousuario], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('<span class="glyphicon glyphicon-trash"></span> Eliminar', ['delete', 'id' => $model->id_historicousuario], [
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
        'template' => '<tr{options}><th style="width: 28%; background-color: #f4f6f9; color: #334155;">{label}</th><td style="color: #1e293b;">{value}</td></tr>',
        'attributes' => [
                /*[
                        'attribute' => 'nombre_cargo',
                        'captionOptions' => ['style' => 'font-weight: 700;'],
                        'contentOptions' => ['style' => 'font-weight: 600; color: #0f172a;'],
                ],*/
            //'id_historicousuario',
            //'fk_usuario',
                [
                        'attribute' => 'fk_usuario',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return $model->fkUsuario->nombre;
                        },
                ],

            //'fk_cargo',
                [
                        'attribute' => 'fk_cargo',
                        'format' => 'raw',
                        'value' => function ($model) {
                            if (empty($model->fk_cargo)) {
                                return '';
                            }
                            $cargos = \app\models\Cargos::findOne($model->fk_cargo);
                            return $cargos ? $cargos->nombre_cargo : '';
                        },
                ],
            //'fecha_inicio',
                [
                        'attribute' => 'fecha_inicio',
                        'format' => 'raw',
                        'value' => function ($model) {
                            if (empty($model->fecha_inicio)) {
                                return '';
                            }
                            return Yii::$app->formatter->asDate($model->fecha_inicio, 'php:d/m/Y');
                        },
                ],
            'fecha_fin',

            //'archivo',
                [
                        'attribute' => 'archivo',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return (int) $model->archivo === 1
                                    ? '<span class="label label-success" style="font-size: 9.5pt;">SI</span>'
                                    : '<span class="label label-warning" style="font-size: 9.5pt;">NO</span>';
                        },
                ],

            //'enviar_email:email',
                [
                        'attribute' => 'enviar_email',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return (int) $model->enviar_email === 1
                                    ? '<span class="label label-success" style="font-size: 9.5pt;">SI</span>'
                                    : '<span class="label label-warning" style="font-size: 9.5pt;">NO</span>';
                        },
                ],
            //'enviar_whatsapp',
                [
                        'attribute' => 'enviar_whatsapp',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return (int) $model->enviar_whatsapp === 1
                                    ? '<span class="label label-success" style="font-size: 9.5pt;">SI</span>'
                                    : '<span class="label label-warning" style="font-size: 9.5pt;">NO</span>';
                        },
                ],
            //'punto_ingreso',
                [
                        'attribute' => 'punto_ingreso',
                        'format' => 'raw',
                        'value' => function ($model) {
                            return (int) $model->punto_ingreso === 1
                                    ? '<span class="label label-success" style="font-size: 9.5pt;">SI</span>'
                                    : '<span class="label label-warning" style="font-size: 9.5pt;">NO</span>';
                        },
                ],
            'descripcion:ntext',
            //'fk_usuario_registro',
            //'fecha_registro',
            //'activo',
        ],
    ]) ?>

</div>
