<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "cargos".
 *
 * @property int $id_cargo Identificador único del cargo (PK)
 * @property string $nombre_cargo Denominación oficial del puesto o cargo
 * @property string|null $descripcion
 * @property int $cargo_asignado 0 -> cargo no está asignado, 1 -> cargo se encuentra asignado
 * @property int $fk_area ID del área o unidad organizacional a la que pertenece el cargo
 * @property int $fk_usuario ID de usuario que realizó el registro del cargo
 * @property string|null $fecha_creacion
 * @property int $activo
 *
 * @property Areas $fkArea
 * @property Usuarios $fkUsuario
 */
class Cargos extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cargos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre_cargo', 'fk_area', 'fk_usuario'], 'required'],
            [['descripcion'], 'string'],
            [['cargo_asignado', 'fk_area', 'fk_usuario', 'activo'], 'default', 'value' => null],
            [['cargo_asignado', 'fk_area', 'fk_usuario', 'activo'], 'integer'],
            [['fecha_creacion'], 'safe'],
            [['nombre_cargo'], 'string', 'max' => 150],
            [['nombre_cargo'], 'unique'],
            [['fk_area'], 'exist', 'skipOnError' => true, 'targetClass' => Areas::className(), 'targetAttribute' => ['fk_area' => 'id_area']],
            [['fk_usuario'], 'exist', 'skipOnError' => true, 'targetClass' => Usuarios::className(), 'targetAttribute' => ['fk_usuario' => 'id_usuario']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_cargo' => 'Id Cargo',
            'nombre_cargo' => 'Nombre Cargo',
            'descripcion' => 'Descripción Cargo',
            'cargo_asignado' => 'Cargo Asignado',
            'fk_area' => 'Area/Unidad Organizacional',
            'fk_usuario' => 'Fk Usuario',
            'fecha_creacion' => 'Fecha Registro',
            'activo' => 'Estado Registro',
        ];
    }

    /**
     * Gets query for [[FkArea]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFkArea()
    {
        return $this->hasOne(Areas::className(), ['id_area' => 'fk_area']);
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
}
