<?php

/** @var yii\web\View $this */
/** @var app\models\RegistrationForm $model */
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Регистрация';
?>
<section class="auth-shell register-shell">
    <div class="auth-aside register-aside">
        <div class="auth-kicker"><span class="status-pip"></span> ПРИСОЕДИНЯЙТЕСЬ К КОМАНДЕ</div>
        <h1>Растите вместе<br><em>с командой.</em></h1>
        <p>Соберите историю достижений и договорённостей в одном удобном месте.</p>
        <div class="auth-feature-list"><span><b>01</b> История оценок по периодам</span><span><b>02</b> Баланс навыков и комментарии</span><span><b>03</b> Фокус на следующем шаге</span></div>
        <div class="auth-decoration auth-decoration-one"></div><div class="auth-decoration auth-decoration-two"></div>
    </div>
    <div class="auth-card-wrap"><div class="auth-card">
        <div class="auth-eyebrow">НОВЫЙ АККАУНТ</div>
        <h2>Добро пожаловать</h2>
        <p class="muted-copy">Создайте аккаунт сотрудника, чтобы начать.</p>
        <?php $form = ActiveForm::begin(['id' => 'register-form', 'options' => ['class' => 'form-stack']]); ?>
            <?= $form->field($model, 'name')->textInput(['autofocus' => true, 'placeholder' => 'Например, Анна Смирнова', 'autocomplete' => 'name', 'class' => 'form-control input-polished'])->label('Имя и фамилия') ?>
            <?= $form->field($model, 'email')->textInput(['placeholder' => 'name@company.ru', 'autocomplete' => 'email', 'class' => 'form-control input-polished'])->label('Рабочий email') ?>
            <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Не менее 10 символов', 'autocomplete' => 'new-password', 'class' => 'form-control input-polished'])->label('Пароль') ?>
            <?= Html::submitButton('Создать аккаунт <span aria-hidden="true">→</span>', ['class' => 'btn-submit', 'name' => 'register-button']) ?>
        <?php ActiveForm::end(); ?>
        <p class="form-hint">Роль руководителя или администратора назначается администратором пространства.</p>
        <div class="auth-switch">Уже есть аккаунт? <?= Html::a('Войти', ['/site/login']) ?></div>
    </div></div>
</section>
