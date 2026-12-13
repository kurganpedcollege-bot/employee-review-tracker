<?php

/** @var yii\web\View $this */
/** @var app\models\ReviewSearch $searchModel */
/** @var yii\data\ActiveDataProvider $provider */
/** @var bool $canReview */
/** @var int $reviewCount */
/** @var int|null $employeeCount */
use app\models\User;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\widgets\LinkPager;

$user = Yii::$app->user->identity;
$this->title = 'Оценки команды';
$reviews = $provider->getModels();
?>
<section class="page-heading">
    <div><div class="eyebrow"><span class="eyebrow-line"></span> <?= $canReview ? 'КОМАНДНЫЙ ПУЛЬС' : 'ВАШ ПРОФИЛЬ' ?></div>
        <h1><?= $canReview ? 'Обратная связь <em>команды</em>' : 'Ваш путь <em>в развитии</em>' ?></h1>
        <p><?= $canReview ? 'История встреч, сильные стороны и следующие шаги вашей команды.' : 'Здесь собраны ваши оценки и важные договорённости.' ?></p>
    </div>
    <?php if ($canReview && $employeeCount > 0): ?><?= Html::a('<span class="plus-icon">+</span> Новая оценка', ['/site/create'], ['class' => 'btn-primary-action']) ?><?php endif ?>
</section>

<section class="stat-grid" aria-label="Сводка">
    <article class="stat-card stat-card-lavender"><div class="stat-topline"><span>ОЦЕНКИ В ВЫБОРКЕ</span><span class="stat-icon">↗</span></div><div class="stat-value"><?= (int) $reviewCount ?></div><div class="stat-note">за выбранный период</div></article>
    <?php if ($canReview): ?><article class="stat-card stat-card-mint"><div class="stat-topline"><span>СОТРУДНИКИ</span><span class="stat-icon">◉</span></div><div class="stat-value"><?= (int) $employeeCount ?></div><div class="stat-note">в вашей зоне ответственности</div></article><?php endif ?>
    <article class="stat-card stat-card-cream"><div class="stat-topline"><span>СЕГОДНЯ</span><span class="stat-icon">✳</span></div><div class="stat-value stat-date"><?= Yii::$app->formatter->asDate('now', 'php:d.m') ?></div><div class="stat-note">время для нового разговора</div></article>
</section>

