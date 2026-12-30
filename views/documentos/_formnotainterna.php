<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

use kartik\date\DatePicker;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;

use app\models\Hojasruta;
use app\models\Estadodocumento;
use app\models\Documentos;
use app\models\Usuarios;
use app\models\Listaderivacion;
use kartik\editors\Summernote;

use yii\web\JsExpression;

use yii\db\Query;

/* @var $this yii\web\View */
/* @var $model app\models\Documentos */
/* @var $form yii\widgets\ActiveForm */
?>
<script src="<?=Yii::$app->request->baseUrl; ?>/js/jquery.js"></script>
<script>
    /*
$(document).ready(function() {
    
    $("#mybotonsavedos" ).click(function() {
        
        //alert('prueba');
        $(this).prop("disabled",true).text("Enviando...").submit();
    }); 
    
    $("#mybotonsave" ).click(function() {
        $(this).prop("disabled",true).text("Enviando...").submit();
    });
    
    
    
 });   */ 
</script>
<script type="text/javascript">

function destinatario(valor1, valor2){	

	$("#documentos-destinatario_nombres").val(valor1);
	$("#documentos-destinatario_cargo").val(valor2);
	//$("#usuario_destino").val(valor3);
}

function via(valor1, valor2){	

	var nombres=$("#documentos-via_nombres").val();
	var cargo=$("#documentos-via_cargo").val();

	if (nombres=='' && cargo=='') 
	{
		$("#documentos-via_nombres").val(valor1);
		$("#documentos-via_cargo").val(valor2);		
	}
	else{
		nombres=nombres+';'+valor1;
		cargo=cargo+';'+valor2;
		$("#documentos-via_nombres").val(nombres);
		$("#documentos-via_cargo").val(cargo);
	}
}
</script>

<div class="row">
    <div class="col-md-6">
        <div class="card-body">
          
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

<?php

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



// Ejecutamos la consulta adaptada a la sintaxis de Query de Yii2
$usuariosDataVia = (new Query())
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
$dataSelectVia = ArrayHelper::map($usuariosData, 'id_usuario', function($item) {
    return $item['nombre_completo'] . '<br><b style="font-size: 9pt;"><i>(' . $item['cargo_completo'] . ')</i></b> <br> ' . $item['area_nombre']. ' ' ;
});

?>

<?php $form = ActiveForm::begin(); ?>



<div class="row">
 <div class="col-md-12">
     

    <div class="form-group">

        <?= Html::submitButton($model->isNewRecord ? "<span class='glyphicon glyphicon-floppy-disk'></span> Guardar Documento" : "<span class='glyphicon glyphicon-floppy-disk'></span> Modificar Documento", ['class' => 'btn btn-primary', 'id'=>'mybotonsave']) ?>

        <?=Html::a("<i class='glyphicon glyphicon-ban-circle'></i> <span style='font-size:9pt;'> Cancelar</span>", [$model->isNewRecord ? 'site/menudocumentos':'documentos/admintipo', 'gestion' => date('Y'), 'tipo'=>2], ['class' => 'btn btn-danger']); ?>
    </div>    

    <?php //= $form->field($model, 'destinatario_titulo')->textInput(['maxlength' => true]) ?>
        
    <?= $form->field($model, 'codigo')->textInput(['maxlength' => true, 'readonly'=>true, 'value'=>$model->isNewRecord ? "........." : $model->codigo, 'style'=>$model->isNewRecord ? " " : "font-size:13pt; color:#1A2226 ;"]) ?>

    <?php //= $form->field($model, 'destinatario_nombres')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'destinatario_nombres')->widget(Select2::classname(), [
             'data' => $dataSelect,
             'language' => 'es',
             'options' => ['placeholder' => 'Seleccione Perfil de usuario'],
             'pluginOptions' => [
                     'allowClear' => true,
                     // Permitir que Select2 interprete las etiquetas HTML (<br>, <b>)
                     'escapeMarkup' => new JsExpression("function (markup) { return markup; }"),
             ],
    ])->label('Seleccione Destinatario'); ?>


     <?php //= $form->field($model, 'destinatario_cargo')->textInput(['maxlength' => true]) ?>
        
     <?php //= $form->field($model, 'via_nombres')->textInput(['maxlength' => true]) ?>
     <?= $form->field($model, 'via_nombres')->widget(Select2::classname(), [
             'data' => $dataSelectVia,
             'language' => 'es',
             'options' => [
                     'placeholder' => 'Seleccione Perfil de usuario',
                     'multiple' => true // <--- Habilita la selección múltiple
             ],
             'pluginOptions' => [
                     'allowClear' => true,
                 // Permitir que Select2 interprete las etiquetas HTML (<br>, <b>)
                     'escapeMarkup' => new JsExpression("function (markup) { return markup; }"),
             ],
     ])->label('Seleccione Vía'); ?>

    <?php //= $form->field($model, 'via_cargo')->textInput(['maxlength' => true]) ?><!--    -->

    <?php //= $form->field($model, 'destinatario_institucion')->textInput(['maxlength' => true]) ?>

    
