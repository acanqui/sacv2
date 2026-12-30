<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\models\SoportetecnicoSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Soportetecnicos';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="soportetecnico-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Soportetecnico', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id_soportetecnico',
            'correlativo',
            'fk_historicousuario_solicitante',
            'medio_solicitud',
            'descripcion_solicitud:ntext',
            //'fecha_registro',
            //'fk_historicousuario_admin',
            //'activo',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>


</div>