<section class="content-panel">
    <div class="panel-heading"><div><div class="eyebrow">АРХИВ</div><h2>История оценок</h2></div><span class="result-count"><?= (int) $provider->getTotalCount() ?> записей</span></div>
    <div class="filter-panel">
        <?php $form = ActiveForm::begin(['method' => 'get', 'action' => ['/site/index'], 'options' => ['class' => 'filter-form']]); ?>
            <?= $form->field($searchModel, 'from', ['options' => ['class' => 'filter-field']])->input('date', ['class' => 'form-control input-polished'])->label('С даты') ?>
            <?= $form->field($searchModel, 'to', ['options' => ['class' => 'filter-field']])->input('date', ['class' => 'form-control input-polished'])->label('По дату') ?>
            <?php if ($canReview): ?><?= $form->field($searchModel, 'employee', ['options' => ['class' => 'filter-field filter-name']])->textInput(['placeholder' => 'Имя сотрудника', 'class' => 'form-control input-polished'])->label('Сотрудник') ?><?php endif ?>
            <div class="filter-buttons"><?= Html::submitButton('Показать', ['class' => 'btn-filter']) ?><?= Html::a('Сбросить', ['/site/index'], ['class' => 'btn-reset']) ?></div>
        <?php ActiveForm::end(); ?>
    </div>

    <?php if ($reviews): ?>
        <div class="review-list">
            <?php foreach ($reviews as $review): ?>
                <article class="review-row">
                    <div class="review-person">
                        <div class="avatar-large avatar-tone-<?= (int) $review->id % 4 ?>"><?= Html::encode(mb_strtoupper(mb_substr($review->employee->name, 0, 1))) ?></div>
                        <div><h3><?= Html::encode($review->employee->name) ?></h3><div class="person-subtitle"><?= Html::encode($review->employee->email) ?></div></div>
                    </div>
                    <div class="review-date-block"><span class="data-label">ДАТА РЕВЬЮ</span><b><?= Yii::$app->formatter->asDate($review->date, 'long') ?></b><small>Провёл(а): <?= Html::encode($review->reviewer->name) ?></small></div>
                    <div class="score-block"><span class="data-label">SOFT SKILLS</span><div class="score-line"><span class="score-badge score-soft"><?= (int) $review->soft_skills_score ?></span><span class="score-of">/ 5</span><span class="score-stars" aria-label="<?= (int) $review->soft_skills_score ?> из 5"><?= str_repeat('★', (int) $review->soft_skills_score) ?><span><?= str_repeat('★', 5 - (int) $review->soft_skills_score) ?></span></span></div></div>
                    <div class="score-block"><span class="data-label">HARD SKILLS</span><div class="score-line"><span class="score-badge score-hard"><?= (int) $review->hard_skills_score ?></span><span class="score-of">/ 5</span><span class="score-stars" aria-label="<?= (int) $review->hard_skills_score ?> из 5"><?= str_repeat('★', (int) $review->hard_skills_score) ?><span><?= str_repeat('★', 5 - (int) $review->hard_skills_score) ?></span></span></div></div>
                    <div class="review-comment"><span class="data-label">КОММЕНТАРИЙ</span><p><?= trim((string) $review->comment) !== '' ? nl2br(Html::encode($review->comment)) : '<span class="empty-comment">Комментарий не добавлен</span>' ?></p></div>
                    <?php if ($canReview): ?>
                        <div class="review-actions">
                            <?php if ($review->isEditable): ?>
                                <?= Html::a('Изменить', ['/site/update', 'id' => $review->id], ['class' => 'action-link']) ?>
                                <?= Html::beginForm(['/site/delete', 'id' => $review->id], 'post', ['class' => 'inline-form', 'data' => ['confirm' => 'Удалить эту оценку?']]) ?><?= Html::submitButton('Удалить', ['class' => 'action-link action-danger']) ?><?= Html::endForm() ?>
                            <?php else: ?><span class="locked-label">Срок изменений истёк</span><?php endif ?>
                        </div>
                    <?php endif ?>
                </article>
            <?php endforeach ?>
        </div>
        <div class="pager-wrap"><?= LinkPager::widget(['pagination' => $provider->pagination]) ?></div>
    <?php else: ?>
        <div class="empty-state"><div class="empty-art"><span>✳</span><i></i><b></b></div><h3><?= ($searchModel->from || $searchModel->to || $searchModel->employee) ? 'Ничего не найдено' : 'Пока нет оценок' ?></h3><p><?= ($searchModel->from || $searchModel->to || $searchModel->employee) ? 'Попробуйте изменить фильтры, чтобы увидеть больше результатов.' : ($canReview ? ($employeeCount > 0 ? 'Добавьте первую оценку, чтобы начать собирать историю развития команды.' : 'Пока в команде нет сотрудников. Попросите администратора назначить команду.') : 'После первой встречи с руководителем ваша оценка появится здесь.') ?></p><?php if ($canReview && $employeeCount > 0 && !$searchModel->from && !$searchModel->to && !$searchModel->employee): ?><?= Html::a('Создать первую оценку <span aria-hidden="true">→</span>', ['/site/create'], ['class' => 'btn-primary-action']) ?><?php elseif ($canReview && $user->role === User::ROLE_ADMIN && $employeeCount === 0 && !$searchModel->from && !$searchModel->to && !$searchModel->employee): ?><?= Html::a('Настроить команду <span aria-hidden="true">→</span>', ['/site/people'], ['class' => 'btn-primary-action']) ?><?php endif ?></div>
    <?php endif ?>
</section>
<div class="privacy-note"><span>♧</span> <?= $canReview ? 'Оценки доступны только участникам команды и администраторам.' : 'Ваши оценки видны только вам и вашей команде руководителей.' ?></div>
