<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "historicousuarios".
 *
 * @property int $id_historicousuario
 * @property int $fk_usuario Identificador único del usuario (FK) campo obtenido de la tabla usuarios
 * @property int $fk_cargo Identificador único del cargo (FK), el campo asignado de la tabla cargo
 * @property string $fecha_inicio Fecha de inicio y asignacion del cargo
 * @property string|null $fecha_fin Fecha de finalizacion del cargo, este valor puede quedar nulo mientras el cargo este vigente, cuando conluya el cargo se llena esta fecha y se cambia el valor de activo = 0
 * @property int $archivo
 * @property int $enviar_email
 * @property int $enviar_whatsapp
 * @property int $punto_ingreso
 * @property string|null $descripcion
 * @property int $fk_usuario_registro
 * @property string|null $fecha_registro
 * @property int $activo
 *
 * @property Usuarios $fkUsuario
 * @property Usuarios $fkUsuarioRegistro
 */
class Historicousuarios extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'historicousuarios';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fk_usuario', 'fk_cargo', 'fecha_inicio', 'fk_usuario_registro'], 'required'],
            [['fk_usuario', 'fk_cargo', 'archivo', 'enviar_email', 'enviar_whatsapp', 'punto_ingreso', 'fk_usuario_registro', 'activo'], 'default', 'value' => null],
            [['fk_usuario', 'fk_cargo', 'archivo', 'enviar_email', 'enviar_whatsapp', 'punto_ingreso', 'fk_usuario_registro', 'activo'], 'integer'],
            [['fecha_inicio', 'fecha_fin', 'fecha_registro'], 'safe'],
            [['descripcion'], 'string'],
            [['fk_usuario'], 'exist', 'skipOnError' => true, 'targetClass' => Usuarios::className(), 'targetAttribute' => ['fk_usuario' => 'id_usuario']],
            [['fk_usuario_registro'], 'exist', 'skipOnError' => true, 'targetClass' => Usuarios::className(), 'targetAttribute' => ['fk_usuario_registro' => 'id_usuario']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_historicousuario' => 'Id Historicousuario',
            'fk_usuario' => 'Usuario',
            'fk_cargo' => 'Cargo',
            'fecha_inicio' => 'Fecha Inicio',
            'fecha_fin' => 'Fecha Fin',
            'archivo' => 'Archivo de Hojas de Ruta',
            'enviar_email' => 'Notificar por Correo',
            'enviar_whatsapp' => 'Notificar por Whatsapp',
            'punto_ingreso' => 'Punto Ingreso (revisión CITES anulados)',
            'descripcion' => 'Descripcion',
            'fk_usuario_registro' => 'Fk Usuario Registro',
            'fecha_registro' => 'Fecha Registro',
            'activo' => 'Estado Registro',
        ];
    }

    /**
     * Gets query for [[FkUsuario]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFkUsuario()
    {
        return $this->hasOne(Usuarios::className(), ['id_usuario' => 'fk_usuario']);
    }

    /**
     * Gets query for [[FkUsuarioRegistro]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFkUsuarioRegistro()
    {
        return $this->hasOne(Usuarios::className(), ['id_usuario' => 'fk_usuario_registro']);
    }
}