</div>


<!--
<div class="col-md-6">
    <style type="text/css">
        thead tr th {
            position: sticky;
            top: 0;
            z-index: 10;
            background-color: #B8C7CD;
        }


    </style>

   <div class="card-body pad table-responsive"  style="height:400px; overflow:auto; border:1px solid lightgray; border-radius: 5px;">
       <table class="table table-hover table-bordered table-striped" style="width:100%; height:100%;" >
           <thead>
                  <tr style="background-color: #B8C7CD;">
                  <th>ID</th>
                  <th>NOMBRE</th>

                  <th>&Aacute;REA/UNIDAD</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                <?php

                    $dataReader=Documentos::getListaderivacion();
                    $i=0;
                    foreach($dataReader as $row){
                    $i++;
                ?>
                  <tr style="font-size: 7.5pt;  border-bottom: solid 0.11em gray;">
                      <td><?=$i?></td>
                      <td><?= Usuarios::getNameUsuario($row['id_usuario'])?><br><b><?=$row['cargo']?><b></td>
                        <td style="vertical-align: middle;"><?=Usuarios::getUsuarioArea($row['id_usuario'])?></td>
                        <td style="vertical-align: middle; width: 23%;">
                            <a onclick="javascript:destinatario('<?=Usuarios::getNameUsuario($row['id_usuario'])?>','<?= $row['cargo'] ?>');" style="text-decoration:none; color: white;font-size: 12px;" class='btn btn-primary'>Destino</a>
                            <a onclick="javascript:via('<?=Usuarios::getNameUsuario($row['id_usuario'])?>','<?=$row['cargo'] ?>');" style="text-decoration:none; color: white;font-size: 12px;"  class='btn btn-warning'>V&iacute;a</a>
                        </td>
                    </tr>
                <?php } ?>
              </tbody>
            </table>
   </div>
 </div>
    -->


    
</div>


