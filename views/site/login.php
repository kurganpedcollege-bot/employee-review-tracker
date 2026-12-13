<?php

/** @var yii\web\View $this */
/** @var app\models\LoginForm $model */
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Вход';
?>
<section class="auth-shell">
    <div class="auth-aside">
        <div class="auth-kicker"><span class="status-pip"></span> Развитие команды начинается с диалога</div>
        <h1>Понятная обратная связь.<br><em>Уверенный рост.</em></h1>
        <p>Все оценки команды собраны в одном месте — для осмысленных разговоров и заметного прогресса.</p>
        <div class="auth-quote"><span>“</span><p>Хорошая оценка — это не точка, а следующий шаг.</p></div>
        <div class="auth-decoration auth-decoration-one"></div><div class="auth-decoration auth-decoration-two"></div>
    </div>
    <div class="auth-card-wrap"><div class="auth-card">
        <div class="auth-eyebrow">РАБОЧЕЕ ПРОСТРАНСТВО</div>
        <h2>С возвращением</h2>
        <p class="muted-copy">Войдите, чтобы продолжить.</p>
        <?php $form = ActiveForm::begin(['id' => 'login-form', 'options' => ['class' => 'form-stack']]); ?>
            <?= $form->field($model, 'email')->textInput(['autofocus' => true, 'placeholder' => 'name@company.ru', 'autocomplete' => 'email', 'class' => 'form-control input-polished'])->label('Рабочий email') ?>
            <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Ваш пароль', 'autocomplete' => 'current-password', 'class' => 'form-control input-polished'])->label('Пароль') ?>
            <?= Html::submitButton('Войти в аккаунт <span aria-hidden="true">→</span>', ['class' => 'btn-submit', 'name' => 'login-button']) ?>
        <?php ActiveForm::end(); ?>
        <div class="auth-switch">Впервые здесь? <?= Html::a('Создать аккаунт', ['/site/register']) ?></div>
    </div></div>
</section>
