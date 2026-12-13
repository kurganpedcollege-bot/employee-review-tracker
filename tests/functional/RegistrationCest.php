<?php

class RegistrationCest
{
    public function registrationDoesNotOfferRoleSelection(\FunctionalTester $I)
    {
        $I->amOnRoute('site/register');
        $I->see('Создайте аккаунт сотрудника', 'p');
        $I->seeElement('input[name="RegistrationForm[name]"]');
        $I->seeElement('input[name="RegistrationForm[email]"]');
        $I->dontSeeElement('#registrationform-role');
        $I->dontSeeElement('#registrationform-invitecode');
    }

    public function publicRegistrationCreatesAnEmployee(\FunctionalTester $I)
    {
        $I->amOnRoute('site/register');
        $email = 'public-' . bin2hex(random_bytes(6)) . '@example.test';
        $I->submitForm('#register-form', [
            'RegistrationForm[name]' => 'Новый сотрудник',
            'RegistrationForm[email]' => $email,
            'RegistrationForm[password]' => 'long-test-password',
        ]);
        $I->see('Ваш путь', 'h1');
        $I->see('Сотрудник');
    }
}
