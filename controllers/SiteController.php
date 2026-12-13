<?php

namespace app\controllers;

use Yii;
use app\models\LoginForm;
use app\models\RegistrationForm;
use app\models\Review;
use app\models\ReviewSearch;
use app\models\User;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class SiteController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['actions' => ['login', 'register', 'error'], 'allow' => true, 'roles' => ['?']],
                    ['allow' => true, 'roles' => ['@']],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['logout' => ['post'], 'delete' => ['post']],
            ],
        ];
    }

    public function actions()
    {
        return [
            'error' => ['class' => 'yii\\web\\ErrorAction'],
            'captcha' => [
                'class' => 'yii\\captcha\\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new ReviewSearch();
        $provider = $searchModel->search(Yii::$app->request->queryParams);
        $user = Yii::$app->user->identity;
        $canReview = in_array($user->role, [User::ROLE_MANAGER, User::ROLE_ADMIN], true);
        return $this->render('index', [
            'searchModel' => $searchModel,
            'provider' => $provider,
            'canReview' => $canReview,
            'reviewCount' => $provider->getTotalCount(),
            'employeeCount' => $canReview ? $this->getVisibleEmployeesQuery()->count() : null,
        ]);
    }

    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }
        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }
        $model->password = '';
        return $this->render('login', ['model' => $model]);
    }

    public function actionRegister()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }
        $model = new RegistrationForm();
        if ($model->load(Yii::$app->request->post()) && ($user = $model->register())) {
            Yii::$app->user->login($user);
            Yii::$app->session->setFlash('success', 'Аккаунт сотрудника создан. Добро пожаловать!');
            return $this->goHome();
        }
        $model->password = '';
        return $this->render('register', ['model' => $model]);
    }

    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->goHome();
    }

    public function actionCreate()
    {
        $this->requireReviewer();
        $review = new Review(['date' => date('Y-m-d')]);
        if ($review->load(Yii::$app->request->post())) {
            $employee = $this->getVisibleEmployeesQuery()->andWhere(['id' => $review->user_id])->one();
            if (!$employee) {
                throw new NotFoundHttpException('Сотрудник не найден.');
            }
            $review->reviewer_id = Yii::$app->user->id;
            if ($review->save()) {
                Yii::$app->session->setFlash('success', 'Оценка сохранена.');
                return $this->redirect(['index']);
            }
        }
        return $this->render('review-form', ['model' => $review, 'employees' => $this->getVisibleEmployeesQuery()->orderBy('name')->all()]);
    }

    public function actionUpdate($id)
    {
        $this->requireReviewer();
        $review = $this->findVisibleReview($id);
        if (!$review->isEditable) {
            Yii::$app->session->setFlash('warning', 'Срок редактирования этой оценки истёк.');
            return $this->redirect(['index']);
        }
        if ($review->load(Yii::$app->request->post())) {
            $employee = $this->getVisibleEmployeesQuery()->andWhere(['id' => $review->user_id])->one();
            if (!$employee) {
                throw new NotFoundHttpException('Сотрудник не найден.');
            }
            $review->reviewer_id = Yii::$app->user->id;
            if ($review->save()) {
                Yii::$app->session->setFlash('success', 'Изменения сохранены.');
                return $this->redirect(['index']);
            }
        }
        return $this->render('review-form', ['model' => $review, 'employees' => $this->getVisibleEmployeesQuery()->orderBy('name')->all()]);
    }

    public function actionDelete($id)
    {
        $this->requireReviewer();
        $review = $this->findVisibleReview($id);
        if (!$review->isEditable) {
            Yii::$app->session->setFlash('warning', 'Срок удаления этой оценки истёк.');
        } else {
            $review->delete();
            Yii::$app->session->setFlash('success', 'Оценка удалена.');
        }
        return $this->redirect(['index']);
    }

    public function actionPeople()
    {
        if (Yii::$app->user->identity->role !== User::ROLE_ADMIN) {
            throw new NotFoundHttpException();
        }
        if (Yii::$app->request->isPost) {
            $id = (int) Yii::$app->request->post('user_id');
            $person = User::findOne($id);
            $role = Yii::$app->request->post('role');
            $managerId = Yii::$app->request->post('manager_id') ?: null;
            if ($person && $person->id != Yii::$app->user->id && in_array($role, [User::ROLE_EMPLOYEE, User::ROLE_MANAGER, User::ROLE_ADMIN], true)) {
                $manager = $managerId ? User::findOne($managerId) : null;
                if (!$managerId || ($manager && in_array($manager->role, [User::ROLE_MANAGER, User::ROLE_ADMIN], true) && $manager->id != $person->id)) {
                    $person->role = $role;
                    $person->manager_id = $role === User::ROLE_EMPLOYEE ? $managerId : null;
                    $person->save(false);
                    Yii::$app->session->setFlash('success', 'Настройки сотрудника обновлены.');
                }
            }
            return $this->redirect(['people']);
        }
        return $this->render('people', [
            'people' => User::find()->orderBy(['role' => SORT_ASC, 'name' => SORT_ASC])->all(),
            'managers' => User::find()->where(['role' => [User::ROLE_MANAGER, User::ROLE_ADMIN]])->orderBy('name')->all(),
        ]);
    }

    private function requireReviewer()
    {
        if (!in_array(Yii::$app->user->identity->role, [User::ROLE_MANAGER, User::ROLE_ADMIN], true)) {
            throw new NotFoundHttpException();
        }
    }

    private function getVisibleEmployeesQuery()
    {
        $user = Yii::$app->user->identity;
        $query = User::find()->where(['role' => User::ROLE_EMPLOYEE]);
        if ($user->role === User::ROLE_MANAGER) {
            $query->andWhere(['manager_id' => $user->id]);
        } elseif ($user->role !== User::ROLE_ADMIN) {
            $query->andWhere(['id' => $user->id]);
        }
        return $query;
    }

    private function findVisibleReview($id)
    {
        $review = Review::find()->where(['id' => $id])->one();
        if (!$review) {
            throw new NotFoundHttpException('Оценка не найдена.');
        }
        $user = Yii::$app->user->identity;
        if ($user->role === User::ROLE_MANAGER) {
            $allowed = User::find()->where(['id' => $review->user_id, 'manager_id' => $user->id])->exists();
        } else {
            $allowed = $user->role === User::ROLE_ADMIN;
        }
        if (!$allowed) {
            throw new NotFoundHttpException('Оценка не найдена.');
        }
        return $review;
    }
}
