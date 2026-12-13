<?php

namespace app\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/** @property int $id @property int $user_id @property int $reviewer_id @property string $date @property int $soft_skills_score @property int $hard_skills_score @property string|null $comment @property int $created_at @property int $updated_at */
class Review extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%reviews}}';
    }

    public function behaviors()
    {
        return ['timestamp' => ['class' => TimestampBehavior::class]];
    }

    public function rules()
    {
        return [
            [['user_id', 'reviewer_id', 'date', 'soft_skills_score', 'hard_skills_score'], 'required'],
            [['user_id', 'reviewer_id'], 'integer'],
            [['soft_skills_score', 'hard_skills_score'], 'integer', 'min' => 1, 'max' => 5],
            ['date', 'date', 'format' => 'php:Y-m-d'],
            ['comment', 'string', 'max' => 2000],
        ];
    }

    public function getEmployee()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getReviewer()
    {
        return $this->hasOne(User::class, ['id' => 'reviewer_id']);
    }

    public function getAverageScore()
    {
        return ($this->soft_skills_score + $this->hard_skills_score) / 2;
    }

    public function getIsEditable()
    {
        $days = max(0, (int) \Yii::$app->params['reviewEditDays']);
        return $this->isNewRecord || !$this->created_at || time() <= $this->created_at + $days * 86400;
    }
}
