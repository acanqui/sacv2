<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Soportetecnico;

/**
 * SoportetecnicoSearch represents the model behind the search form of `app\models\Soportetecnico`.
 */
class SoportetecnicoSearch extends Soportetecnico
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_soportetecnico', 'fk_historicousuario_solicitante', 'fk_historicousuario_admin', 'activo'], 'integer'],
            [['correlativo', 'medio_solicitud', 'descripcion_solicitud', 'fecha_registro'], 'safe'],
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
        $query = Soportetecnico::find();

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
            'id_soportetecnico' => $this->id_soportetecnico,
            'fk_historicousuario_solicitante' => $this->fk_historicousuario_solicitante,
            'fecha_registro' => $this->fecha_registro,
            'fk_historicousuario_admin' => $this->fk_historicousuario_admin,
            'activo' => $this->activo,
        ]);

        $query->andFilterWhere(['ilike', 'correlativo', $this->correlativo])
            ->andFilterWhere(['ilike', 'medio_solicitud', $this->medio_solicitud])
            ->andFilterWhere(['ilike', 'descripcion_solicitud', $this->descripcion_solicitud]);

        return $dataProvider;
    }
}
