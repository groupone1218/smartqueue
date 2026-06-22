<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%patients}}`.
 */
class m260609_231809_create_patients_table extends Migration
{
    /**
     * {@inheritdoc}
     */
     public function safeUp()
    {
        $this->createTable('patients', [

            'id' => $this->primaryKey(),

            'name' => $this->string(100)->notNull(),

            'age' => $this->integer()->notNull(),

            'gender' => $this->string(10)->notNull(),

            'phone' => $this->string(20)->notNull(),

            'created_at' => $this->integer()
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('patients');
    }
}
