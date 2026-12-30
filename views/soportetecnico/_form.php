<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Soportetecnico */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="soportetecnico-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'correlativo')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'fk_historicousuario_solicitante')->textInput() ?>

    <?= $form->field($model, 'medio_solicitud')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'descripcion_solicitud')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'fecha_registro')->textInput() ?>

    <?= $form->field($model, 'fk_historicousuario_admin')->textInput() ?>

    <?= $form->field($model, 'activo')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
