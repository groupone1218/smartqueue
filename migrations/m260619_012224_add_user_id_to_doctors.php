<?php

use yii\db\Migration;

class m260619_012224_add_user_id_to_doctors extends Migration
{
       public function safeUp()
    {
        $this->addColumn('doctors', 'user_id', $this->integer()->unique());

        $this->addForeignKey(
            'fk_doctors_user',
            'doctors',
            'user_id',
            'users',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_doctors_user', 'doctors');

        $this->dropColumn('doctors', 'user_id');
    }
}