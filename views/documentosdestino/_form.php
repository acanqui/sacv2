<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Documentosdestino */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="documentosdestino-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'fk_documento')->textInput() ?>

    <?= $form->field($model, 'fk_historicousuario')->textInput() ?>

    <?= $form->field($model, 'activo')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
