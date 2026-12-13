<?php

/** @var yii\web\View $this */
/** @var app\models\Review $model */
/** @var app\models\User[] $employees */
use app\models\User;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\ArrayHelper;

$editing = !$model->isNewRecord;
$this->title = $editing ? 'Изменить оценку' : 'Новая оценка';
$scoreOptions = [1 => '1 · Нужно внимание', 2 => '2 · Есть над чем работать', 3 => '3 · Уверенный уровень', 4 => '4 · Сильный результат', 5 => '5 · Отлично'];
?>
<section class="form-page-heading"><div><?= Html::a('← Все оценки', ['/site/index'], ['class' => 'back-link']) ?><div class="eyebrow"><span class="eyebrow-line"></span> РЕВЬЮ</div><h1><?= $editing ? 'Детали <em>оценки</em>' : 'Новый <em>разговор</em>' ?></h1><p>Фиксируйте сильные стороны, рост и конкретную обратную связь.</p></div></section>
<section class="editor-card">
    <div class="editor-aside"><span class="editor-symbol">✳</span><h2>Разговор<br>с перспективой</h2><p>Оценки помогают заметить прогресс. Добавьте контекст, который поможет двигаться дальше.</p><div class="editor-tip"><b>Подсказка</b><span>Конкретный пример в комментарии делает обратную связь полезнее.</span></div></div>
    <div class="editor-form-wrap">
        <?php $form = ActiveForm::begin(['id' => 'review-form', 'options' => ['class' => 'form-stack review-editor-form']]); ?>
            <?= $form->field($model, 'user_id')->dropDownList(ArrayHelper::map($employees, 'id', 'name'), ['prompt' => 'Выберите сотрудника', 'class' => 'form-select input-polished'])->label('Сотрудник') ?>
            <?= $form->field($model, 'date')->input('date', ['class' => 'form-control input-polished'])->label('Дата ревью') ?>
            <div class="score-input-grid">
                <?= $form->field($model, 'soft_skills_score')->dropDownList($scoreOptions, ['prompt' => 'Выберите балл', 'class' => 'form-select input-polished'])->label('Soft skills <span class="field-hint">Коммуникация, взаимодействие, адаптивность</span>') ?>
                <?= $form->field($model, 'hard_skills_score')->dropDownList($scoreOptions, ['prompt' => 'Выберите балл', 'class' => 'form-select input-polished'])->label('Hard skills <span class="field-hint">Профессиональные знания и навыки</span>') ?>
            </div>
            <?= $form->field($model, 'comment')->textarea(['rows' => 5, 'maxlength' => 2000, 'placeholder' => 'Что получилось особенно хорошо? Какой следующий шаг поможет вырасти?', 'class' => 'form-control input-polished comment-input'])->label('Комментарий <span class="optional-label">необязательно</span>') ?>
            <p class="form-hint">Изменить или удалить оценку можно в течение <?= (int) Yii::$app->params['reviewEditDays'] ?> дней после её создания.</p>
            <div class="form-actions"><?= Html::submitButton($editing ? 'Сохранить изменения' : 'Сохранить оценку <span aria-hidden="true">→</span>', ['class' => 'btn-submit']) ?><?= Html::a('Отмена', ['/site/index'], ['class' => 'btn-cancel']) ?></div>
        <?php ActiveForm::end(); ?>
    </div>
</section>
