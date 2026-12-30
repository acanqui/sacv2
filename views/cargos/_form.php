<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

use yii\helpers\ArrayHelper;
use kartik\select2\Select2;
use app\models\Perfiles;
use app\models\Niveles;
use app\models\Areas;
use app\models\Regionales;

/* @var $this yii\web\View */
/* @var $model app\models\Cargos */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="cargos-form">

    <?php $form = ActiveForm::begin(); ?>


    <?= $form->field($model, 'nombre_cargo')->textInput(['maxlength' => true, 'style' => 'text-transform: uppercase;',]) ?>

    <?= $form->field($model, 'descripcion')->textarea(['rows' => 3]) ?>

<!--    --><?php //= $form->field($model, 'cargo_asignado')->textInput() ?>
    <?= $form->field($model, 'cargo_asignado')->checkbox([
            'value' => 1,
            'uncheck' => 0,
    ]) ?>

<!--    --><?php //= $form->field($model, 'fk_area')->textInput() ?>
    <?= $form->field($model, 'fk_area')->widget(Select2::classname(), [
            'data'=> ArrayHelper::map(Areas::find()->all(), 'id_area', 'area'),
            'language' => 'es',
            'options' => ['placeholder' => 'Seleccione Area/Unidad'],
            'pluginOptions' => [
                    'allowClear' => true
            ],
    ])-> label('Area/Unidad Organizacional'); ?>


    <?php //= $form->field($model, 'fk_usuario')->textInput() ?>

    <?php //= $form->field($model, 'fecha_creacion')->textInput() ?>

    <?php //= $form->field($model, 'activo')->textInput() ?>

    <br>
    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? "<span class='glyphicon glyphicon-floppy-disk'></span> Guardar Cargo" : "<span class='glyphicon glyphicon-floppy-disk'></span> Modificar Cargo", ['class' => 'btn btn-primary', 'id'=>'mybotonsave2' ]) ?>
        <?=Html::a("<i class='glyphicon glyphicon-ban-circle'></i> <span style='font-size:9pt;'> Cancelar</span>", ['cargos/index'], ['class' => 'btn btn-danger']); ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
