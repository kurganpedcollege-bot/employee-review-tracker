<?php

use app\models\Review;
use app\models\User;

class ReviewCest
{
    public function adminCanCreateEditAndDeleteAReview(\FunctionalTester $I)
    {
        $suffix = bin2hex(random_bytes(6));
        $employeeName = 'Review test ' . $suffix;
        $employeeId = $I->haveRecord(User::class, [
            'name' => $employeeName,
            'email' => 'review-' . $suffix . '@example.test',
            'password_hash' => Yii::$app->security->generatePasswordHash('long-test-password'),
            'role' => User::ROLE_EMPLOYEE,
        ]);

        $I->amOnRoute('site/login');
        $I->submitForm('#login-form', [
            'LoginForm[email]' => getenv('REVIEW_ADMIN_EMAIL'),
            'LoginForm[password]' => getenv('REVIEW_ADMIN_PASSWORD'),
        ]);
        $I->amOnRoute('site/create');
        $I->submitForm('#review-form', [
            'Review[user_id]' => $employeeId,
            'Review[date]' => date('Y-m-d'),
            'Review[soft_skills_score]' => 4,
            'Review[hard_skills_score]' => 5,
            'Review[comment]' => 'Первоначальная обратная связь',
        ]);
        $I->see('Оценка сохранена.');
        $I->see($employeeName);

        $review = $I->grabRecord(Review::class, ['user_id' => $employeeId]);
        $I->amOnRoute('site/update', ['id' => $review->id]);
        $I->submitForm('#review-form', [
            'Review[user_id]' => $employeeId,
            'Review[date]' => date('Y-m-d'),
            'Review[soft_skills_score]' => 3,
            'Review[hard_skills_score]' => 5,
            'Review[comment]' => 'Обновлённая обратная связь',
        ]);
        $I->see('Изменения сохранены.');
        $I->seeRecord(Review::class, ['id' => $review->id, 'soft_skills_score' => 3, 'comment' => 'Обновлённая обратная связь']);

        $I->amOnRoute('site/index');
        $I->submitForm('form[data-confirm]', []);
        $I->see('Оценка удалена.');
        $I->dontSeeRecord(Review::class, ['id' => $review->id]);
    }
}
