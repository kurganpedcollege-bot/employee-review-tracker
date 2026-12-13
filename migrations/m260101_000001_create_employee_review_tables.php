<?php

use yii\db\Migration;

class m260101_000001_create_employee_review_tables extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%users}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(120)->notNull(),
            'email' => $this->string(190)->notNull()->unique(),
            'password_hash' => $this->string(255)->notNull(),
            'role' => $this->string(20)->notNull()->defaultValue('employee'),
            'auth_key' => $this->string(64)->notNull(),
            'manager_id' => $this->integer()->null(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);
        $this->createIndex('idx-users-manager-role', '{{%users}}', ['manager_id', 'role']);
        $this->addForeignKey('fk-users-manager', '{{%users}}', 'manager_id', '{{%users}}', 'id', 'SET NULL', 'CASCADE');

        $this->createTable('{{%reviews}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'reviewer_id' => $this->integer()->notNull(),
            'date' => $this->date()->notNull(),
            'soft_skills_score' => $this->integer()->notNull(),
            'hard_skills_score' => $this->integer()->notNull(),
            'comment' => $this->text()->null(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);
        $this->createIndex('idx-reviews-user-date', '{{%reviews}}', ['user_id', 'date']);
        $this->createIndex('idx-reviews-reviewer', '{{%reviews}}', 'reviewer_id');
        $this->addForeignKey('fk-reviews-employee', '{{%reviews}}', 'user_id', '{{%users}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk-reviews-reviewer', '{{%reviews}}', 'reviewer_id', '{{%users}}', 'id', 'RESTRICT', 'CASCADE');
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-reviews-reviewer', '{{%reviews}}');
        $this->dropForeignKey('fk-reviews-employee', '{{%reviews}}');
        $this->dropTable('{{%reviews}}');
        $this->dropForeignKey('fk-users-manager', '{{%users}}');
        $this->dropTable('{{%users}}');
    }
}
