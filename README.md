# Reviewly — Employee Review Tracker

Веб-приложение на Yii 2 для периодической оценки сотрудников: история ревью, оценки soft/hard skills, комментарии, фильтр по датам и поиск по имени.

## Требования

- PHP 7.4 или новее с расширениями PDO и драйвером `pdo_mysql` (либо `pdo_pgsql` для PostgreSQL), `mbstring` и `openssl`.
- Composer 2.
- MySQL 5.7+ / MariaDB 10.3+ либо PostgreSQL 12+.
- Для Windows можно использовать Laragon с PHP, MySQL и Composer.

## Установка и запуск на Windows / Laragon

Все команды ниже выполняются в терминале из корневой папки проекта — `Z:\laragon\www\employee-review-tracker` (папка, в которой лежат `composer.json` и `yii`). На Windows можно открыть Laragon Terminal; при использовании обычного PowerShell добавьте PHP и Composer в `PATH`.

```powershell
cd Z:\laragon\www\employee-review-tracker
composer install
```

Создайте пустую базу `employee_review_tracker`. В Laragon это можно сделать через HeidiSQL/phpMyAdmin либо выполнить в MySQL:

```sql
CREATE DATABASE employee_review_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Задайте параметры подключения в том же окне PowerShell. Если у MySQL `root` пустой пароль, оставьте `DB_PASSWORD` пустым; иначе укажите пароль вашей базы.

```powershell
$env:DB_DSN = 'mysql:host=localhost;dbname=employee_review_tracker'
$env:DB_USERNAME = 'root'
$env:DB_PASSWORD = ''
```

Примените миграции и запустите встроенный сервер:

```powershell
php yii migrate --interactive=0
php yii serve
```

Откройте в браузере адрес, выведенный командой `yii serve` — обычно [http://localhost:8080](http://localhost:8080). Не закрывайте окно PowerShell, пока работает сервер.

### Тестовый вход

- **Email:** `admin@reviewly.local`
- **Пароль:** `ReviewlyDemo2026!`

Учётная запись автоматически создаётся миграцией `m260101_000004_seed_demo_admin`. Для входа не нужно задавать дополнительные переменные окружения. Если миграции уже применялись раньше, из корневой папки проекта выполните `php yii migrate --interactive=0`, чтобы применить новую миграцию.

Эти учётные данные предназначены для локальной демонстрации. Перед публикацией приложения замените их на собственные и задайте секрет `APP_COOKIE_VALIDATION_KEY`.

### PostgreSQL

Создайте пустую базу `employee_review_tracker`, затем в PowerShell из корня проекта задайте параметры подключения вместо MySQL:

```powershell
$env:DB_DSN = 'pgsql:host=localhost;port=5432;dbname=employee_review_tracker'
$env:DB_USERNAME = 'postgres'
$env:DB_PASSWORD = 'ваш-пароль'
```

Выполните `php yii migrate --interactive=0`, затем `php yii serve`. Демонстрационная учётная запись создаётся и для этого подключения.

## Тесты разработчика

Юнит-тесты и функциональные тесты используют отдельную базу `employee_review_tracker_test`. Создайте её, затем из корня проекта задайте тестовое подключение и тестового администратора, примените миграции и запустите тесты:

```powershell
$env:DB_DSN = 'mysql:host=localhost;dbname=employee_review_tracker_test'
$env:DB_USERNAME = 'root'
$env:DB_PASSWORD = ''
$env:REVIEW_ADMIN_EMAIL = 'test-admin@reviewly.test'
$env:REVIEW_ADMIN_PASSWORD = 'test-only-admin-password-2026!'
php yii migrate --interactive=0
vendor/bin/codecept run unit,functional
```

## Структура базы данных

- `users`: имя, email, хеш пароля, роль и назначенный руководитель команды.
- `reviews`: сотрудник, автор ревью, дата, оценки по двум категориям, комментарий и временные метки.

Миграция `m260101_000003_demote_legacy_admins` оставлена пустой для совместимости истории миграций. Миграция `m260101_000004_seed_demo_admin` создаёт демонстрационного администратора.

## Что проверить в браузере

Миграции создают таблицы и тестовую учётную запись администратора; готовые оценки и сотрудники не загружаются. Для создания демонстрационных данных через интерфейс и проверки основных возможностей:

1. Выйдите из демонстрационного аккаунта и зарегистрируйте сотрудника через форму регистрации. Публичная регистрация всегда создаёт роль «Сотрудник».
2. Войдите под тестовым администратором и откройте раздел «Команда». При необходимости назначьте сотруднику роль руководителя или оставьте роль сотрудника.
3. Создайте оценку: выберите сотрудника, укажите дату, баллы soft skills и hard skills, добавьте комментарий и сохраните.
4. Проверьте список оценок, фильтр по датам, поиск по имени, просмотр своих оценок и редактирование/удаление оценки в пределах срока (по умолчанию 30 дней).
5. Создайте ещё одного сотрудника, назначьте ему руководителя и проверьте права: руководитель видит оценки своей команды, а сотрудник — только собственные.

Публичная регистрация не позволяет выбрать роль. Администратор управляет ролями и связью сотрудник–руководитель в разделе «Команда». Для изменения срока редактирования задайте `REVIEW_EDIT_DAYS`, для часового пояса — `APP_TIMEZONE`.
