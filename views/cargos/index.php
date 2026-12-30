<?php

use yii\helpers\Html;
use yii\grid\GridView;
use kartik\dialog\Dialog;

use yii\helpers\ArrayHelper;
use kartik\select2\Select2;

use yii\bootstrap\Modal;
use yii\helpers\Url;

use app\models\Areas;

/* @var $this yii\web\View */
/* @var $searchModel app\models\CargosSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

//$this->title = 'Cargos';
$this->params['breadcrumbs'][] = 'Cargos'; //$this->title;

echo Dialog::widget([
'options' => [
'type' => Dialog::TYPE_WARNING,
'btnOKClass' => 'btn-warning',
'size' => Dialog::SIZE_MEDIUM, // large dialog text
], // default options
]);

?>
<style>
    .grid-view table thead {
        background-color: #B8C7CD;
    }

    .grid-view table thead a {
        color: #222D32;
    }
</style>

<div class="row">
    <div class="col-md-6">
        <div class="card-body">
            <h5 style="color:#0B4C5F;" ><i class="fa fa-briefcase" style="font-size:30pt;" ></i>&nbsp;&nbsp;&nbsp;
                <b><u style="font-size: 18pt;">Administraci&oacute;n de Cargos</u></b>
            </h5>
        </div>
    </div>
    <div class="col-md-6">
        <!--<div class="card-body" >
          <p style="color:#0B2F3A">
          Opcionalmente, puede ingresar un operador de comparación (<b>&lt;</b>, <b>&lt;=</b>, <b>&gt;</b>, <b>&gt;=</b>, <b>&lt;&gt;</b> o <b>=</b>) al comienzo de cada uno de sus valores de búsqueda para especificar cómo se debe hacer la comparación.
          </p>
        </div>-->
    </div>
</div>
<br>


<div class="cargos-index">

    <p>
        <?= Html::a('<i class="fa fa-briefcase" style="font-size:14pt;" ></i> Crear nuevo Cargo', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
                ['class' => 'yii\grid\SerialColumn',
                        'contentOptions' => ['style' => 'border: 1px solid #BEBFC1; font-size: 9pt;'],
                ],

            //'id_cargo',
            //'nombre_cargo',
                [
                        'label'=>'Cargo',
                        'attribute'=>'nombre_cargo',
                        'value'=>'nombre_cargo',
                        'format'=>'html',
                        'contentOptions' => ['style' => 'border: 1px solid #BEBFC1; font-size: 9pt;'],
                        'headerOptions'=>['style'=>'color:black;'],
                ],

                [
                        'label'=>'Descripcion Cargo',
                        'attribute'=>'descripcion',
                        'value'=>'descripcion',
                        'format'=>'html',
                        'contentOptions' => ['style' => 'border: 1px solid #BEBFC1; font-size: 9pt;'],
                        'headerOptions'=>['style'=>'color:black;'],
                ],

            //'descripcion:ntext',
            //'cargo_asignado',
                [
                        'label'=>'Cargo Asignado',
                        'attribute'=>'cargo_asignado',
                    //'value'=>'nombre',
                        'value' => function ($model) {
                            return (int) $model->cargo_asignado === 1
                                    ? '<span class="label label-success" style="font-size: 9.5pt;">Asignado</span>'
                                    : '<span class="label label-warning" style="font-size: 9.5pt;">No asignado</span>';
                        },
                        'format'=>'html',
                        'filter'=>false,
                        'contentOptions' => ['style' => 'border: 1px solid #BEBFC1; font-size: 9pt;'],
                        'headerOptions'=>['style'=>'color:black;'],
                ],
            //'fk_area',
                [
                        'label'=>'Area/Unidad',
                        'attribute'=>'fk_area',
                        'value' => function ($model) {
                            return $model->fkArea->area;
                        },
                        'filter'=>Select2::widget([
                                'model' => $searchModel,
                                'attribute' => 'fk_area',
                                'data' => ArrayHelper::map(Areas::find()->all(), 'id_area', 'area'),
                                'options' => [
                                        'placeholder' => 'Seleccione'
                                ],
                                'pluginOptions' => [
                                        'allowClear' => true
                                ],
                        ]),
                        'format'=>'html',
                        'contentOptions' => ['style' => 'border: 1px solid #BEBFC1; font-size: 9pt;'],
                        'headerOptions'=>['style'=>'color:black;'],
                ],
            //'fk_usuario',
            //'fecha_creacion',
            //'activo',

            //['class' => 'yii\grid\ActionColumn'],
                [ // begin buttons
                        'class' => 'yii\grid\ActionColumn',
                        'header' => 'Opciones',
                        'headerOptions' => ['style' => 'width: 140px;'],
                        'contentOptions'=>['style'=>'border: 1px solid #BEBFC1; text-align: center'],
                        'template' => '{view} {editar} {delete}',
                        'buttons'=>[

                                'view'=>function($url, $model, $key) {

                                    return Html::a(
                                            '<span class="btn btn-sm btn-warning active">
                             <span class="glyphicon glyphicon-eye-open"></span><span>',
                                            $url, ['title' => Yii::t('app', 'Ver información de resgitro '),]
                                    );
                                },

                                'editar'=>function($url, $model){
                                    return Html::a(
                                            '<span class="btn btn-sm btn-primary active">
                             <span class="fa fa-paint-brush"></span><span>',
                                            $url, ['title' => Yii::t('app', 'Modificar datos de registro'),]
                                    );
                                },

                                'delete'=>function($url, $model){

                                    if($model->activo==1){
                                        return Html::a(
                                                '<span class="btn btn-sm btn-danger active">
                                 <span class="glyphicon glyphicon-trash"></span><span>',
                                                $url, ['title' => Yii::t('app', 'Baja de registro'),
                                                        'data' => [
                                                                'confirm' => 'Esta seguro que desea eliminar este registro?',
                                                                'method' => 'post',
                                                        ],
                                                ]
                                        );
                                    }
                                    else{
                                        return Html::a(
                                                '<span class="btn btn-sm btn-info active">
                                 <span class="glyphicon glyphicon-ok" style="font-size:12pt;"></span><span>',
                                                $url, ['title' => Yii::t('app', 'Habilitar registro'),
                                                        'data' => [
                                                                'confirm' => 'Esta seguro que desea habilitar este usuario?',
                                                                'method' => 'post',
                                                        ],
                                                ]
                                        );
                                    }
                                },

                        ],
                        'urlCreator'=>function($action, $model, $key, $index){

                            if($action=='view'){
                                return yii\helpers\Url::to(['view', 'id'=>$key]);
                            }
                            if($action=='editar'){
                                return yii\helpers\Url::to(['update', 'id'=>$key]);
                            }
                            if($action=='delete'){
                                return yii\helpers\Url::to(['delete', 'id'=>$key]);
                            }


                        }
                ], // fin buttons


        ],
    ]); ?>


</div>
