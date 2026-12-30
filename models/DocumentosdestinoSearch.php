<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Documentosdestino;

/**
 * DocumentosdestinoSearch represents the model behind the search form of `app\models\Documentosdestino`.
 */
class DocumentosdestinoSearch extends Documentosdestino
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_documentosdestino', 'fk_documento', 'fk_historicousuario', 'activo'], 'integer'],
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
        $query = Documentosdestino::find();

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
            'id_documentosdestino' => $this->id_documentosdestino,
            'fk_documento' => $this->fk_documento,
            'fk_historicousuario' => $this->fk_historicousuario,
            'activo' => $this->activo,
        ]);

        return $dataProvider;
    }
}
