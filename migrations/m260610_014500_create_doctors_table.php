<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%doctors}}`.
 */
class m260610_014500_create_doctors_table extends Migration
{
      public function safeUp()
    {
        $this->createTable('doctors', [

            'id' => $this->primaryKey(),

            'name' => $this->string(100)->notNull(),

            'specialization' => $this->string(100)->notNull(),

            'status' => $this->string(20)->defaultValue('available'),

            'created_at' => $this->integer(),
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('doctors');
    }
}
