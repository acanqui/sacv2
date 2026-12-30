<?php

use yii\grid\GridView;
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\ListView;
use yii\bootstrap\Modal;
use yii\helpers\Url;
use yii\db\Query;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use yii\web\JsExpression;
use yii\db\Expression;


/* @var $this yii\web\View */
/* @var $model app\models\Soportetecnico */
/* @var $resultados app\models\Soportetecnico[] */
/* @var $busquedaRealizada bool */

$this->title = 'Soporte Tecnico';
$this->params['breadcrumbs'][] = ['label' => 'Soporte Tecnico', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$this->registerCss(<<<CSS
.soportetecnico-grid .table > thead > tr > th {
    background-color: #1f3a5f;
    color: #ffffff;
    font-weight: 600;
    font-size: 12px;
    text-transform: capitalize;
    vertical-align: middle;
    padding: 9px 10px;
    border-color: #162a46;
    white-space: nowrap;
}

.soportetecnico-grid .table > thead > tr > th a,
.soportetecnico-grid .table > thead > tr > th a:hover,
.soportetecnico-grid .table > thead > tr > th a:focus {
    color: #ffffff;
    text-decoration: none;
    display: inline-block;
    width: 100%;
}

.soportetecnico-grid .table > thead > tr > th a.asc::after {
    content: " ▲";
    font-size: 10px;
    opacity: 0.9;
}

.soportetecnico-grid .table > thead > tr > th a.desc::after {
    content: " ▼";
    font-size: 10px;
    opacity: 0.9;
}

.soportetecnico-grid .table > tbody > tr > td {
    font-size: 12px;
    vertical-align: middle;
    padding: 7px 9px;
}
CSS);

$this->registerCss(<<<CSS
.custom-card {
    background: #ffffff;
    border: 1px solid #d8e0e8;
    border-top: 4px solid #1f3a5f;
    border-radius: 6px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    padding: 14px 18px;
    margin-bottom: 15px;
}

.custom-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #e9eef3;
    padding-bottom: 10px;
    margin-bottom: 12px;
}

.custom-card-title {
    font-weight: 700;
    font-size: 15px;
    color: #1f3a5f;
    margin: 0;
}

.custom-card-badge {
    font-size: 11px;
    padding: 3px 9px;
    border-radius: 12px;
    background-color: #eef3f8;
    color: #1f3a5f;
    font-weight: 600;
}

.custom-card-main {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
}

.card-info-list {
    flex: 1;
    min-width: 0;
    text-align: left;
}

.card-inline-row {
    display: flex;
    align-items: baseline;
    gap: 10px;
    padding: 6px 0;
    border-bottom: 1px dashed #eef2f6;
}

.card-inline-row:last-child {
    border-bottom: none;
}

.card-inline-label {
    flex: 0 0 155px;
    font-size: 11.5px;
    font-weight: 700;
    color: #5c6b7a;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    text-align: left;
}

.card-inline-value {
    flex: 1;
    min-width: 0;
    font-size: 12.5px;
    color: #222d32;
    line-height: 1.4;
    text-align: left;
    word-break: break-word;
}

.card-side-actions {
    flex: 0 0 auto;
    display: flex;
    flex-direction: column;
    gap: 8px;
    align-items: stretch;
    min-width: 110px;
}

.custom-card-footer {
    border-top: 1px solid #e9eef3;
    padding-top: 10px;
    margin-top: 12px;
    font-size: 12px;
    color: #6c7a89;
    text-align: left;
}

@media (max-width: 768px) {
    .custom-card-main {
        flex-direction: column;
    }

    .card-inline-row {
        flex-direction: column;
        gap: 2px;
    }

    .card-inline-label {
        flex: none;
        width: auto;
    }

    .card-side-actions {
        flex-direction: row;
        width: 100%;
    }
}
CSS);

