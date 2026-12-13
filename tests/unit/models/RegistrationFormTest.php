<?php

namespace tests\unit\models;

use app\models\RegistrationForm;
use app\models\User;

class RegistrationFormTest extends \Codeception\Test\Unit
{
    public function testPublicRegistrationAlwaysCreatesAnEmployee()
    {
        $email = 'registration-' . bin2hex(random_bytes(6)) . '@example.test';
        $form = new RegistrationForm();
        $form->load([
            'RegistrationForm' => [
                'name' => 'Тестовый сотрудник',
                'email' => $email,
                'password' => 'long-test-password',
                'role' => User::ROLE_ADMIN,
            ],
        ]);

        $user = $form->register();
        verify($user)->notEmpty();
        verify($user->role)->equals(User::ROLE_EMPLOYEE);
        verify($user->validatePassword('long-test-password'))->true();
        $user->delete();
    }

    public function testRegistrationRequiresAValidEmailAndLongPassword()
    {
        $form = new RegistrationForm([
            'name' => 'Тестовый сотрудник',
            'email' => 'not-an-email',
            'password' => 'short',
        ]);

        verify($form->register())->false();
        verify($form->errors)->arrayHasKey('email');
        verify($form->errors)->arrayHasKey('password');
    }
}
