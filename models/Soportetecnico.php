<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "soportetecnico".
 *
 * @property int $id_soportetecnico
 * @property string $correlativo
 * @property int $fk_historicousuario_solicitante Usuario (en su cargo activo) que genera la solicitud de soporte
 * @property string $medio_solicitud CORREO, NOTA INTERNA, LLAMADA
 * @property string $descripcion_solicitud
 * @property string $fecha_registro
 * @property int|null $fk_historicousuario_admin Administrador del sistema que atiende y resuelve el ticket (NULL mientras esté pendiente)
 * @property int $activo
 */
class Soportetecnico extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'soportetecnico';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['correlativo', 'fk_historicousuario_solicitante', 'medio_solicitud', 'descripcion_solicitud'], 'required'],
            [['fk_historicousuario_solicitante', 'fk_historicousuario_admin', 'activo'], 'default', 'value' => null],
            [['fk_historicousuario_solicitante', 'fk_historicousuario_admin', 'activo'], 'integer'],
            [['descripcion_solicitud'], 'string'],
            [['fecha_registro'], 'safe'],
            [['correlativo'], 'string', 'max' => 30],
            [['medio_solicitud'], 'string', 'max' => 100],
            [['correlativo'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_soportetecnico' => 'Id Soportetecnico',
            'correlativo' => 'Correlativo',
            'fk_historicousuario_solicitante' => 'Fk Historicousuario Solicitante',
            'medio_solicitud' => 'Medio Solicitud',
            'descripcion_solicitud' => 'Descripcion Solicitud',
            'fecha_registro' => 'Fecha Registro',
            'fk_historicousuario_admin' => 'Fk Historicousuario Admin',
            'activo' => 'Activo',
        ];
    }
}