$this->registerJs(<<<JS
$(document).on('click', '.btn-ver-adjuntos', function (e) {
    e.preventDefault();

    var url = $(this).data('url');
    var titulo = $(this).data('titulo') || 'Adjuntos PDF';

    $('#modal-adjuntos-titulo').text(titulo);
    $('#lista-pdfs-adjuntos').html('<p class="text-muted"><i class="fa fa-spinner fa-spin"></i> Cargando adjuntos...</p>');
    $('#visor-pdf-frame').attr('src', '');
    $('#modal-adjuntos').modal('show');

    $.ajax({
        url: url,
        type: 'GET',
        dataType: 'json',
        success: function (res) {
            if (!res.ok || !res.archivos || res.archivos.length === 0) {
                $('#lista-pdfs-adjuntos').html('<div class="alert alert-warning">No hay archivos PDF adjuntos para este registro.</div>');
                $('#visor-pdf-frame').hide();
                return;
            }

            $('#visor-pdf-frame').show();
            var htmlButtons = '';

            res.archivos.forEach(function (file, index) {
                var activeClass = index === 0 ? 'btn-danger' : 'btn-default';
                htmlButtons += '<button type="button" class="btn btn-xs ' + activeClass + ' btn-seleccionar-pdf" ' +
                    'data-src="' + file.url + '" style="margin-right: 6px; margin-bottom: 6px;">' +
                    '<i class="fa fa-file-pdf-o"></i> ' + file.nombre +
                    '</button>';
            });

            $('#lista-pdfs-adjuntos').html(htmlButtons);
            $('#visor-pdf-frame').attr('src', res.archivos[0].url);
        },
        error: function () {
            $('#lista-pdfs-adjuntos').html('<div class="alert alert-danger">Error al consultar los adjuntos.</div>');
            $('#visor-pdf-frame').hide();
        }
    });
});

$(document).on('click', '.btn-seleccionar-pdf', function () {
    $('.btn-seleccionar-pdf').removeClass('btn-danger').addClass('btn-default');
    $(this).removeClass('btn-default').addClass('btn-danger');
    $('#visor-pdf-frame').attr('src', $(this).data('src'));
});

$('#modal-adjuntos').on('hidden.bs.modal', function () {
    $('#visor-pdf-frame').attr('src', '');
});
JS);


