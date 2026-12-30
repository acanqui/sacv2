<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\Seguimientos;
use app\models\Areas;
//use yii\helpers\Json;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                    [
                        'actions' => ['logout', 'index', 'verificar-nuevos'], // <-- Agrégalo aquí
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    /*public function actionIndex()
    {
        return $this->render('index');
    }*/
    
    public function actionIndex()
    {
        //return $this->render('index');
        if(Yii::$app->user->identity){
            
            if(Yii::$app->user->identity->password=="0dd3e512642c97ca3f747f9a76e374fbda73f9292823c0313be9d78add7cdd8f72235af0c553dd26797e78e1854edee0ae002f8aba074b066dfce1af114e32f8"){
                return $this->redirect(['usuarios/cambiarcontrasena', 'id_usuario'=>Yii::$app->user->identity->id_usuario]);
           
                
                //return $this->redirect(\yii\helpers\Url::toRoute(['updatepassword/createpassword, id_usuario'=>Yii::$app->user->identity->id_usuario], true));
                //return $this->render('index');
            }else{
                
                if(Yii::$app->user->identity->fk_nivel==5){
                    return $this->redirect(['hojasruta/adminventanilla']);
                }else{
                    
                    if((date('Y-m-d')>Seguimientos::getFechaBloqueo()) && Seguimientos::countTotalQueDebenLlegar()>0)
                    {
                        
                        if(Yii::$app->user->identity->usuario=='dge' || Yii::$app->user->identity->usuario=='sistemass' || Yii::$app->user->identity->usuario=='administrativa' || Yii::$app->user->identity->usuario=='financiera'  || Yii::$app->user->identity->usuario=='operativa' || Yii::$app->user->identity->usuario=='contabilidad' || Yii::$app->user->identity->usuario == 'juridica'){ //añadido juridica
                            
                            return $this->render('index');
                        }
                        else{
                            return $this->redirect(['seguimientos/adminbloqueo']);
                        }
                        
                    }
                    else{
                            // codigo parea bloquear en caso de que no se reciban documentos
                            $fecha=Seguimientos::restarDiasfecha(date('Y-m-d'),2);
                            $total=Seguimientos::bloqueonorecibidos($fecha);
                            if($total>0 && Yii::$app->user->identity->usuario=='juridicas'){

                                return $this->redirect(['seguimientos/adminbloqueonorecibidos']);
                            }
                            else{
                                return $this->render('index');
                            }
                    }
                    
                    
                    //return $this->render('index');
                    
                }
                
                
            }
            
    
        } // fin if
        else{
           // echo "hola";
    
           return $this->redirect(['login']);
        }
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }
    
    public function actionMenudocumentos()
    {
        return $this->render('menudocumentos');
    }
    
    public function actionMenucites()
    {
        return $this->render('menucites');
    }
    
    public function actionMenubusqueda()
    {
        return $this->render('menubusqueda');
    }
    
    public function actionBusquedageneral($palabra="NULL")
    {
        //return $this->render('busquedageneral');
        $palabra=trim($palabra);

        return $this->render('busquedageneral',array(
			'palabra'=>$palabra,
	    ));
    }

    public function actionBusquedasintesis($palabra="NULL",$gestion="NULL")
    {
        //return $this->render('busquedageneral');
        $palabra=trim($palabra);
        $gestion=trim($gestion);

        return $this->render('busquedasintesis',array(

            'palabra'=>$palabra,
            'gestion'=>$gestion,

        ));
    }

    public function actionBusquedanameremitente($palabra="NULL",$gestion="NULL")
    {
        //return $this->render('busquedageneral');
        $palabra=trim($palabra);
        $gestion=trim($gestion);

        return $this->render('busquedanameremitente',array(

            'palabra'=>$palabra,
            'gestion'=>$gestion,

        ));
    }

    public function actionBusquedainstitucionremitente($palabra="NULL",$gestion="NULL")
    {
        //return $this->render('busquedageneral');
        $palabra=trim($palabra);
        $gestion=trim($gestion);

        return $this->render('busquedainstitucionremitente',array(

            'palabra'=>$palabra,
            'gestion'=>$gestion,

        ));
    }

    public function actionBusquedacite($palabra="NULL",$gestion="NULL")
    {
        //return $this->render('busquedageneral');
        $palabra=trim($palabra);
        $gestion=trim($gestion);

        return $this->render('busquedacite',array(

            'palabra'=>$palabra,
            'gestion'=>$gestion,

        ));
    }

    public function actionBusquedareferencia($palabra="NULL",$gestion="NULL")
    {
        //return $this->render('busquedageneral');
        $palabra=trim($palabra);
        $gestion=trim($gestion);

        return $this->render('busquedareferencia',array(

            'palabra'=>$palabra,
            'gestion'=>$gestion,

        ));
    }




    
    public function actionMenuadministrador()
    {
        return $this->render('menuadministrador');
    }
    
    public function actionMenuopciones()
    {
        return $this->render('menuopciones');
    }
    
    public function actionIndexajax()
    {
        return $this->renderAjax('_index');
    }

    public function actionMenudocumentosarchivo($id)
    {
        
        $model = Areas::findOne($id);
        return $this->render('menudocumentosarchivo',['model'=>$model,]);
    }










    public function enviarCorreo($destinatario, $asunto, $cuerpoHtml)
    {
        try {
            $enviado = Yii::$app->mailer->compose()
                ->setFrom(['sac@eecgnv.gob.bo' => 'Sistema S.A.C.'])
                ->setTo($destinatario)
                ->setSubject($asunto)
                ->setHtmlBody($cuerpoHtml)
            // ->attach('/ruta/al/archivo/cite_adjunto.pdf') // Opcional: si quieres adjuntar algún CITE o documento
            ->send();

            return $enviado;
        } catch (\Exception $e) {
            // Opcional: puedes registrar el error en los logs de Yii

            /*Yii::error("Error al enviar correo a {$destinatario}: " . $e->getMessage(), __METHOD__);
            return false;*/
            // ¡Esto mostrará el error exacto en pantalla para depurar!
            throw new \yii\web\ServerErrorHttpException("Error detallado SMTP: " . $e->getMessage());

        }
    }

    /**
     * Ejemplo de acción para probar el envío (ej. Notificar ticket de soporte o CITE)
     */
    public function actionProbarEnvio()
    {
        $emailDestino = "acanqui@eecgnv.gob.bo";
        $asunto = "Notificación S.A.C. - Su solicitud ha sido registrada";

        $mensajeHtml = "
            <h3>Estimado usuario,</h3>
            <p>Le informamos que su solicitud en el Sistema de Correspondencia (S.A.C.) ha sido procesada exitosamente.</p>
            <p>Atentamente,<br><strong>Área de Gestión Documental</strong></p>
        ";

        $resultado = $this->enviarCorreo($emailDestino, $asunto, $mensajeHtml);

        if ($resultado) {
            Yii::$app->session->setFlash('success', '¡El correo fue enviado correctamente!');
        } else {
            Yii::$app->session->setFlash('error', 'No se pudo enviar el correo electrónico.');
        }

        return $this->redirect(['index']);
    }



    /** CODIGO PARA ENVIAR NOTIFICACIONES POR WHATSAPP **/
    public static function enviarNotificacionWhatsapp($celular, $mensaje)
    {
        // Limpia espacios, guiones o signos '+' y agrega 591 si son 8 dígitos
        $numero = preg_replace('/[^0-9]/', '', $celular);
        if (strlen($numero) === 8) {
            $numero = '591' . $numero;
        }

        $url = 'http://localhost:3005/api/sendText';
        $apiKey = '0b67d2af542849b29d4660bd7a0340a7';

        $payload = [
            'chatId'  => $numero . '@c.us',
            'text'    => $mensaje,
            'session' => 'default',
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'X-Api-Key: ' . $apiKey,
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5); // Evita retrasos si Docker está apagado

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return ($httpCode === 200 || $httpCode === 201);
    }


    // NOTIFICACIONES NATIVAS
    public function actionVerificarNuevos()
    {
        \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        // 1. Evitar errores si la sesión expiró
        if (\Yii::$app->user->isGuest) {
            return ['status' => 'guest', 'notificaciones' => []];
        }

        //$userId = \Yii::$app->user->id_usuario;
        $userId = \Yii::$app->user->identity->id_usuario;
        $ultimoId = (int) \Yii::$app->request->get('ultimo_id', 0);

        // Obtenemos el contador exacto de la Bandeja de Entrada
        $totalBandeja = (int) \app\models\Seguimientos::totalquedebenllegar($userId);

        // 2. Primera carga: sincroniza el último ID actual sin disparar alertas viejas
        if ($ultimoId === 0) {
            $maxId = \app\models\Seguimientos::find()
                ->where([
                    'derivado_a' => $userId,
                    'confirmado' => 1,
                    'activo' => 1,
                    'fk_estado' => 3,
                ])
                ->max('id_seguimiento');

            return [
                'status' => 'init',
                'ultimo_id' => (int) ($maxId ?? 0),
                'total_bandeja' => $totalBandeja,
                'notificaciones' => [],
            ];
        }

        // 3. Consulta los trámites nuevos posteriores al último ID notificado
        $nuevos = \app\models\Seguimientos::find()
            ->where(['derivado_a' => $userId])
            ->andWhere(['>', 'id_seguimiento', $ultimoId])
            ->andWhere(['confirmado' => 1, 'activo' => 1,  'fk_estado' => 3])
            ->orderBy(['id_seguimiento' => SORT_ASC])
            ->all();

        $resultado = [];
        foreach ($nuevos as $item) {
            // Si tienes relación con el usuario que deriva (ej: $item->usuarioOrigen->nombre), úsala aquí
            $remitente = $item->derivado_por ?? 'Derivación';
            $proveido = !empty($item->proveido) ? $item->proveido : 'Sin proveído';

            $resultado[] = [
                'id' => (int) $item->id_seguimiento,
                'titulo' => 'Nueva derivación - SAC (' . $item->codigo . ')',
                'mensaje' => "Se le ha derivado la hoja de ruta " . $item->codigo . ".\nProveído: " . $proveido,
                'url' => \yii\helpers\Url::to(['seguimientos/ver', 'id' => $item->id_seguimiento], true),
            ];
        }

        return [
            'status' => 'ok',
            'total_bandeja' => $totalBandeja,
            'notificaciones' => $resultado,
        ];
    }


    
 
    /*   public function actionDocumentosdata() {
        //$html = $this->renderPartial('menudocumentos');
        //return Json::encode($html);
        

        //, ['gestion'=>$gestion ]
        Yii::$app->response->format = Response::FORMAT_JSON;
        return array(
            $this->renderPartial(
                       'documentos'
                )
            );
    } */
}
