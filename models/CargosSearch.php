<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Cargos;

/**
 * CargosSearch represents the model behind the search form of `app\models\Cargos`.
 */
class CargosSearch extends Cargos
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_cargo', 'cargo_asignado', 'fk_area', 'fk_usuario', 'activo'], 'integer'],
            [['nombre_cargo', 'descripcion', 'fecha_creacion'], 'safe'],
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
        $query = Cargos::find();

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
            'id_cargo' => $this->id_cargo,
            'cargo_asignado' => $this->cargo_asignado,
            'fk_area' => $this->fk_area,
            'fk_usuario' => $this->fk_usuario,
            'fecha_creacion' => $this->fecha_creacion,
            'activo' => $this->activo,
        ]);

        $query->andFilterWhere(['ilike', 'nombre_cargo', $this->nombre_cargo])
            ->andFilterWhere(['ilike', 'descripcion', $this->descripcion]);

        return $dataProvider;
    }
}
