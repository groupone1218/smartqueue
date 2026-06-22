<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%queue}}`.
 */
class m260610_054542_create_queue_table extends Migration
{
     public function safeUp()
    {
        $this->createTable('queue', [

            'id' => $this->primaryKey(),

            'patient_id' => $this->integer()->notNull(),

            'doctor_id' => $this->integer()->notNull(),

            'token_number' => $this->string(20)->notNull(),

            'status' => $this->string(20)
                             ->defaultValue('waiting'),

            'created_at' => $this->integer(),
        ]);

          $this->addForeignKey(
            'fk_queue_patient',
            'queue',
            'patient_id',
            'patients',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk_queue_doctor',
            'queue',
            'doctor_id',
            'doctors',
            'id',
            'CASCADE'
        );
    }
    public function safeDown()
    {
        $this->dropForeignKey('fk_queue_patient', 'queue');
        $this->dropForeignKey('fk_queue_doctor', 'queue');
$this->integer()->notNull()->defaultValue(0)->after('status');
        $this->dropTable('queue');
    }
}
