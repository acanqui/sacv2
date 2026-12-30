<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Documentosvia */

$this->title = 'Create Documentosvia';
$this->params['breadcrumbs'][] = ['label' => 'Documentosvias', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="documentosvia-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
