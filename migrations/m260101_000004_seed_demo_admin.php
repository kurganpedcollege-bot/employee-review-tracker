<?php

use yii\db\Migration;

/**
 * Ensures every installation has the documented local demo administrator.
 */
class m260101_000004_seed_demo_admin extends Migration
{
    private const EMAIL = 'admin@reviewly.local';
    private const NAME = 'Демо-администратор';
    private const PASSWORD = 'ReviewlyDemo2026!';

    public function safeUp()
    {
        $existing = $this->db->createCommand(
            'SELECT [[id]] FROM {{%users}} WHERE [[email]] = :email',
            [':email' => self::EMAIL]
        )->queryScalar();

        $now = time();
        $attributes = [
            'name' => self::NAME,
            'email' => self::EMAIL,
            'password_hash' => Yii::$app->security->generatePasswordHash(self::PASSWORD),
            'role' => 'admin',
            'auth_key' => Yii::$app->security->generateRandomString(64),
            'manager_id' => null,
            'updated_at' => $now,
        ];

        if ($existing) {
            // Reserve this documented demo account so the README credentials work.
            $this->update('{{%users}}', $attributes, ['id' => $existing]);
            return;
        }

        $attributes['created_at'] = $now;
        $this->insert('{{%users}}', $attributes);
    }

    public function safeDown()
    {
        // Keep the demo account so rolling back later migrations does not lock out the user.
    }
}
