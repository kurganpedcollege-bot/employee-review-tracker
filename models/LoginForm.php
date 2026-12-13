<?php

namespace app\models;

use Yii;
use yii\base\Model;

class LoginForm extends Model
{
    public $email;
    public $password;
    private $_user;

    public function rules()
    {
        return [
            [['email', 'password'], 'required'],
            ['email', 'email'],
            ['password', 'validatePassword'],
        ];
    }

    public function validatePassword($attribute)
    {
        if (!$this->hasErrors() && (!$this->getUser() || !$this->_user->validatePassword($this->password))) {
            $this->addError($attribute, 'Неверный email или пароль.');
        }
    }

    public function login()
    {
        return $this->validate() && Yii::$app->user->login($this->getUser());
    }

    public function getUser()
    {
        if ($this->_user === null) {
            $this->_user = User::find()->where(['email' => mb_strtolower(trim((string) $this->email))])->one();
        }
        return $this->_user;
    }
}
