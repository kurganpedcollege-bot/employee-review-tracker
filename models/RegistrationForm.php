<?php

namespace app\models;

use Yii;
use yii\base\Model;

class RegistrationForm extends Model
{
    public $name;
    public $email;
    public $password;

    public function rules()
    {
        return [
            [['name', 'email', 'password'], 'required'],
            ['name', 'string', 'min' => 2, 'max' => 120],
            ['email', 'trim'],
            ['email', 'email'],
            ['email', 'string', 'max' => 190],
            ['email', 'unique', 'targetClass' => User::class, 'targetAttribute' => 'email', 'message' => 'Этот email уже зарегистрирован.'],
            ['password', 'string', 'min' => 10, 'max' => 72],
        ];
    }

    public function attributeLabels()
    {
        return ['name' => 'Имя и фамилия', 'email' => 'Рабочий email', 'password' => 'Пароль'];
    }

    public function register()
    {
        if (!$this->validate()) {
            return false;
        }
        $user = new User();
        $user->name = trim($this->name);
        $user->email = mb_strtolower(trim($this->email));
        $user->password_hash = Yii::$app->security->generatePasswordHash($this->password);
        $user->role = User::ROLE_EMPLOYEE;
        return $user->save(false) ? $user : false;
    }
}
