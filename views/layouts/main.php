<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use app\models\User;
use app\widgets\Alert;
use yii\bootstrap5\Html;

AppAsset::register($this);
$user = Yii::$app->user->identity;
$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1']);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <title><?= Html::encode($this->title ? $this->title . ' · Reviewly' : 'Reviewly') ?></title>
    <?php $this->head() ?>
</head>
<body class="app-body">
<?php $this->beginBody() ?>
<header class="topbar">
    <div class="container app-container topbar-inner">
        <a class="brand" href="<?= Yii::$app->homeUrl ?>"><span class="brand-mark">r</span><span>reviewly<span class="brand-dot">.</span></span></a>
        <?php if ($user): ?>
            <nav class="topbar-actions" aria-label="Главная навигация">
                <a class="nav-link-main" href="<?= Yii::$app->homeUrl ?>">Оценки</a>
                <?php if ($user->role === User::ROLE_ADMIN): ?>
                    <a class="nav-link-main" href="<?= Html::encode(Yii::$app->urlManager->createUrl(['/site/people'])) ?>">Команда</a>
                <?php endif ?>
                <span class="user-chip"><span class="avatar-mini"><?= Html::encode(mb_strtoupper(mb_substr($user->name, 0, 1))) ?></span><span class="user-chip-text"><b><?= Html::encode($user->name) ?></b><small><?= Html::encode($user->roleLabel) ?></small></span></span>
                <?= Html::beginForm(['/site/logout'], 'post') ?>
                    <?= Html::submitButton('Выйти', ['class' => 'btn-logout']) ?>
                <?= Html::endForm() ?>
            </nav>
        <?php else: ?>
            <div class="topbar-actions"><a class="nav-link-main" href="<?= Html::encode(Yii::$app->urlManager->createUrl(['/site/login'])) ?>">Войти</a><a class="btn-primary-small" href="<?= Html::encode(Yii::$app->urlManager->createUrl(['/site/register'])) ?>">Создать аккаунт</a></div>
        <?php endif ?>
    </div>
</header>
<main class="app-main"><div class="container app-container">
    <?= Alert::widget() ?>
    <?= $content ?>
</div></main>
<footer class="app-footer"><div class="container app-container"><span>Reviewly · обратная связь, которая помогает расти</span><span>© <?= date('Y') ?></span></div></footer>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
