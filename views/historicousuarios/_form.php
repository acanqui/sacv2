<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

use kartik\date\DatePicker;
use yii\helpers\ArrayHelper;
use kartik\select2\Select2;
use app\models\Usuarios;

/* @var $this yii\web\View */
/* @var $model app\models\Historicousuarios */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="historicousuarios-form">

    <?php $form = ActiveForm::begin(); ?>

<!--    --><?php //= $form->field($model, 'fk_usuario')->textInput() ?>
    <?= $form->field($model, 'fk_usuario')->widget(Select2::classname(), [
            'data'=> ArrayHelper::map(Usuarios::find()->all(), 'id_usuario', 'nombre'),
            'language' => 'es',
            'options' => ['placeholder' => 'Seleccione Usuario'],
            'pluginOptions' => [
                    'allowClear' => true
            ],
    ])-> label('Seleccione Usuario'); ?>

<!--    --><?php //= $form->field($model, 'fk_cargo')->textInput() ?>
    <?= $form->field($model, 'fk_cargo')->widget(Select2::classname(), [
            'data'=> ArrayHelper::map(\app\models\Cargos::find()->all(), 'id_cargo', 'nombre_cargo'),
            'language' => 'es',
            'options' => ['placeholder' => 'Seleccione Cargo'],
            'pluginOptions' => [
                    'allowClear' => true
            ],
    ])-> label('Seleccione Cargo'); ?>

<!--    --><?php //= $form->field($model, 'fecha_inicio')->textInput() ?>
    <?= $form->field($model, 'fecha_inicio')->textInput()->widget(DatePicker::classname(), [
            'name' => 'fecha_inicio',
            'readonly' => true,
            'options' => ['placeholder' => 'Seleccione fecha inicio',
                    'value'=>$model->isNewRecord ? date('d/m/Y') : Yii::$app->formatter->asDate($model->fecha_inicio, 'dd/MM/yyyy'),
            ], //'value' => date('Y-m-d')
            'pluginOptions' => [
                    'autoclose'=>true,
                    'format' => 'dd/mm/yyyy']

    ])->label('Fecha Inicio') ?>


<!--    --><?php //= $form->field($model, 'fecha_fin')->textInput() ?>
    <?= $form->field($model, 'fecha_fin')->textInput()->widget(DatePicker::classname(), [
            'name' => 'fecha_fin',
            'readonly' => true,
            'options' => [
                            'placeholder' => 'Seleccione fecha fin',
                         ], //'value' => date('Y-m-d')
            'pluginOptions' => [
                    'autoclose'=>true,
                    'format' => 'dd/mm/yyyy']

    ])->label('Fecha Fin') ?>


<!--    --><?php //= $form->field($model, 'archivo')->textInput() ?>
    <?= $form->field($model, 'archivo')->checkbox([
            'value' => 1,
            'uncheck' => 0,
    ]) ?>

<!--    --><?php //= $form->field($model, 'enviar_email')->textInput() ?>
    <?= $form->field($model, 'enviar_email')->checkbox([
            'value' => 1,
            'uncheck' => 0,
    ]) ?>

<!--    --><?php //= $form->field($model, 'enviar_whatsapp')->textInput() ?>
    <?= $form->field($model, 'enviar_whatsapp')->checkbox([
            'value' => 1,
            'uncheck' => 0,
    ]) ?>

<!--    --><?php //= $form->field($model, 'punto_ingreso')->textInput() ?>
    <?= $form->field($model, 'punto_ingreso')->checkbox([
            'value' => 1,
            'uncheck' => 0,
    ]) ?>

    <?= $form->field($model, 'descripcion')->textarea(['rows' => 6]) ?>

<!--    --><?php //= $form->field($model, 'fk_usuario_registro')->textInput() ?>

<!--    --><?php //= $form->field($model, 'fecha_registro')->textInput() ?>

<!--    --><?php //= $form->field($model, 'activo')->textInput() ?>

    <br>
    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? "<span class='glyphicon glyphicon-floppy-disk'></span> Guardar Cargo" : "<span class='glyphicon glyphicon-floppy-disk'></span> Modificar Cargo", ['class' => 'btn btn-primary', 'id'=>'mybotonsave2' ]) ?>
        <?=Html::a("<i class='glyphicon glyphicon-ban-circle'></i> <span style='font-size:9pt;'> Cancelar</span>", ['index'], ['class' => 'btn btn-danger']); ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
