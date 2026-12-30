<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\models\DocumentosviaSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Documentosvias';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="documentosvia-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Documentosvia', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id_documentosvia',
            'fk_documento',
            'fk_historicousuario',
            'activo',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>


</div>
