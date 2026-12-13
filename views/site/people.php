<?php

/** @var yii\web\View $this */
/** @var app\models\User[] $people */
/** @var app\models\User[] $managers */
use app\models\User;
use yii\bootstrap5\Html;
use yii\helpers\ArrayHelper;

$this->title = 'Команда';
$roleOptions = [User::ROLE_EMPLOYEE => 'Сотрудник', User::ROLE_MANAGER => 'Руководитель', User::ROLE_ADMIN => 'Администратор'];
?>
<section class="page-heading page-heading-compact"><div><div class="eyebrow"><span class="eyebrow-line"></span> НАСТРОЙКИ</div><h1>Люди <em>и команды</em></h1><p>Назначайте роли и связывайте сотрудников с их руководителями.</p></div></section>
<section class="content-panel people-panel">
    <div class="panel-heading"><div><div class="eyebrow">ПОЛЬЗОВАТЕЛИ</div><h2>Участники пространства</h2></div><span class="result-count"><?= count($people) ?> человек</span></div>
    <p class="people-intro">Руководители видят оценки только сотрудников, назначенных в их команду. Администратор видит все оценки.</p>
    <div class="people-list">
        <?php foreach ($people as $person): ?>
            <article class="person-admin-row">
                <div class="review-person"><div class="avatar-large avatar-tone-<?= (int) $person->id % 4 ?>"><?= Html::encode(mb_strtoupper(mb_substr($person->name, 0, 1))) ?></div><div><h3><?= Html::encode($person->name) ?><?= $person->id == Yii::$app->user->id ? ' <span class="you-label">Вы</span>' : '' ?></h3><div class="person-subtitle"><?= Html::encode($person->email) ?></div></div></div>
                <?php if ($person->id == Yii::$app->user->id): ?>
                    <div class="role-static"><span class="role-pill role-<?= Html::encode($person->role) ?>"><?= Html::encode($person->roleLabel) ?></span><span class="people-manager-label">Основной аккаунт</span></div>
                <?php else: ?>
                    <?= Html::beginForm(['/site/people'], 'post', ['class' => 'people-edit-form']) ?>
                        <?= Html::hiddenInput('user_id', $person->id) ?>
                        <?= Html::dropDownList('role', $person->role, $roleOptions, ['class' => 'form-select input-polished people-role-select', 'aria-label' => 'Роль']) ?>
                        <?= Html::dropDownList('manager_id', $person->manager_id, ArrayHelper::merge(['' => 'Без руководителя'], ArrayHelper::map(array_filter($managers, function ($manager) use ($person) { return $manager->id != $person->id; }), 'id', 'name')), ['class' => 'form-select input-polished people-manager-select', 'aria-label' => 'Руководитель']) ?>
                        <?= Html::submitButton('Сохранить', ['class' => 'btn-filter people-save']) ?>
                    <?= Html::endForm() ?>
                <?php endif ?>
            </article>
        <?php endforeach ?>
    </div>
</section>
<div class="privacy-note"><span>♧</span> Роли при самостоятельной регистрации подтверждаются кодом приглашения.</div>
