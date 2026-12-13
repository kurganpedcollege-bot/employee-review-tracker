<?php

class LoginFormCest
{
    public function openLoginPage(\FunctionalTester $I)
    {
        $I->amOnRoute('site/login');
        $I->see('С возвращением', 'h2');
        $I->seeElement('input[name="LoginForm[email]"]');
        $I->seeElement('input[name="LoginForm[password]"]');
    }

    public function loginWithEmptyCredentials(\FunctionalTester $I)
    {
        $I->amOnRoute('site/login');
        $I->submitForm('#login-form', []);
        $I->see('Email cannot be blank.');
        $I->see('Password cannot be blank.');
    }

    public function loginWithWrongCredentials(\FunctionalTester $I)
    {
        $I->amOnRoute('site/login');
        $I->submitForm('#login-form', [
            'LoginForm[email]' => getenv('REVIEW_ADMIN_EMAIL'),
            'LoginForm[password]' => 'incorrect-password',
        ]);
        $I->see('Неверный email или пароль.');
    }

    public function loginSuccessfully(\FunctionalTester $I)
    {
        $I->amOnRoute('site/login');
        $I->submitForm('#login-form', [
            'LoginForm[email]' => getenv('REVIEW_ADMIN_EMAIL'),
            'LoginForm[password]' => getenv('REVIEW_ADMIN_PASSWORD'),
        ]);
        $I->see('Обратная связь');
        $I->see('Команда');
        $I->dontSeeElement('#login-form');
    }

    public function guestsAreRedirectedToLogin(\FunctionalTester $I)
    {
        $I->amOnRoute('site/index');
        $I->see('С возвращением', 'h2');
    }
}