$this->registerCss("
    /* 1. Altura automática para el select simple (destinatario) */
    .select2-container--krajee-bs3 .select2-selection--single, 
    .select2-container--krajee .select2-selection--single {
        height: auto !important;
        min-height: 42px;
    }
    .select2-container--krajee .select2-selection--single .select2-selection__rendered {
        white-space: normal;
        line-height: 1.3;
        padding-top: 5px;
        padding-bottom: 5px;
    }

    /* 2. Altura automática, espacio y flechita para el select MÚLTIPLE (vía) */
    .select2-container--krajee .select2-selection--multiple {
        height: auto !important;
        min-height: 42px;
        position: relative;
        padding-right: 25px;
    }
    .select2-container--krajee .select2-selection--multiple .select2-selection__rendered {
        white-space: normal;
    }
    /* Dibuja y centra la flechita hacia abajo en el select múltiple */
    .select2-container--krajee .select2-selection--multiple:after {
        content: '▼';
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 10px;
        color: #888;
        pointer-events: none;
    }
");


$listaUsuarios = (isset($listaUsuarios) && is_array($listaUsuarios)) ? $listaUsuarios : [];
$listaEstados = (isset($listaEstados) && is_array($listaEstados)) ? $listaEstados : [];
$listaSolicitantes = (isset($listaSolicitantes) && is_array($listaSolicitantes)) ? $listaSolicitantes : [];

$mediosSolicitud = [
        'Teléfono' => 'Teléfono',
        'Correo electrónico' => 'Correo electrónico',
        'Presencial' => 'Presencial',
        'WhatsApp / Chat' => 'WhatsApp / Chat',
        'Sistema / Ticket' => 'Sistema / Ticket',
];

?>
    <style>
        .grid-view table thead {
            background-color: #B8C7CD;
        }

        .grid-view table thead a {
            color: #222D32;
        }
    </style>
<!-- ######################################################################################################################################################## -->
<?php
Modal::begin([
        'id' => 'modal-adjuntos',
        'header' => '<h4 class="modal-title"><i class="fa fa-file-pdf-o text-danger"></i> <span id="modal-adjuntos-titulo">Adjuntos PDF</span></h4>',
        'size' => Modal::SIZE_LARGE,
        'footer' => Html::button('Cerrar', ['class' => 'btn btn-default', 'data-dismiss' => 'modal']),
]);
?>

    <div id="modal-adjuntos-body" style="min-height: 520px;">
        <div id="lista-pdfs-adjuntos" style="margin-bottom: 10px;"></div>
        <iframe id="visor-pdf-frame" src="" style="width: 100%; height: 500px; border: 1px solid #ddd;" frameborder="0"></iframe>
    </div>

<?php Modal::end(); ?>




    <div class="soportetecnico-create">

<!--        <h1>--><?php //= Html::encode($this->title) ?><!--</h1>-->

        <div class="row">
            <div class="col-lg-4">
                <div class="soportetecnico-form">

                    <?php $form = ActiveForm::begin(); ?>

                    <?= $form->field($model, 'correlativo')->textInput(['maxlength' => true])->label('Hoja de Ruta') ?>

                    <div class="form-group" style="margin-bottom: 10px;">
                        <?= Html::submitButton('<i class="menu-icon fa fa-search"></i> Buscar', ['class' => 'btn btn-success']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>

                </div>
            </div>
        </div>

    </div>

    <hr style="width: 95%; border: 0; border-top: 1px solid #ccc; margin-top: 5px; margin-bottom: 15px; margin-left: 0;">

<?php if ($busquedaRealizada && $dataProvider !== null): ?>
    <div class="soportetecnico-grid" style="width: 95%; overflow-x: auto;">


        <?php
        $row=\app\models\Seguimientos::getCabeceraSeguimiento($hojaRuta);
        ?>


        <div class="seguimiento-cards">
            <h3><?= Html::encode($this->title) ?></h3>



            <div class="custom-card">
                <div class="custom-card-header">
                    <h4 class="custom-card-title">
                        <i class="fa fa-file-text-o"></i> <?= Html::encode($hojaRuta) ?>
                    </h4>
                </div>

                <div class="custom-card-main">
                    <div class="card-info-list">
                        <div class="card-inline-row">
                            <span class="card-inline-label">Tipo Documento:</span>
                            <span class="card-inline-value"><strong><?= Html::encode($row['tipo_doc'] ?? '') ?></strong></span>
                        </div>

                        <div class="card-inline-row">
                            <span class="card-inline-label">CITE:</span>
                            <span class="card-inline-value"><?= Html::encode($row['cite'] ?? '') ?></span>
                        </div>

                        <div class="card-inline-row">
                            <span class="card-inline-label">Fecha Documento:</span>
                            <span class="card-inline-value"><?=Yii::$app->formatter->asDate($row['fecha_creacion'], 'medium')." - ".$row['hora_creacion']?></span>
                        </div>


                        <div class="card-inline-row">
                            <span class="card-inline-label">Remitente:</span>
                            <span class="card-inline-value"><?= $row['remitente'] ?? '' ?></span>
                        </div>

                        <?php
                        if($row['tipo_doc']=="CARTA EXTERNA"){
                        ?>
                        <div class="card-inline-row">
                            <span class="card-inline-label">Instituci&oacute;n Remitente:</span>
                            <span class="card-inline-value"><?= $row['rem_institucion'] ?? '' ?></span>
                        </div>
                        <?php
                        }
                        ?>

                        <div class="card-inline-row">
                            <span class="card-inline-label">Destino:</span>
                            <span class="card-inline-value"><?= $row['destinatario'] ?? '' ?></span>
                        </div>

                        <div class="card-inline-row">
                            <span class="card-inline-label">Referencia:</span>
                            <span class="card-inline-value"><?= Html::encode($row['referencia'] ?? '') ?></span>
                        </div>
                    </div>

                    <!-- Columna derecha reservada para botones de edición y acciones -->
                    <div class="card-side-actions">
                        <?= Html::a('<i class="fa fa-pencil"></i> Editar', ['update', 'id' => $model['id_seguimiento'] ?? $key], [
                                'class' => 'btn btn btn-warning',
                                'title' => 'Editar registro',
                        ]) ?>
                        <?= Html::a('<i class="fa fa-eye"></i> Ver Adjuntos', ['view', 'id' => $model['id_seguimiento'] ?? $key], [
                                'class' => 'btn btn btn-primary',
                                'title' => 'Ver Adjuntos',
                        ]) ?>

                        <?php
                        //$idSeguimiento = $model['id_seguimiento'] ?? $key;
                        $urlAdjuntos = Url::to(['adjuntos', 'hojaRuta' => $hojaRuta]);
                        ?>

                        <?= Html::a('<i class="fa fa-eye"></i> Ver Adjuntos', 'javascript:void(0);', [
                                'class' => 'btn btn-primary btn-ver-adjuntos',
                                'title' => 'Ver Adjuntos',
                                'data-url' => $urlAdjuntos,
                                'data-titulo' => 'Adjuntos - ' . ($hojaRuta),
                        ]) ?>

                    </div>
                </div>

                <div class="custom-card-footer">
                    <span><i class="fa fa-clock-o"></i> <?= Html::encode($row['fecha_creacion'] ?? '') ?></span>
                </div>
            </div>





        <h4>Seguimiento de Hoja de Ruta: <?= Html::encode($model->correlativo) ?></h4>

        <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table table-bordered table-striped table-hover table-condensed'],
                'columns' => [
                        ['class' => 'yii\grid\SerialColumn',
                                'contentOptions' => ['style' => 'border: 1px solid #BEBFC1; font-size: 9pt;'],
                        ],
                        // 'nro_fila',
                        //'id_seguimiento',
                        //'id_documento_asociado',
                        //'id_estado_seguimiento',
                        //'derivado_por',
                        //'derivado_a',
                        [
                                'label' => 'Hoja de Ruta',
                                'attribute' => 'hoja_ruta',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    $copia = !empty($model['numero_copia']) ? " <span class='label label-info'>Copia {$model['numero_copia']}</span>" : '';
                                    return Html::encode($model['hoja_ruta']) . $copia;
                                },
                                'contentOptions' => ['style' => 'border: 1px solid #BEBFC1;'],
                        ],
                        [
                                'label' => 'Remitente',
                                'attribute' => 'nombre_derivado_por',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    $nombre = Html::encode($model['nombre_derivado_por']);

                                    $cargo = !empty($model['cargo_derivado_por'])
                                            ? "<br><small style='color: #555;'>" . Html::encode($model['cargo_derivado_por']) . "</small>"
                                            : '';

                                    // No usar Html::encode() aquí porque ya viene con <b>...</b> desde PostgreSQL
                                    $area = !empty($model['area_derivado'])
                                            ? "<br><small style='color: #222D32;'>" . $model['area_derivado'] . "</small>"
                                            : '';

                                    return "<b style='color: #222D32;'>{$nombre}</b>{$cargo}{$area}";
                                },
                                'contentOptions' => ['style' => 'border: 1px solid #BEBFC1;'],
                        ],
                        //'hoja_ruta',
                        //'nombre_derivado_por',
                        //'cargo_derivado_por',
                        /*[
                                'attribute' => 'area_derivado',
                                'format' => 'raw',
                        ],*/

                        [
                                'label' => 'Destino',
                                'attribute' => 'nombre_recibido_por',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    $nombre = Html::encode($model['nombre_recibido_por']);

                                    $cargo = !empty($model['cargo_recibido_por'])
                                            ? "<br><small style='color: #555;'>" . Html::encode($model['cargo_recibido_por']) . "</small>"
                                            : '';

                                    // No usar Html::encode() aquí porque ya viene con <b>...</b> desde PostgreSQL
                                    $area = !empty($model['area_recibido'])
                                            ? "<br><small style='color: #222D32;'>" . $model['area_recibido'] . "</small>"
                                            : '';

                                    return "<b style='color: #222D32;'>{$nombre}</b>{$cargo}{$area}";
                                },
                                'contentOptions' => ['style' => 'border: 1px solid #BEBFC1;'],
                        ],
                        //'nombre_recibido_por',
                        //'cargo_recibido_por',
                        /*[
                                'attribute' => 'area_recibido',
                                'format' => 'raw',
                        ],*/
                        [
                                'label' => 'Proveido',
                                'attribute' => 'proveido',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    return Html::encode($model['proveido']);
                                },
                                'contentOptions' => ['style' => 'border: 1px solid #BEBFC1;'],
                        ],

                        //'proveido:ntext',
                        //'fecha_hora_derivacion',
                        [
                                'label' => 'Fecha Derivación',
                                'attribute' => 'fecha_hora_derivacion',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    return Html::encode($model['fecha_hora_derivacion']);
                                },
                                'contentOptions' => ['style' => 'border: 1px solid #BEBFC1;'],
                        ],

                        //'fecha_hora_recepcion',
                        [
                                'label' => 'Fecha Recepción',
                                'attribute' => 'fecha_hora_recepcion',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    return Html::encode($model['fecha_hora_recepcion']);
                                },
                                'contentOptions' => ['style' => 'border: 1px solid #BEBFC1;'],
                        ],
                        [
                                'label' => 'Acción',
                                'attribute' => 'accion',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    return Html::encode($model['accion']);
                                },
                                'contentOptions' => ['style' => 'border: 1px solid #BEBFC1;'],
                        ],

                        //'accion',

                        [
                                'label' => 'Estado',
                                'attribute' => 'estado_seguimiento',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    return $model['estado_seguimiento'];
                                },
                                'contentOptions' => ['style' => 'border: 1px solid #BEBFC1;'],
                        ],

                        /*[
                                'attribute' => 'estado_seguimiento',
                                'format' => 'raw',
                        ],*/
                        [
                                'label' => 'Adjuntos',
                                'attribute' => 'cite_asociado',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    return "<b>".Html::encode($model['cite_asociado'])."</b>";
                                },
                                'contentOptions' => ['style' => 'border: 1px solid #BEBFC1;'],
                        ],

                        //'cite_asociado',
                        //'confirmado',
                        //'numero_copia',
                        //'copia_padre',

                        [
                                'label' => 'Modificar',
                                'format' => 'raw',
                                'value' => function ($model) {
                                    $id = $model['id_seguimiento'];

                                    $select = Html::dropDownList("campo_editar_{$id}", null, [
                                            '' => '-- Elegir campo --',
                                            'remitente' => 'Remitente',
                                            'destino' => 'Destino',
                                            'proveido' => 'Proveído',
                                            'fecha_derivacion' => 'Fecha Derivación',
                                            'fecha_recepcion' => 'Fecha Recepción',
                                            'estado' => 'Estado Seguimiento',
                                            'cite_asociado' => 'Adjuntos / Cite Asociado',
                                    ], [
                                            'class' => 'form-control input-sm selector-campo-fila',
                                            'style' => 'display: inline-block; width: 155px; margin-right: 4px;',
                                            'data-id' => $id,
                                            'data-derivado-por' => $model['derivado_por'],
                                            'data-derivado-a' => $model['derivado_a'],
                                            'data-proveido' => $model['proveido'],
                                            'data-fecha-derivacion' => $model['fecha_hora_derivacion'],
                                            'data-fecha-recepcion' => $model['fecha_hora_recepcion'],
                                            'data-estado' => $model['id_estado_seguimiento'],
                                            'data-cite' => $model['cite_asociado'],
                                    ]);

                                    $btn = Html::button('<i class="fa fa-edit"></i>', [
                                            'type' => 'button',
                                            'class' => 'btn btn-sm btn-warning btn-abrir-uno-a-uno',
                                            'title' => 'Modificar campo seleccionado',
                                            'data-target-select' => "campo_editar_{$id}",
                                    ]);

                                    return $select . $btn;
                                },
                                'contentOptions' => ['style' => 'border: 1px solid #BEBFC1; white-space: nowrap;'],
                        ],


                ],
        ]); ?>
    </div>

