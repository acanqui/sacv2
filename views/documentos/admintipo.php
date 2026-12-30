<?php

use yii\helpers\Html;
use yii\grid\GridView;

use yii\helpers\ArrayHelper;
use kartik\select2\Select2;
use kartik\date\DatePicker;

use app\models\Documentos;

/* @var $this yii\web\View */
/* @var $searchModel app\models\DocumentosSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

//$this->title = 'Documentos';
$this->params['breadcrumbs'][] = 'Administración de documentos';


use kartik\widgets\Growl;
if (Yii::$app->session->getFlash('success')){
    echo Growl::widget([
            'type' => Growl::TYPE_SUCCESS,
            'title' => '<b>REGISTRO CORRECTO</b>',
            'icon' => 'glyphicon glyphicon-ok-circle',
        //'body' => 'You successfully read this important alert message.',
            'body' => Yii::$app->session->getFlash('success'),
            'showSeparator' => true,
            'delay' => 0,
            'pluginOptions' => [
                    'showProgressbar' => true,
                    'placement' => [
                            'from' => 'top',
                            'align' => 'right',
                    ],
                    'timer'=>1700,
            ]
    ]);
}

if (Yii::$app->session->getFlash('error')){
    echo Growl::widget([
            'type' => Growl::TYPE_DANGER,
            'title' => '<b>ERROR DE REGISTRO</b>',
            'icon' => 'glyphicon glyphicon-remove-circle',
        //'body' => 'Change a few things up and try submitting again.',
            'body' => Yii::$app->session->getFlash('error'),
            'showSeparator' => true,
            'delay' => 4500,
            'pluginOptions' => [
                    'showProgressbar' => true,
                    'placement' => [
                            'from' => 'top',
                            'align' => 'right',
                    ],
                    'timer'=>1700,
            ]
    ]);
}


use kartik\dialog\Dialog;
echo Dialog::widget([
   'options' => [
                'type' => Dialog::TYPE_PRIMARY,
                'btnOKClass' => 'btn-primary active',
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
            
          <h5 style="color:#0B4C5F;" ><i class="fa fa-file-pdf-o" style="font-size:25pt;" ></i>&nbsp;&nbsp;&nbsp;
              <b><span style="font-size: 17pt;">Administraci&oacute;n <?=Documentos::getNameTipoDocumento($tipo)." - ".$gestion?></span></b><br><br>
          </h5>
        </div>
        <?=\yii\helpers\Html::a( '<span class="btn btn-success">
                                    <span class="glyphicon glyphicon-arrow-left" style="font-size: 11pt;"></span> 
                                    Retornar<span>', ['site/menudocumentos']);?>
    </div>
    
</div>


<div class="documentos-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        
        'tableOptions'=> ['class'=>'table table-striped table-bordered table-hover'],
        
        'showFooter'=>true,
        'showHeader' => true,
        //'showFooter' => true,
        'pager' => [
            'nextPageLabel' => '»',
            'prevPageLabel' => '«',
            'firstPageLabel' => 'Primero',
            'maxButtonCount' => 5,
            'lastPageLabel'  => 'Último'
        ],
        
        
        'columns' => [
            ['class' => 'yii\grid\SerialColumn',
             'contentOptions' => ['style' => 'border: 1px solid #BEBFC1;'],
            ],

            //'id_documento',
            //'fk_tipo_documento',
            //'codigo',
            [
                'label'=>'Hoja de Ruta',
                'attribute'=>'activo',
                'format'=>'html',
                
                'value'=> function ($model, $key, $index, $grid){
                    return $model->getObtenerNuri($model->id_documento);
                },
                        
                'contentOptions' => ['style' => 'border: 1px solid #BEBFC1;font-size: 10pt; width:120px;'],
                'filter'=>false,
                //'visible'=>'$data->fk_tipo_documento'===4?false:true,
                
            ], 
            
            [
                'label'=>'CITE',
                'attribute'=>'codigo',
                //'value'=>'proveido',
                'format'=>'html',
                'value'=> 'codigo',
                'contentOptions' => ['style' => 'border: 1px solid #BEBFC1;font-size: 10pt;'],
            ],
                        
            [
                'label'=>'Nombre Destino',
                'attribute'=>'destinatario_nombres',
                //'value'=>'proveido',
                'format'=>'html',
                'value'=> function ($model, $key, $index, $grid){
                    //return $model->derivadoPor->nombre;
                    return $model->destinatario_nombres."<br> <b style='font-size: 9pt'><i>".$model->destinatario_cargo."</i></b>";
                },
                
                'contentOptions' => ['style' => 'border: 1px solid #BEBFC1; font-size: 10pt;'],
            ],            
            //'destinatario_titulo',
            //'destinatario_nombres',
            //'destinatario_cargo',
            [
                'label'=>'Referencia',
                'attribute'=>'referencia',
                //'value'=>'proveido',
                'format'=>'ntext',
                'value'=> 'referencia',
                'contentOptions' => ['style' => 'border: 1px solid #BEBFC1; font-size: 10pt;'],
            ],            
            //'referencia:ntext',
            [
                'label'=>'Fecha/Hora',
                'attribute'=>'fecha',
                'format'=>'datetime',
                'value' => function($model) { return $model->fecha. " " .$model->hora;},
                
                'filter' => DatePicker::widget([
                        'model' => $searchModel,
                        'attribute' => 'fecha',
                        'pluginOptions' => [
                            'format' => 'yyyy-mm-dd',
                            'autoclose' => true,
                        ]
                    ]),        
                'contentOptions' => ['style' => 'border: 1px solid #BEBFC1; text-align: center; width:180px;font-size: 10pt;'],        
            ],
            
            //'fecha_registro',
            //'hora_registro',
            //'destinatario_institucion',
            //'remitente_nombres',
            //'remitente_cargo',
            //'remitente_institucion',
            
            //'contenido:ntext',
            //'fecha',
            //'hora',
            //'adjuntos',
            //'copias',
            //'via_nombres',
            //'via_cargo',
            //'nro_hojas',
            //'gestion',
            
            //'fk_usuario',
            //'fk_tipo_documento',
            //'fk_estado_documento',
            //'fk_area',
            //'fk_documento',
            //'ruta_documento',
            //'activo',
            //'usuario_destino',
            //'grupo_destino',
            //'nombre_grupo',
            //'fk_motivo',
            //'observado',
            //'enlace_nube',
            //'fk_regional_suic',
            //'fk_taller_suic',
            //'fk_orden_pago_suic',
            //'carpeta_pago',

                [
                        'class' => 'yii\grid\ActionColumn',
                        'header' => 'Opciones',
                        'headerOptions' => ['style' => 'width: 110px;'],
                        'contentOptions' => ['style' => 'border: 1px solid #BEBFC1;'],
                        'template' => '{asignarnuevocite} {anularcite}',
                        'buttons' => [
                                'asignarnuevocite' => function ($url, $model) {
                                    return Html::a(
                                            '<span class="glyphicon glyphicon-plus-sign" style="font-size: 11pt;"></span> Nuevo <b>CITE</b>',
                                            $url,
                                            [
                                                    'class' => 'btn btn-sm btn-block btn-warning',
                                                    'style' => 'margin-bottom: 5px;',
                                                    'title' => 'Nuevo CITE',
                                                    'data' => [
                                                            'confirm' => Yii::t('app', '¿Está seguro que desea generar un nuevo <b>CITE</b>?'),
                                                            'method' => 'post',
                                                    ],
                                            ]
                                    );
                                },
                                'anularcite' => function ($url, $model) {
                                    if (!$model->verificarasigandonuri($model->id_documento)) {
                                        return Html::a(
                                                '<span class="glyphicon glyphicon-remove" style="font-size: 11pt;"></span> Anular <b>CITE</b>',
                                                $url,
                                                [
                                                        'class' => 'btn btn-sm btn-block btn-danger',
                                                        'title' => 'Anular CITE',
                                                        'data' => [
                                                                'confirm' => Yii::t('app', '¿Está seguro que desea anular el CITE: <b>' . $model->codigo . '</b>?'),
                                                                'method' => 'post',
                                                        ],
                                                ]
                                        );
                                    }
                                    return '';
                                },
                        ],
                        'urlCreator' => function ($action, $model, $key, $index) {
                            if ($action == 'asignarnuevocite') {
                                return yii\helpers\Url::to(['asignarnuevocite', 'id_documento' => $key]);
                            }
                            if ($action == 'anularcite') {
                                return yii\helpers\Url::to(['anularcite', 'id_documento' => $key]);
                            }
                        },
                ],
            [
              'class' => 'yii\grid\ActionColumn',
              'header' => 'Opciones',
              'headerOptions' => ['style' => 'width: 110px;'],
              'contentOptions'=>['style'=>' border: 1px solid #BEBFC1;'],
              'template' => '{modificardocumento} {seguimiento}',
                    'buttons'=>[
                                
                        'modificardocumento'=>function($url, $model){
                            
                                return Html::a(
                                        '<span class="btn  btn-sm btn-block btn-primary">
                                            <span class="fa fa-paint-brush" style="font-size: 11pt;"></span> Modificar<span>',
                                        $url, ['title'=>'Modificar CITE']
                                    );            
                                                    
                        },

                        'seguimiento'=>function($url, $model){
                            
                            if($model->verificarasigandonuri($model->id_documento)){

                                    return Html::a(
                                        '<p></p><span class="btn btn-sm btn-block btn-success active">
                                            <span class="fa fa-paw"></span> Seguimiento<span>',
                                        $url, ['title'=>'Seguimiento NUR/NURI', 'target'=>'_blank']
                                    );
                            }
                            else{
                                 return "";   
                            }

                        },


                    ],
                    'urlCreator'=>function($action, $model, $key, $index){
                        
                            if($action=='modificardocumento'){
                                
                                        switch ($model->fk_tipo_documento) {
                                            case 1:
                                                $direccion='updateinforme';
                                                break;
                                            case 2:
                                                $direccion='updatenotainterna';
                                                break;
                                            case 3:
                                                $direccion='updatememorandum';
                                                break;
                                            case 4:
                                                $direccion='updatecarta';
                                                break;
                                            case 5:
                                                $direccion='updatecircular';
                                                break;
                                            case 8:
                                                $direccion='updateinstructivo';
                                                break;
                                        }
                                
                                return yii\helpers\Url::to([$direccion, 'id'=>$key]); 
                            }
                            if($action=='seguimiento'){

                                if($model->verificarasigandonuri($model->id_documento)){
                                    return yii\helpers\Url::to(['seguimientos/seguimientonuri', 'nuri'=>$model->getnumeronuri($model->id_documento)]); 
                                }
                                else{
                                    return "";
                                }    
                            }
                    }  
            ], // fin array buttons
                    
                    
        ],
    ]); ?>


</div>
