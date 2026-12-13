<?php

namespace tests\unit\models;

use app\models\LoginForm;

class LoginFormTest extends \Codeception\Test\Unit
{
    protected function _after()
    {
        \Yii::$app->user->logout();
    }

    public function testLoginNoUser()
    {
        $model = new LoginForm(['email' => 'not-existing@example.test', 'password' => 'unused-password']);
        verify($model->login())->false();
        verify(\Yii::$app->user->isGuest)->true();
    }

    public function testLoginWrongPassword()
    {
        $model = new LoginForm(['email' => getenv('REVIEW_ADMIN_EMAIL'), 'password' => 'wrong-password']);
        verify($model->login())->false();
        verify(\Yii::$app->user->isGuest)->true();
        verify($model->errors)->arrayHasKey('password');
    }

    public function testLoginCorrect()
    {
        $model = new LoginForm(['email' => getenv('REVIEW_ADMIN_EMAIL'), 'password' => getenv('REVIEW_ADMIN_PASSWORD')]);
        verify($model->login())->true();
        verify(\Yii::$app->user->isGuest)->false();
        verify($model->errors)->arrayHasNotKey('password');
    }
}