<!--   #####################################################################################################################################################     -->

<?php
// CODIGO PARA ONTENER LA LISTA DE CITES SIN ASIGNAR Y SOLO DISPONIBLES
$subQuery = (new Query())
        ->select(new Expression('1'))
        ->from(['h' => 'hojas_ruta'])
        ->where('h.fk_documento = d.id_documento')
        ->andWhere(['h.activo' => 1]);

$listaCites = (new Query())
        ->select([
                'd.id_documento',
                'd.codigo',
        ])
        ->from(['d' => 'documentos'])
        ->where(['d.activo' => 1])
        ->andWhere(['d.fk_estado_documento' => [1, 2, 5, 6]])
        //->andWhere(['d.fk_usuario' => Yii::$app->user->identity->id_usuario])
        ->andWhere(['d.gestion' => date('Y')])
        ->andWhere(['not exists', $subQuery])
        ->orderBy([
                    'd.fk_tipo_documento' => SORT_ASC,
                    'd.id_documento' => SORT_ASC
                  ])
        ->all();

// Convertimos el resultado en un array [id_usuario => texto_personalizado]
$dataSelectCites = ArrayHelper::map($listaCites, 'id_documento', function($item) {
    return $item['codigo'];
});

// CODIGO PARA ONTENER LA LISTA DE ESTADOS DE SEGUIMIENTOS
$listaEstados = (new Query())
        ->select([
                'e.id_estado',
                'e.estado'
        ])
        ->from(['e' => 'estados'])
        ->where([
                'e.activo' => 1,
                'e.id_estado' => [1, 2, 3, 4],
                ])
        //->andWhere(['<>', 'u.id_usuario', Yii::$app->user->identity->id_usuario])
        ->all();

