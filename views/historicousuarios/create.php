<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Historicousuarios */

//$this->title = 'Create Historicousuarios';
$this->params['breadcrumbs'][] = ['label' => 'Historicousuarios', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Nuevo registro'; //$this->title;
?>

<div class="row">
    <div class="col-md-6">
        <div class="card-body">
            <h5 style="color:#0B4C5F;" ><i class="fa fa-user-plus" style="font-size:30pt;" ></i>&nbsp;&nbsp;&nbsp;
                <b><u style="font-size: 18pt;">Crear nuevo Usuario</u></b>
            </h5>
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
<br>

<div class="historicousuarios-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
