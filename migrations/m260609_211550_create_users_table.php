<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%users}}`.
 */
class m260609_211550_create_users_table extends Migration
{
     public function safeUp()
    {
        $this->createTable('users', [

            'id' => $this->primaryKey(),

            'username' => $this->string()->notNull()->unique(),

            'password_hash' => $this->string()->notNull(),

            'auth_key' => $this->string(32)->notNull(),

            'role' => $this->string()->notNull(),

            'status' => $this->smallInteger()->defaultValue(10),

            'created_at' => $this->integer(),
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('users');
    }
}