// Convertimos el resultado en un array [id_usuario => texto_personalizado]
$dataSelectEstados = ArrayHelper::map($listaEstados, 'id_estado', function($item) {
    return $item['estado'];
});

// CODIGO PARA ONTENER LA LISTA DE USUARIOS REMITENTE Y DESTINO
$usuariosSeguimiento = (new Query())
        ->select([
                'u.id_usuario',
                'nombre_completo' => "INITCAP(COALESCE(al.nombre, u.nombre))",
                'cargo_completo' => "COALESCE(al.cargo, u.cargo)",
                'area_nombre' => "a.area"
        ])
        ->from(['u' => 'usuarios'])
        ->leftJoin(['a' => 'areas'], 'u.fk_area = a.id_area')
        ->leftJoin(['al' => 'alias'], 'al.fk_usuario = u.id_usuario AND al.activo = 1')
        ->where(['u.activo' => 1])
        //->andWhere(['<>', 'u.id_usuario', Yii::$app->user->identity->id_usuario])
        ->all();

// Convertimos el resultado en un array [id_usuario => texto_personalizado]
$dataSelectSeguimiento = ArrayHelper::map($usuariosSeguimiento, 'id_usuario', function($item) {
    return $item['nombre_completo'] . '<br><b style="font-size: 9pt;"><i>(' . $item['cargo_completo'] . ')</i></b> <br> ' . $item['area_nombre']. ' ' ;
});

