<?php

use yii\db\Migration;

/**
 * Kept as an empty migration so existing installations can advance their
 * migration history without changing user roles or requiring environment data.
 */
class m260101_000003_demote_legacy_admins extends Migration
{
    public function safeUp()
    {
        // No role changes are needed: public registration creates employees only.
    }

    public function safeDown()
    {
        // This migration does not change the database.
    }
}
