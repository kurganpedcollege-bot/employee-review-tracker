<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class ReviewSearch extends Model
{
    public $from;
    public $to;
    public $employee;

    public function rules()
    {
        return [[['from', 'to'], 'date', 'format' => 'php:Y-m-d'], ['employee', 'string', 'max' => 120]];
    }

    public function search($params)
    {
        $query = Review::find()->alias('r')->joinWith(['employee e', 'reviewer rv']);
        $user = Yii::$app->user->identity;
        if ($user->role === User::ROLE_EMPLOYEE) {
            $query->andWhere(['r.user_id' => $user->id]);
        } elseif ($user->role === User::ROLE_MANAGER) {
            $query->andWhere(['e.manager_id' => $user->id]);
        }

        $provider = new ActiveDataProvider([
            'query' => $query->orderBy(['r.date' => SORT_DESC, 'r.id' => SORT_DESC]),
            'pagination' => ['pageSize' => 10],
        ]);
        $this->load($params);
        if (!$this->validate()) {
            $query->andWhere('0=1');
            return $provider;
        }
        if ($this->from) {
            $query->andWhere(['>=', 'r.date', $this->from]);
        }
        if ($this->to) {
            $query->andWhere(['<=', 'r.date', $this->to]);
        }
        if ($this->employee && $user->role !== User::ROLE_EMPLOYEE) {
            $query->andWhere(['like', 'e.name', trim($this->employee)]);
        }
        return $provider;
    }
}