// CODIGO PARA OBTENER LA LISTA DE USUARIOS SOLICITANTES
// Ejecutamos la consulta adaptada a la sintaxis de Query de Yii2
$usuariosData = (new Query())
        ->select([
                'u.id_usuario',
                'nombre_completo' => "INITCAP(COALESCE(al.nombre, u.nombre))",
                'cargo_completo' => "COALESCE(al.cargo, u.cargo)",
                'area_nombre' => "a.area"
        ])
        ->from(['u' => 'usuarios'])
        ->leftJoin(['a' => 'areas'], 'u.fk_area = a.id_area')
        ->leftJoin(['al' => 'alias'], 'al.fk_usuario = u.id_usuario AND al.activo = 1')
        ->where(['u.activo' => 1])
        ->andWhere(['<>', 'u.id_usuario', Yii::$app->user->identity->id_usuario])
        ->all();

// Convertimos el resultado en un array [id_usuario => texto_personalizado]
$dataSelect = ArrayHelper::map($usuariosData, 'id_usuario', function($item) {
    return $item['nombre_completo'] . '<br><b style="font-size: 9pt;"><i>(' . $item['cargo_completo'] . ')</i></b> <br> ' . $item['area_nombre']. ' ' ;
});
?>

<?php Modal::begin([
                'id' => 'modal-editar-uno',
                'size' => Modal::SIZE_LARGE,
                'header' => '<h4 class="modal-title"><i class="fa fa-edit"></i> <span id="titulo-campo-edicion">Modificar campo y registrar bitácora</span></h4>',
                'footer' =>
                        Html::button('Cancelar', ['class' => 'btn btn-danger', 'data-dismiss' => 'modal']) . ' ' .
                        Html::button('<i class="fa fa-save"></i> Guardar cambio y bitácora', ['class' => 'btn btn-success', 'id' => 'btn-guardar-uno']),
        ]); ?>

        <?php $formSoporte = ActiveForm::begin([
                'id' => 'form-editar-uno',
                'enableClientValidation' => false,
        ]); ?>

        <input type="hidden" name="id_seguimiento" id="edit-id-seguimiento">
        <input type="hidden" name="campo" id="edit-campo">

        <!-- BLOQUE 1: CAMPO INDIVIDUAL A MODIFICAR (UNO POR UNO) -->
        <div class="panel panel-warning">
            <div class="panel-heading"><strong>1. Dato del seguimiento a modificar</strong></div>
            <div class="panel-body">
                <!-- 1. Remitente -->
                <div class="grupo-campo-edicion" data-campo="remitente" style="display:none;">
                    <label>Remitente (Derivado por)</label>
<!--                    --><?php //= Html::dropDownList('valor_remitente', null, $dataSelectSeguimiento, [
//                            'id' => 'input-remitente',
//                            'class' => 'form-control',
//                            'prompt' => '-- Seleccione remitente --',
//                    ]) ?>
                    <?= Select2::widget([
                            'name' => 'valor_remitente',
                            'id' => 'input-remitente',
                            'value' => null,
                            'data' => $dataSelectSeguimiento,
                            'options' => [
                                    'placeholder' => '-- Seleccione remitente --',
                            ],
                            'pluginOptions' => [
                                    'allowClear' => true,
                                    'dropdownParent' => '#modal-editar-uno',
                                // Permitir que Select2 interprete las etiquetas HTML (<br>, <b>)
                                    'escapeMarkup' => new JsExpression("function (markup) { return markup; }"),
                            ],
                    ]) ?>
                </div>

                <!-- 2. Destino -->
