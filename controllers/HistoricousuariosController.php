<?php

namespace app\controllers;

use Yii;
use app\models\Historicousuarios;
use app\models\HistoricousuariosSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * HistoricousuariosController implements the CRUD actions for Historicousuarios model.
 */
class HistoricousuariosController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Lists all Historicousuarios models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new HistoricousuariosSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Historicousuarios model.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Historicousuarios model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Historicousuarios();

        if ($model->load(Yii::$app->request->post()) ) {

            if (!empty($model->fecha_inicio)) {
                $fechaObj = \DateTime::createFromFormat('d/m/Y', trim($model->fecha_inicio));
                if ($fechaObj !== false) {
                    $model->fecha_inicio = $fechaObj->format('Y-m-d');
                }
            }

            $model->fecha_registro=date('Y-m-d H:i:s');
            $model->fk_usuario_registro=Yii::$app->user->identity->id_usuario;
            $model->activo=1;
            if ($model->save()){
                return $this->redirect(['index']);
                //return $this->redirect(['view', 'id' => $model->id_historicousuario]);
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Historicousuarios model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post())) {

            if (!empty($model->fecha_inicio)) {
                $fechaObj = \DateTime::createFromFormat('d/m/Y', trim($model->fecha_inicio));
                if ($fechaObj !== false) {
                    $model->fecha_inicio = $fechaObj->format('Y-m-d');
                }
            }

            if($model->save()){
                return $this->redirect(['index']);
                //return $this->redirect(['view', 'id' => $model->id_historicousuario]);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Historicousuarios model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Historicousuarios model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Historicousuarios the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Historicousuarios::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