<div class="row">
 <div class="col-md-12">    
    <?php //= $form->field($model, 'remitente_institucion')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'referencia')->textarea(['rows' => 2]) ?>

    <?php //= $form->field($model, 'contenido')->textarea(['rows' => 6]) ?>
     <?php echo $form->field($model, 'contenido')->widget(Summernote::class, [
                    'useKrajeePresets' => true,
                 /*   'pluginOptions'=>[
                                        'height' => 300,
                                        'dialogsFade' => true,
                                        'toolbar' => [
                                            ['style1', ['style']],
                                            ['style2', ['bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript']],
                                            ['font', ['fontname', 'fontsize', 'color', 'clear']],
                                            ['para', ['ul', 'ol', 'paragraph', 'height']],
                                            ['insert', ['link', 'picture', 'video', 'table', 'hr']],
                                        ],
                                        'fontSizes' => ['7','8', '9', '10', '11', '12', '13', '14', '16', '18', '20', '24', '36', '48'],
                                        'codemirror' => [
                                            //'theme' => Codemirror::DEFAULT_THEME,
                                            'lineNumbers' => true,
                                            'styleActiveLine' => true,
                                            'matchBrackets' => true,
                                            'smartIndent' => true,
                                            
                                        ],
                                          'enableFullScreen'=>true,
                                        'enableHelp'=>true,
                                    ] */
                    // other widget settings
                ]); ?>    
        
        
    <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'adjuntos')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'copias')->textInput(['maxlength' => true]) ?>
                </div>
            </div>
            
            
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'remitente_nombres')->textInput(['maxlength' => true, 'value'=>$model->isNewRecord ? Documentos::getNameRemitente() : $model->remitente_nombres]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'remitente_cargo')->textInput(['maxlength' => true, 'value'=>$model->isNewRecord ? Documentos::getCargoRemitente() : $model->remitente_cargo]) ?>
                </div>
            </div>
           
            
            <?php //= $form->field($model, 'fk_estado_documento')->textInput() ?>
            
            
            <?= $form->field($model, 'fk_estado_documento')->widget(Select2::classname(), [
                        'data'=> ArrayHelper::map(Estadodocumento::find()->all(), 'id_estado_documento', 'estado_documento'), 
                        'language' => 'es',
                        'options' => ['placeholder' => 'Seleccione estado documento',  'value' => 2,],
                        'pluginOptions' => [
                            'allowClear' => true
                        ],
                    ])->label('Estado documento'); ?>
            
            <div class="form-group">
                <?= Html::submitButton($model->isNewRecord ? "<span class='glyphicon glyphicon-floppy-disk'></span> Guardar Documento" : "<span class='glyphicon glyphicon-floppy-disk'></span> Modificar Documento", ['class' => 'btn btn-primary', 'id'=>'mybotonsavedos']) ?>
                <?=Html::a("<i class='glyphicon glyphicon-ban-circle'></i> <span style='font-size:9pt;'> Cancelar</span>", [$model->isNewRecord ? 'site/menudocumentos':'documentos/admintipo', 'gestion' => date('Y'), 'tipo'=>2], ['class' => 'btn btn-danger']); ?>
                
            </div>    
        
    <?php //= $form->field($model, 'fecha')->textInput() ?>

    <?php //= $form->field($model, 'hora')->textInput() ?>

    <?php //= $form->field($model, 'nro_hojas')->textInput(['maxlength' => true]) ?>

    <?php //= $form->field($model, 'gestion')->textInput() ?>

    <?php //= $form->field($model, 'fecha_registro')->textInput() ?>

    <?php //= $form->field($model, 'hora_registro')->textInput() ?>

    <?php //= $form->field($model, 'fk_usuario')->textInput() ?>

    <?php //= $form->field($model, 'fk_tipo_documento')->textInput() ?>

    <?php //= $form->field($model, 'fk_area')->textInput() ?>

    <?php //= $form->field($model, 'fk_documento')->textInput() ?>

    <?php //= $form->field($model, 'ruta_documento')->textInput(['maxlength' => true]) ?>

    <?php //= $form->field($model, 'activo')->textInput() ?>

    <?php //= $form->field($model, 'usuario_destino')->textInput() ?>

    <?php //= $form->field($model, 'grupo_destino')->textInput() ?>

    <?php //= $form->field($model, 'nombre_grupo')->textInput(['maxlength' => true]) ?>

    <?php //= $form->field($model, 'fk_motivo')->textInput() ?>

    <?php //= $form->field($model, 'observado')->textInput() ?>

    <?php //= $form->field($model, 'enlace_nube')->textInput(['maxlength' => true]) ?>

    <?php //= $form->field($model, 'fk_regional_suic')->textInput() ?>

    <?php //= $form->field($model, 'fk_taller_suic')->textInput() ?>

    <?php //= $form->field($model, 'fk_orden_pago_suic')->textInput() ?>

    <?php //= $form->field($model, 'carpeta_pago')->textInput() ?>

    

    </div>
  </div>   
  
  <?php ActiveForm::end(); ?>   
