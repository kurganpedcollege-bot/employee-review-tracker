<?php

namespace app\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\web\IdentityInterface;

/** @property int $id @property string $name @property string $email @property string $password_hash @property string $role @property string $auth_key @property int|null $manager_id */
class User extends ActiveRecord implements IdentityInterface
{
    public const ROLE_EMPLOYEE = 'employee';
    public const ROLE_MANAGER = 'manager';
    public const ROLE_ADMIN = 'admin';

    public static function tableName()
    {
        return '{{%users}}';
    }

    public function behaviors()
    {
        return ['timestamp' => ['class' => TimestampBehavior::class]];
    }

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['auth_key' => $token]);
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey)
    {
        return hash_equals((string) $this->auth_key, (string) $authKey);
    }

    public function validatePassword($password)
    {
        return password_verify($password, $this->password_hash);
    }

    public function beforeSave($insert)
    {
        if ($insert && empty($this->auth_key)) {
            $this->auth_key = \Yii::$app->security->generateRandomString(64);
        }
        return parent::beforeSave($insert);
    }

    public function getReviews()
    {
        return $this->hasMany(Review::class, ['user_id' => 'id']);
    }

    public function getManager()
    {
        return $this->hasOne(self::class, ['id' => 'manager_id']);
    }

    public function getRoleLabel()
    {
        return [
            self::ROLE_EMPLOYEE => 'Сотрудник',
            self::ROLE_MANAGER => 'Руководитель',
            self::ROLE_ADMIN => 'Администратор',
        ][$this->role] ?? 'Сотрудник';
    }
}
