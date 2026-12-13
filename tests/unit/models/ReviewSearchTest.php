<?php

namespace tests\unit\models;

use app\models\Review;
use app\models\ReviewSearch;
use app\models\User;

class ReviewSearchTest extends \Codeception\Test\Unit
{
    public function testEmployeesAndManagersOnlySeeReviewsInTheirScope()
    {
        $suffix = bin2hex(random_bytes(6));
        $admin = User::find()->where(['email' => mb_strtolower(getenv('REVIEW_ADMIN_EMAIL'))])->one();
        $manager = $this->createUser('manager-' . $suffix . '@example.test', User::ROLE_MANAGER, 'Manager ' . $suffix);
        $inTeam = $this->createUser('team-' . $suffix . '@example.test', User::ROLE_EMPLOYEE, 'Team member ' . $suffix, $manager->id);
        $outsideTeam = $this->createUser('outside-' . $suffix . '@example.test', User::ROLE_EMPLOYEE, 'Outside member ' . $suffix);
        $inTeamReview = $this->createReview($inTeam->id, $admin->id);
        $outsideReview = $this->createReview($outsideTeam->id, $admin->id);

        try {
            \Yii::$app->user->login($manager);
            verify((new ReviewSearch())->search([])->getTotalCount())->equals(1);

            \Yii::$app->user->login($inTeam);
            verify((new ReviewSearch())->search([])->getTotalCount())->equals(1);

            \Yii::$app->user->login($outsideTeam);
            verify((new ReviewSearch())->search([])->getTotalCount())->equals(1);

            \Yii::$app->user->login($admin);
            verify((new ReviewSearch())->search([])->getTotalCount() >= 2)->true();

            $dateSearch = (new ReviewSearch())->search(['ReviewSearch' => ['from' => '2000-01-01', 'to' => '2000-01-02']]);
            verify($dateSearch->getTotalCount())->equals(0);
        } finally {
            \Yii::$app->user->logout();
            Review::deleteAll(['id' => [$inTeamReview->id, $outsideReview->id]]);
            User::deleteAll(['id' => [$manager->id, $inTeam->id, $outsideTeam->id]]);
        }
    }

    private function createUser($email, $role, $name, $managerId = null)
    {
        $user = new User([
            'name' => $name,
            'email' => $email,
            'password_hash' => \Yii::$app->security->generatePasswordHash('long-test-password'),
            'role' => $role,
            'manager_id' => $managerId,
        ]);
        $user->save(false);
        return $user;
    }

    private function createReview($employeeId, $reviewerId)
    {
        $review = new Review([
            'user_id' => $employeeId,
            'reviewer_id' => $reviewerId,
            'date' => date('Y-m-d'),
            'soft_skills_score' => 4,
            'hard_skills_score' => 3,
            'comment' => 'Scoped review',
        ]);
        $review->save(false);
        return $review;
    }
}
