<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Cargos */

//$this->title = 'Modificar Cargos ' . $model->id_cargo;
$this->params['breadcrumbs'][] = ['label' => 'Cargos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_cargo, 'url' => ['view', 'id' => $model->id_cargo]];
//$this->params['breadcrumbs'][] = 'Update';
?>

<div class="row">
    <div class="col-md-6">
        <div class="card-body">
            <h5 style="color:#0B4C5F;" ><i class="fa fa-paint-brush" style="font-size:25pt;" ></i>&nbsp;&nbsp;&nbsp;
                <b><u style="font-size: 18pt;">Modificar Cargo</u></b>
            </h5>
        </div>
    </div>
    <div class="col-md-6">
    </div>
</div>
<br>

<div class="cargos-update">

<!--    <h1>--><?php //= Html::encode($this->title) ?><!--</h1>-->

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
