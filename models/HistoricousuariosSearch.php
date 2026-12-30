<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Historicousuarios;

/**
 * HistoricousuariosSearch represents the model behind the search form of `app\models\Historicousuarios`.
 */
class HistoricousuariosSearch extends Historicousuarios
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_historicousuario', 'fk_usuario', 'fk_cargo', 'archivo', 'enviar_email', 'enviar_whatsapp', 'punto_ingreso', 'fk_usuario_registro', 'activo'], 'integer'],
            [['fecha_inicio', 'fecha_fin', 'descripcion', 'fecha_registro'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = Historicousuarios::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id_historicousuario' => $this->id_historicousuario,
            'fk_usuario' => $this->fk_usuario,
            'fk_cargo' => $this->fk_cargo,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_fin' => $this->fecha_fin,
            'archivo' => $this->archivo,
            'enviar_email' => $this->enviar_email,
            'enviar_whatsapp' => $this->enviar_whatsapp,
            'punto_ingreso' => $this->punto_ingreso,
            'fk_usuario_registro' => $this->fk_usuario_registro,
            'fecha_registro' => $this->fecha_registro,
            'activo' => $this->activo,
        ]);

        $query->andFilterWhere(['ilike', 'descripcion', $this->descripcion]);

        return $dataProvider;
    }
}
