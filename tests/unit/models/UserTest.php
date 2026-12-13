<?php

namespace tests\unit\models;

use app\models\User;

class UserTest extends \Codeception\Test\Unit
{
    private function getSeedAdmin()
    {
        return User::find()->where(['email' => mb_strtolower(getenv('REVIEW_ADMIN_EMAIL'))])->one();
    }

    public function testFindIdentity()
    {
        $admin = $this->getSeedAdmin();
        verify($admin)->notEmpty();
        verify(User::findIdentity($admin->id)->email)->equals($admin->email);
        verify(User::findIdentity(-1))->empty();
    }

    public function testFindIdentityByAccessToken()
    {
        $admin = $this->getSeedAdmin();
        verify(User::findIdentityByAccessToken($admin->auth_key)->id)->equals($admin->id);
        verify(User::findIdentityByAccessToken('non-existing-token'))->empty();
    }

    public function testValidateUser()
    {
        $admin = $this->getSeedAdmin();
        verify($admin->validateAuthKey($admin->auth_key))->true();
        verify($admin->validateAuthKey('incorrect-key'))->false();
        verify($admin->validatePassword(getenv('REVIEW_ADMIN_PASSWORD')))->true();
        verify($admin->validatePassword('incorrect-password'))->false();
    }
}
