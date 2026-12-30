<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\SoportetecnicoSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="soportetecnico-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id_soportetecnico') ?>

    <?= $form->field($model, 'correlativo') ?>

    <?= $form->field($model, 'fk_historicousuario_solicitante') ?>

    <?= $form->field($model, 'medio_solicitud') ?>

    <?= $form->field($model, 'descripcion_solicitud') ?>

    <?php // echo $form->field($model, 'fecha_registro') ?>

    <?php // echo $form->field($model, 'fk_historicousuario_admin') ?>

    <?php // echo $form->field($model, 'activo') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