<!--                <div class="grupo-campo-edicion" data-campo="destino" style="display:none;">-->
<!--                    <label>Destino (Derivado a)</label>-->
<!--                    --><?php //= Html::dropDownList('valor_destino', null, $dataSelectSeguimiento, [
//                            'id' => 'input-destino',
//                            'class' => 'form-control',
//                            'prompt' => '-- Seleccione destino --',
//                    ]) ?>
<!---->
<!---->
<!--                </div>-->

                <div class="grupo-campo-edicion" data-campo="destino" style="display:none;">
                    <label>Destino (Derivado a)</label>
                    <?= Select2::widget([
                            'name' => 'valor_destino',
                            'id' => 'input-destino',
                            'value' => null,
                            'data' => $dataSelectSeguimiento,
                            'options' => [
                                    'placeholder' => '-- Seleccione destino --',
                            ],
                            'pluginOptions' => [
                                    'allowClear' => true,
                                    'dropdownParent' => '#modal-editar-uno',
                                    // Permitir que Select2 interprete las etiquetas HTML (<br>, <b>)
                                    'escapeMarkup' => new JsExpression("function (markup) { return markup; }"),
                            ],
                    ]) ?>
                </div>

                <!-- 3. Proveído -->
                <div class="grupo-campo-edicion" data-campo="proveido" style="display:none;">
                    <label>Proveído</label>
                    <textarea name="valor_proveido" id="input-proveido" rows="3" class="form-control"></textarea>
                </div>

                <!-- 4. Fecha Derivación -->
                <div class="grupo-campo-edicion" data-campo="fecha_derivacion" style="display:none;">
                    <label>Fecha y Hora de Derivación</label>
                    <input type="text" name="valor_fecha_derivacion" id="input-fecha-derivacion" class="form-control">
                </div>

                <!-- 5. Fecha Recepción -->
                <div class="grupo-campo-edicion" data-campo="fecha_recepcion" style="display:none;">
                    <label>Fecha y Hora de Recepción</label>
                    <input type="text" name="valor_fecha_recepcion" id="input-fecha-recepcion" class="form-control">
                </div>

                <!-- 6. Estado Seguimiento -->
                <div class="grupo-campo-edicion" data-campo="estado" style="display:none;">
                    <label>Estado de Seguimiento</label>
                    <?= Html::dropDownList('valor_estado', null, $dataSelectEstados, [
                            'id' => 'input-estado',
                            'class' => 'form-control',
                            'prompt' => '-- Seleccione estado --',
                    ]) ?>
                </div>

                <!-- 7. Cite Asociado / Adjuntos -->
                <div class="grupo-campo-edicion" data-campo="cite_asociado" style="display:none;">
                    <label>Cite Asociado (Adjunto)</label>
<!--                    --><?php //= Html::dropDownList('valor_cite_asociado', null, $dataSelectCites, [
//                            'id' => 'input-cite-asociado',
//                            'class' => 'form-control',
//                            'prompt' => '-- Seleccione CITE --',
//                    ]) ?>

                    <?= Select2::widget([
                            'name' => 'valor_cite_asociado',
                            'id' => 'input-cite-asociado',
                            'value' => null,
                            'data' => $dataSelectCites,
                            'options' => [
                                    'placeholder' => '-- Seleccione CITE --',
                            ],
                            'pluginOptions' => [
                                    'allowClear' => true,
                                    'dropdownParent' => '#modal-editar-uno',
                                // Permitir que Select2 interprete las etiquetas HTML (<br>, <b>)
                                    'escapeMarkup' => new JsExpression("function (markup) { return markup; }"),
                            ],
                    ]) ?>

