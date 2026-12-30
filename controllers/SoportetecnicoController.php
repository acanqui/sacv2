<?php

namespace app\controllers;

use app\models\Documentos;
use app\models\Seguimientos;
use Yii;
use app\models\Soportetecnico;
use app\models\SoportetecnicoSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\data\ArrayDataProvider;


/**
 * SoportetecnicoController implements the CRUD actions for Soportetecnico model.
 */
class SoportetecnicoController extends Controller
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
     * Lists all Soportetecnico models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new SoportetecnicoSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Soportetecnico model.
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
     * Creates a new Soportetecnico model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Soportetecnico();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id_soportetecnico]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Soportetecnico model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id_soportetecnico]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Soportetecnico model.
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
     * Finds the Soportetecnico model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Soportetecnico the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Soportetecnico::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }


    /*public function actionSoporte()
    {
        $model = new Soportetecnico();
        $resultados = [];
        $busquedaRealizada = false;

        if ($model->load(Yii::$app->request->post()) && $model->validate(['correlativo'])) {
            $busquedaRealizada = true;

            // Ejemplo: buscar registros coincidentes por 'correlativo'
            // Cambia la consulta según la tabla o modelo que necesites mostrar
            $resultados = Seguimientos::find()
                ->where(['like', 'codigo', trim($model->correlativo)])
                ->orderBy(['id_seguimiento' => SORT_DESC])
                ->all();
        }

        return $this->render('soporte', [
            'model' => $model,
            'resultados' => $resultados,
            'busquedaRealizada' => $busquedaRealizada,
        ]);
    } */

    public function actionSoporte()
    {
        $model = new Soportetecnico();
        $modelSoporte = new Soportetecnico();
        $dataProvider = null;
        $busquedaRealizada = false;

        // Ajusta este valor según tu lógica o agrégalo como campo/propiedad si varía
        $tipoHojaRuta = 1;

        if ($model->load(Yii::$app->request->post()) && $model->validate(['correlativo'])) {
            $busquedaRealizada = true;
            $hojaRuta = trim($model->correlativo);

            $filas = Yii::$app->db->createCommand(
                'SELECT * FROM public.seguimiento_hoja_ruta_soporte(:p_hoja_ruta)'
            )->bindValues([
                ':p_hoja_ruta' => $hojaRuta,
                //':p_tipo_hoja_ruta' => $tipoHojaRuta,
            ])->queryAll();

            $dataProvider = new ArrayDataProvider([
                'allModels' => $filas,
                'key' => 'id_seguimiento',
                'pagination' => [
                    'pageSize' => 20,
                ],
                'sort' => [
                    'attributes' => [
                        'nro_fila',
                        'id_seguimiento',
                        'hoja_ruta',
                        'fecha_hora_derivacion',
                        'fecha_hora_recepcion',
                        'estado_seguimiento',
                    ],
                ],
            ]);
        }

        return $this->render('soporte', [
            'model' => $model,
            'dataProvider' => $dataProvider,
            'busquedaRealizada' => $busquedaRealizada,
            'hojaRuta' => $hojaRuta,
            'modelSoporte' => $modelSoporte,
        ]);
    }

    public function actionAdjuntos($hojaRuta)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        // Reemplaza esto por tu consulta real de adjuntos según $id (seguimiento o documento)
        // Ejemplo si tienes una tabla/modelo Adjunto o ruta en disco:
        $archivos = [];

        $dataReader=Seguimientos::listaCartaExterna($hojaRuta);
        foreach ($dataReader as $row2) {
            if (!empty($row2['id_documento'])) {
                $idDoc = $row2['id_documento'];
                $archivos[] = [
                    'nombre' => $row2['nombre_archivo'] ?? ('Documento #' . $idDoc . '.pdf'),
                    'url' => \yii\helpers\Url::to(['ver-pdf', 'id' => $idDoc]),
                ];
            }
        }

        // Supongamos que obtienes una lista de registros/rutas:
        // foreach ($registrosAdjuntos as $adj) {
        //     $archivos[] = [
        //         'nombre' => $adj->nombre_archivo,
        //         'url' => \yii\helpers\Url::to(['ver-pdf', 'id' => $adj->id_adjunto]),
        //     ];
        // }

        return [
            'ok' => true,
            'archivos' => $archivos,
        ];
    }

    public function actionVerPdf($id)
    {
        // Busca el registro/ruta del PDF según $id
        // $rutaCompleta = ...
        $model = Documentos::findOne($id);
        $filePath = '/uploads/'.$model->gestion;
        $rutaCompleta = Yii::getAlias('./'.$filePath.'/'.$model->ruta_documento);

        if (empty($rutaCompleta) || !is_file($rutaCompleta)) {
            $this->layout = false;
            return $this->renderPartial('_sin_adjunto');
        }

        return Yii::$app->response->sendFile($rutaCompleta, basename($rutaCompleta), [
            'mimeType' => 'application/pdf',
            'inline' => true,
        ]);
    }




    public function actionEditarCampoSeguimiento()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $idSeguimiento = Yii::$app->request->post('id_seguimiento');
        $campo = Yii::$app->request->post('campo');
        $valor = Yii::$app->request->post('valor');
        $datosSoporte = Yii::$app->request->post('Soportetecnico', []);

        $valorAnterior = null;
        $valorNuevo = null;

        if (empty($idSeguimiento) || empty($campo)) {
            return ['ok' => false, 'mensaje' => 'Faltan parámetros obligatorios.'];
        }

        // Helper para obtener el registro actual del seguimiento
        $obtenerSeguimientoActual = function () use ($idSeguimiento) {
            $row = (new \yii\db\Query())
                ->from('seguimientos')
                ->where(['id_seguimiento' => $idSeguimiento])
                ->one();

            return $row ?: null;
        };

        // Código para parsear las fechas y horas de derivación y recepción
        $parsearFechaHora = function ($texto) {
            $texto = trim((string) $texto);
            if ($texto === '') {
                return null;
            }
            foreach (['d/m/Y H:i:s', 'd/m/Y H:i', 'Y-m-d H:i:s', 'Y-m-d H:i'] as $formato) {
                $dt = \DateTime::createFromFormat($formato, $texto);
                if ($dt instanceof \DateTime) {
                    return $dt;
                }
            }
            return null;
        };

        // Datos de trazabilidad para la bitácora
        $hojaRutaRef = null;
        $referenciaHr = null;

        switch ($campo) {
            case 'remitente':
                $actual = $obtenerSeguimientoActual();
                $valorAnterior = $actual['derivado_por'] ?? null;
                $nuevoRemitente = ($valor !== null && trim((string) $valor) !== '') ? trim((string) $valor) : null;
                $valorNuevo = $nuevoRemitente;

                $sql = 'UPDATE seguimientos SET derivado_por = :valor WHERE id_seguimiento = :id';
                $params = [':valor' => $nuevoRemitente, ':id' => $idSeguimiento];
                break;

            case 'destino':
                $actual = $obtenerSeguimientoActual();
                $valorAnterior = $actual['derivado_a'] ?? null;
                $nuevoDestino = ($valor !== null && trim((string) $valor) !== '') ? trim((string) $valor) : null;
                $valorNuevo = $nuevoDestino;

                $sql = 'UPDATE seguimientos SET derivado_a = :valor WHERE id_seguimiento = :id';
                $params = [':valor' => $nuevoDestino, ':id' => $idSeguimiento];
                break;

            case 'proveido':
                $actual = $obtenerSeguimientoActual();
                $valorAnterior = $actual['proveido'] ?? null;
                $nuevoProveido = trim((string) $valor);
                $valorNuevo = $nuevoProveido !== '' ? $nuevoProveido : null;

                $sql = 'UPDATE seguimientos SET proveido = :valor WHERE id_seguimiento = :id';
                $params = [':valor' => $nuevoProveido, ':id' => $idSeguimiento];
                break;

            case 'fecha_derivacion':
                $dt = $parsearFechaHora($valor);
                if ($valor !== null && trim((string) $valor) !== '' && !$dt) {
                    return ['ok' => false, 'mensaje' => 'Formato de fecha y hora de derivación inválido.'];
                }

                $actual = $obtenerSeguimientoActual();
                if ($actual) {
                    $fAnt = $actual['fecha_derivacion'] ?? null;
                    $hAnt = $actual['hora_derivacion'] ?? null;
                    $combinadoAnt = trim(($fAnt ?? '') . ' ' . ($hAnt ?? ''));
                    $valorAnterior = $combinadoAnt !== '' ? $combinadoAnt : null;
                }

                $fecha = $dt ? $dt->format('Y-m-d') : null;
                $hora  = $dt ? $dt->format('H:i:s') : null;
                $valorNuevo = $dt ? ($fecha . ' ' . $hora) : null;

                $sql = 'UPDATE seguimientos
                    SET fecha_derivacion = :fecha,
                        hora_derivacion = :hora
                    WHERE id_seguimiento = :id';
                $params = [
                    ':fecha' => $fecha,
                    ':hora'  => $hora,
                    ':id'    => $idSeguimiento,
                ];
                break;

            case 'fecha_recepcion':
                $dt = $parsearFechaHora($valor);
                if ($valor !== null && trim((string) $valor) !== '' && !$dt) {
                    return ['ok' => false, 'mensaje' => 'Formato de fecha y hora de recepción inválido.'];
                }

                $actual = $obtenerSeguimientoActual();
                if ($actual) {
                    $fAnt = $actual['fecha_recepcion'] ?? null;
                    $hAnt = $actual['hora_recepcion'] ?? null;
                    $combinadoAnt = trim(($fAnt ?? '') . ' ' . ($hAnt ?? ''));
                    $valorAnterior = $combinadoAnt !== '' ? $combinadoAnt : null;
                }

                // Conservando tu valor por defecto cuando no hay fecha de recepción:
                $fecha = $dt ? $dt->format('Y-m-d') : '1000-01-01';
                $hora  = $dt ? $dt->format('H:i:s') : null;
                $valorNuevo = $dt ? ($fecha . ' ' . $hora) : ($fecha . ($hora ? ' ' . $hora : ''));

                $sql = 'UPDATE seguimientos
                    SET fecha_recepcion = :fecha,
                        hora_recepcion = :hora
                    WHERE id_seguimiento = :id';
                $params = [
                    ':fecha' => $fecha,
                    ':hora'  => $hora,
                    ':id'    => $idSeguimiento,
                ];
                break;

            case 'estado':
                $actual = $obtenerSeguimientoActual();
                $valorAnterior = $actual['fk_estado'] ?? null;
                $nuevoEstado = ($valor !== null && trim((string) $valor) !== '') ? trim((string) $valor) : null;
                $valorNuevo = $nuevoEstado;

                $sql = 'UPDATE seguimientos SET fk_estado = :valor WHERE id_seguimiento = :id';
                $params = [':valor' => $nuevoEstado, ':id' => $idSeguimiento];
                break;

            case 'cite_asociado':
                $actual = $obtenerSeguimientoActual();
                $seguimiento = Seguimientos::findOne($idSeguimiento);
                if (!$seguimiento) {
                    return ['ok' => false, 'mensaje' => 'No se encontró el registro de seguimiento indicado.'];
                }

                $referenciaHr = $seguimiento->codigo ?? null;

                // Si en el select el value es id_documento, buscamos el documento para sacar su codigo real
                $idDocumentoSeleccionado = trim((string) $valor);
                $documento = null;
                if ($idDocumentoSeleccionado !== '') {
                    if (ctype_digit($idDocumentoSeleccionado)) {
                        $documento = (new \yii\db\Query())
                            ->select(['id_documento', 'codigo', 'fk_usuario'])
                            ->from('documentos')
                            ->where(['id_documento' => (int) $idDocumentoSeleccionado])
                            ->one();
                    } else {
                        // Por si en algún caso llega directamente el código textual
                        $documento = (new \yii\db\Query())
                            ->select(['id_documento', 'codigo', 'fk_usuario'])
                            ->from('documentos')
                            ->where(['codigo' => $idDocumentoSeleccionado])
                            ->one();
                    }
                }

                $fkDocumento = $documento ? (int) $documento['id_documento'] : null;
                $codigoCite = $documento ? (string) $documento['codigo'] : ($idDocumentoSeleccionado !== '' ? $idDocumentoSeleccionado : null);
                $idUsuarioActual = $documento ? (int) $documento['fk_usuario'] : null;

                $hojaRutaRef = $codigoCite;
                $valorAnterior = null;
                $valorNuevo = $codigoCite;

                $fechaActual = date('Y-m-d');
                $horaActual = date('H:i:s');
                $gestionActual = (int) date('Y');

                $sql = 'INSERT INTO hojas_ruta (
                        nur, codigo, nro, fecha, hora, proceso,
                        fecha_registro, hora_registro, fk_usuario, gestion,
                        activo, fk_documento, oficial
                    ) VALUES (
                        :nur, :codigo, :nro, :fecha, :hora, :proceso,
                        :fecha_registro, :hora_registro, :fk_usuario, :gestion,
                        :activo, :fk_documento, :oficial
                    )';

                $params = [
                    ':nur' => $seguimiento->codigo ?? null,
                    ':codigo' => $codigoCite,
                    ':nro' => $idSeguimiento ?? 0,
                    ':fecha' => $fechaActual,
                    ':hora' => $horaActual,
                    ':proceso' => 4,
                    ':fecha_registro' => $fechaActual,
                    ':hora_registro' => $horaActual,
                    ':fk_usuario' => $idUsuarioActual,
                    ':gestion' => $gestionActual,
                    ':activo' => 1,
                    ':fk_documento' => $fkDocumento,
                    ':oficial' => 1,
                ];
                break;

            default:
                return ['ok' => false, 'mensaje' => 'Campo no permitido.'];
        }

        // Si aún no obtuvimos referencia de HR/NUR (en los casos UPDATE), consultamos datos básicos del seguimiento
        /*if ($referenciaHr === null && $hojaRutaRef === null) {
            $segInfo = (new \yii\db\Query())
                ->select(['codigo', 'provedio'])
                ->from('seguimientos')
                ->where(['id_seguimiento' => $idSeguimiento])
                ->one();

            if ($segInfo) {
                $referenciaHr = $segInfo['codigo'] ?? null;
                $hojaRutaRef = $segInfo['provedio'] ?? ($segInfo['codigo'] ?? null);
            }
        }*/

        $transaction = Yii::$app->db->beginTransaction();

        try {
            Yii::$app->db->createCommand($sql)->bindValues($params)->execute();

            // Código para obtener el número correlativo anual (ej. 1/2026, 2/2026...)
            $anioActual = date('Y');
            $tablaSoporte = \app\models\Soportetecnico::tableName();

            $ultimoNumero = (int) Yii::$app->db->createCommand("
            SELECT COALESCE(MAX(CAST(SPLIT_PART(correlativo, '/', 1) AS INTEGER)), 0)
            FROM {$tablaSoporte}
            WHERE correlativo ~ :regexAnio
        ", [
                ':regexAnio' => '^[0-9]+/' . $anioActual . '$',
            ])->queryScalar();

            $siguienteNumero = $ultimoNumero + 1;

            $bitacora = new \app\models\Soportetecnico();
            $bitacora->attributes = $datosSoporte;
            $bitacora->correlativo = $siguienteNumero . '/' . $anioActual;
            $bitacora->fk_historicousuario_admin = Yii::$app->user->identity->id_usuario;

            // Trazabilidad del cambio realizado
            $bitacora->hoja_ruta = $actual['codigo'] !== null ? (string) $actual['codigo'] : null;
            $bitacora->id_seguimiento = (int) $idSeguimiento;
            //$bitacora->referencia_hr = $referenciaHr !== null ? (string) $referenciaHr : null;
            $bitacora->campo_modificado = (string) $campo;
            $bitacora->valor_anterior = $valorAnterior !== null ? (string) $valorAnterior : null;
            $bitacora->nuevo_valor = $valorNuevo !== null ? (string) $valorNuevo : null;

            if (empty($bitacora->fecha_registro)) {
                $bitacora->fecha_registro = date('Y-m-d H:i:s');
            }
            if (!isset($bitacora->activo)) {
                $bitacora->activo = 1;
            }

            if (!$bitacora->save()) {
                $transaction->rollBack();
                return [
                    'ok' => false,
                    'mensaje' => 'Error al guardar la bitácora: ' . json_encode($bitacora->errors),
                ];
            }

            $transaction->commit();
            return ['ok' => true, 'mensaje' => 'Campo actualizado y bitácora registrada.'];
        } catch (\Exception $e) {
            $transaction->rollBack();
            return ['ok' => false, 'mensaje' => 'Error al guardar: ' . $e->getMessage()];
        }
    }


    public function actionEditarCampoSeguimientossss()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $idSeguimiento = Yii::$app->request->post('id_seguimiento');
        $campo = Yii::$app->request->post('campo');
        $valor = Yii::$app->request->post('valor');
        $datosSoporte = Yii::$app->request->post('Soportetecnico', []);
        $valorAnterior = null;
        $valorNuevo = null;

        if (empty($idSeguimiento) || empty($campo)) {
            return ['ok' => false, 'mensaje' => 'Faltan parámetros obligatorios.'];
        }

        // codigo para parsear las fechas y horas de derivacion y recepcion
        $parsearFechaHora = function (?string $texto): ?\DateTime {
            $texto = trim((string) $texto);
            if ($texto === '') {
                return null;
            }
            foreach (['d/m/Y H:i:s', 'd/m/Y H:i', 'Y-m-d H:i:s', 'Y-m-d H:i'] as $formato) {
                $dt = \DateTime::createFromFormat($formato, $texto);
                if ($dt instanceof \DateTime) {
                    return $dt;
                }
            }
            return null;
        };
        // *******************************************************************


        switch ($campo) {
            case 'remitente':
                $sql = 'UPDATE seguimientos SET derivado_por = :valor WHERE id_seguimiento = :id';
                $params = [':valor' => $valor ?: null, ':id' => $idSeguimiento];
                break;

            case 'destino':
                $sql = 'UPDATE seguimientos SET derivado_a = :valor WHERE id_seguimiento = :id';
                $params = [':valor' => $valor ?: null, ':id' => $idSeguimiento];
                break;

            case 'proveido':
                $sql = 'UPDATE seguimientos SET proveido = :valor WHERE id_seguimiento = :id';
                $params = [':valor' => trim((string)$valor), ':id' => $idSeguimiento];
                break;

            case 'fecha_derivacion':
                $dt = $parsearFechaHora($valor);
                if ($valor !== null && trim((string) $valor) !== '' && !$dt) {
                    return ['ok' => false, 'mensaje' => 'Formato de fecha y hora de derivación inválido.'];
                }
                $fecha = $dt ? $dt->format('Y-m-d') : null;
                $hora  = $dt ? $dt->format('H:i:s') : null;

                $sql = 'UPDATE seguimientos
                        SET fecha_derivacion = :fecha,
                            hora_derivacion = :hora
                        WHERE id_seguimiento = :id';
                $params = [
                    ':fecha' => $fecha,
                    ':hora'  => $hora,
                    ':id'    => $idSeguimiento,
                ];
                break;

            case 'fecha_recepcion':
                $dt = $parsearFechaHora($valor);
                if ($valor !== null && trim((string) $valor) !== '' && !$dt) {
                    return ['ok' => false, 'mensaje' => 'Formato de fecha y hora de recepción inválido.'];
                }
                // Conservando tu valor por defecto cuando no hay fecha de recepción:
                $fecha = $dt ? $dt->format('Y-m-d') : '1000-01-01';
                $hora  = $dt ? $dt->format('H:i:s') : null;

                $sql = 'UPDATE seguimientos
                        SET fecha_recepcion = :fecha,
                            hora_recepcion = :hora
                        WHERE id_seguimiento = :id';
                $params = [
                    ':fecha' => $fecha,
                    ':hora'  => $hora,
                    ':id'    => $idSeguimiento,
                ];
                break;

            case 'estado':
                $sql = 'UPDATE seguimientos SET fk_estado = :valor WHERE id_seguimiento = :id';
                $params = [':valor' => $valor ?: null, ':id' => $idSeguimiento];
                break;

            case 'cite_asociado':
                $seguimiento = Seguimientos::findOne($idSeguimiento);
                if (!$seguimiento) {
                    return ['ok' => false, 'mensaje' => 'No se encontró el registro de seguimiento indicado.'];
                }

                // Si en el select el value es id_documento, buscamos el documento para sacar su codigo real
                $idDocumentoSeleccionado = trim((string) $valor);
                $documento = null;
                if ($idDocumentoSeleccionado !== '') {
                    if (ctype_digit($idDocumentoSeleccionado)) {
                        $documento = (new \yii\db\Query())
                            ->select(['id_documento', 'codigo', 'fk_usuario'])
                            ->from('documentos')
                            ->where(['id_documento' => (int) $idDocumentoSeleccionado])
                            ->one();
                    } else {
                        // Por si en algún caso llega directamente el código textual
                        $documento = (new \yii\db\Query())
                            ->select(['id_documento', 'codigo', 'fk_usuario'])
                            ->from('documentos')
                            ->where(['codigo' => $idDocumentoSeleccionado])
                            ->one();
                    }
                }

                $fkDocumento = $documento ? (int) $documento['id_documento'] : null;
                $codigoCite = $documento ? (string) $documento['codigo'] : ($idDocumentoSeleccionado !== '' ? $idDocumentoSeleccionado : null);
                $idUsuarioActual = $documento ? (int) $documento['fk_usuario'] : null;

                $fechaActual = date('Y-m-d');
                $horaActual = date('H:i:s');
                $gestionActual = (int) date('Y');
                //$idUsuarioActual = Yii::$app->user->isGuest ? null : Yii::$app->user->identity->id_usuario;

                $sql = 'INSERT INTO hojas_ruta (
                                                    nur, codigo, nro, fecha, hora, proceso,
                                                    fecha_registro, hora_registro, fk_usuario, gestion,
                                                    activo, fk_documento, oficial
                                                ) VALUES (
                                                    :nur, :codigo, :nro, :fecha, :hora, :proceso,
                                                    :fecha_registro, :hora_registro, :fk_usuario, :gestion,
                                                    :activo, :fk_documento, :oficial
                                                )';

                $params = [
                    ':nur' => $seguimiento->codigo ?? null,
                    ':codigo' => $codigoCite,
                    ':nro' => $idSeguimiento ?? 0,
                    ':fecha' => $fechaActual,
                    ':hora' => $horaActual,
                    ':proceso' => 4 ?? null,
                    ':fecha_registro' => $fechaActual,
                    ':hora_registro' => $horaActual,
                    ':fk_usuario' => $idUsuarioActual,
                    ':gestion' => $gestionActual,
                    ':activo' => 1,
                    ':fk_documento' => $fkDocumento,
                    ':oficial' => 1,
                ];
                break;

            default:
                return ['ok' => false, 'mensaje' => 'Campo no permitido.'];
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            Yii::$app->db->createCommand($sql)->bindValues($params)->execute();

            // codigo para obtener el numero correlativo ***************************************************
            $anioActual = date('Y'); // o EXTRACT(YEAR FROM CURRENT_DATE) en SQL
            $tablaSoporte = \app\models\Soportetecnico::tableName();

            // Busca el número correlativo más alto del año actual (ej. de '2/2026' obtiene 2)
            $ultimoNumero = (int) Yii::$app->db->createCommand("
                    SELECT COALESCE(MAX(CAST(SPLIT_PART(correlativo, '/', 1) AS INTEGER)), 0)
                    FROM {$tablaSoporte}
                    WHERE correlativo ~ :regexAnio
                    ", [':regexAnio' => '^[0-9]+/' . $anioActual . '$',])->queryScalar();

            $siguienteNumero = $ultimoNumero + 1;
            // ************************************************************************************************

            $bitacora = new \app\models\Soportetecnico();
            $bitacora->attributes = $datosSoporte;
            //$bitacora->correlativo = '00002/2026';
            $bitacora->correlativo = $siguienteNumero . '/' . $anioActual;
            $bitacora->fk_historicousuario_admin = Yii::$app->user->identity->id_usuario;
            if (empty($bitacora->fecha_registro)) {
                $bitacora->fecha_registro = date('Y-m-d H:i:s');
            }
            // Si tienes histórico de usuario administrador en sesión o usuario actual:
            // $bitacora->fk_historicousuario_admin = ...;
            if (!isset($bitacora->activo)) {
                $bitacora->activo = 1;
            }

            if (!$bitacora->save()) {
                $transaction->rollBack();
                return [
                    'ok' => false,
                    'mensaje' => 'Error al guardar la bitácora: ' . json_encode($bitacora->errors),
                ];
            }

            $transaction->commit();
            return ['ok' => true, 'mensaje' => 'Campo actualizado y bitácora registrada.'];
        } catch (\Exception $e) {
            $transaction->rollBack();
            return ['ok' => false, 'mensaje' => 'Error al guardar: ' . $e->getMessage()];
        }

    }// end metod




} // end class
