<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "documentosdestino".
 *
 * @property int $id_documentosdestino
 * @property int $fk_documento Identificador único del documento (FK) obtenido de la tabla documentos
 * @property int $fk_historicousuario Identificador único del histórico (FK) obtenido de la tabla historicousuarios
 * @property int $activo
 *
 * @property Documentos $fkDocumento
 */
class Documentosdestino extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'documentosdestino';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fk_documento', 'fk_historicousuario'], 'required'],
            [['fk_documento', 'fk_historicousuario', 'activo'], 'default', 'value' => null],
            [['fk_documento', 'fk_historicousuario', 'activo'], 'integer'],
            [['fk_documento'], 'exist', 'skipOnError' => true, 'targetClass' => Documentos::className(), 'targetAttribute' => ['fk_documento' => 'id_documento']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_documentosdestino' => 'Id Documentosdestino',
            'fk_documento' => 'Fk Documento',
            'fk_historicousuario' => 'Fk Historicousuario',
            'activo' => 'Activo',
        ];
    }

    /**
     * Gets query for [[FkDocumento]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFkDocumento()
    {
        return $this->hasOne(Documentos::className(), ['id_documento' => 'fk_documento']);
    }
}
