<?php

use yii\db\Migration;

/**
 * Creates the first administrator only when valid credentials are configured.
 * The application can be installed without setting any REVIEW_ADMIN_* variables.
 */
class m260101_000002_seed_initial_admin extends Migration
{
    public function safeUp()
    {
        $email = trim((string) getenv('REVIEW_ADMIN_EMAIL'));
        $password = (string) getenv('REVIEW_ADMIN_PASSWORD');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190
            || strlen($password) < 12 || strlen($password) > 72) {
            return;
        }

        $email = mb_strtolower($email);
        if ($this->db->createCommand('SELECT 1 FROM {{%users}} WHERE [[email]] = :email', [':email' => $email])->queryScalar()) {
            return;
        }

        $now = time();
        $this->insert('{{%users}}', [
            'name' => trim((string) getenv('REVIEW_ADMIN_NAME')) ?: 'Администратор',
            'email' => $email,
            'password_hash' => Yii::$app->security->generatePasswordHash($password),
            'role' => 'admin',
            'auth_key' => Yii::$app->security->generateRandomString(64),
            'manager_id' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function safeDown()
    {
        // Keep the administrator account when rolling back schema migrations.
    }
}