<!--                    <input type="text" name="valor_cite_asociado" id="input-cite-asociado" class="form-control">-->
                </div>
            </div>
        </div>

        <!-- BLOQUE 2: BITÁCORA EN SOPORTE TÉCNICO -->
        <div class="panel panel-info">
            <div class="panel-heading"><strong>2. Registro de bitácora (Soporte Técnico)</strong></div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-md-6">
                        <?= $formSoporte->field($modelSoporte, 'correlativo')->textInput([
                                'id' => 'soporte-correlativo',
                                'maxlength' => true,
                                'readonly' => true,
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $formSoporte->field($modelSoporte, 'medio_solicitud')->widget(Select2::classname(), [
                                'data' => $mediosSolicitud,
                                'options' => [
                                        'id' => 'soporte-medio-solicitud',
                                        'placeholder' => 'Seleccione medio de solicitud...',
                                ],
                                'pluginOptions' => [
                                        'allowClear' => true,
                                        'dropdownParent' => '#modal-editar-uno',
                                ],
                        ]) ?>
                    </div>
                </div>

                <?= $formSoporte->field($modelSoporte, 'fk_historicousuario_solicitante')->widget(Select2::classname(), [
                        'data' => $dataSelect,
                        'options' => [
                                'id' => 'soporte-solicitante',
                                'placeholder' => 'Seleccione usuario solicitante...',
                        ],
                        'pluginOptions' => [
                                'allowClear' => true,
                                'dropdownParent' => '#modal-editar-uno',
                                // Permitir que Select2 interprete las etiquetas HTML (<br>, <b>)
                                'escapeMarkup' => new JsExpression("function (markup) { return markup; }"),
                        ],
                ])->label('Usuario Solicitante') ?>

                <?= $formSoporte->field($modelSoporte, 'descripcion_solicitud')->textarea([
                        'id' => 'soporte-descripcion',
                        'rows' => 4,
                        'placeholder' => 'Detalle la actividad realizada o el motivo de la modificación...',
                ]) ?>
            </div>
        </div>

<?php ActiveForm::end(); ?>

<?php Modal::end(); ?>


<?php
$urlGuardarUno = Url::to(['editar-campo-seguimiento']);

$this->registerJs(<<<JS
$(document).on('click', '.btn-abrir-uno-a-uno', function () {
    var selectName = $(this).data('target-select');
    var \$select = $('select[name="' + selectName + '"]');
    var campo = \$select.val();

    if (!campo) {
        alert('Primero selecciona el campo que deseas modificar en esta fila.');
        \$select.focus();
        return;
    }

    var textoCampo = \$select.find('option:selected').text();
    var hojaRutaActual = $('#w0').data('hoja-ruta') || '';

    $('#titulo-campo-edicion').text('Modificar: ' + textoCampo);
    $('#edit-id-seguimiento').val(\$select.data('id'));
    $('#edit-campo').val(campo);

    // Precargar correlativo de la hoja de ruta si está disponible en la vista/fila
    if (hojaRutaActual) {
        $('#soporte-correlativo').val(hojaRutaActual);
    }

    $('.grupo-campo-edicion').hide();
    $('.grupo-campo-edicion[data-campo="' + campo + '"]').show();

    if (campo === 'remitente') {
        $('#input-remitente').val(\$select.data('derivado-por'));
    } else if (campo === 'destino') {
        $('#input-destino').val(\$select.data('derivado-a'));
    } else if (campo === 'proveido') {
        $('#input-proveido').val(\$select.data('proveido'));
    } else if (campo === 'fecha_derivacion') {
        $('#input-fecha-derivacion').val(\$select.data('fecha-derivacion'));
    } else if (campo === 'fecha_recepcion') {
        $('#input-fecha-recepcion').val(\$select.data('fecha-recepcion'));
    } else if (campo === 'estado') {
        $('#input-estado').val(\$select.data('estado'));
    } else if (campo === 'cite_asociado') {
        $('#input-cite-asociado').val(\$select.data('cite'));
    }

    $('#modal-editar-uno').modal('show');
});

$('#btn-guardar-uno').on('click', function () {
    var \$btn = $(this);
    var campo = $('#edit-campo').val();
    var idSeguimiento = $('#edit-id-seguimiento').val();
    var valor = '';

    if (campo === 'remitente') valor = $('#input-remitente').val();
    else if (campo === 'destino') valor = $('#input-destino').val();
    else if (campo === 'proveido') valor = $('#input-proveido').val();
    else if (campo === 'fecha_derivacion') valor = $('#input-fecha-derivacion').val();
    else if (campo === 'fecha_recepcion') valor = $('#input-fecha-recepcion').val();
    else if (campo === 'estado') valor = $('#input-estado').val();
    else if (campo === 'cite_asociado') valor = $('#input-cite-asociado').val();

    \$btn.prop('disabled', true);

    $.ajax({
        url: '{$urlGuardarUno}',
        type: 'POST',
        dataType: 'json',
        data: {
            id_seguimiento: idSeguimiento,
            campo: campo,
            valor: valor,
            Soportetecnico: {
                correlativo: $('#soporte-correlativo').val(),
                fk_historicousuario_solicitante: $('#soporte-solicitante').val(),
                medio_solicitud: $('#soporte-medio-solicitud').val(),
                descripcion_solicitud: $('#soporte-descripcion').val()
            },
            _csrf: yii.getCsrfToken()
        },
        success: function (res) {
            \$btn.prop('disabled', false);
            if (res.ok) {
                $('#soporte-descripcion').val('');
                $('#modal-editar-uno').modal('hide');
                $('.soportetecnico-form form').submit();
            } else {
                alert(res.mensaje || 'No se pudo guardar el cambio.');
            }
        },
        error: function () {
            \$btn.prop('disabled', false);
            alert('Error de comunicación al guardar el cambio.');
        }
    });
});
JS);
?>



<?php endif; ?>


