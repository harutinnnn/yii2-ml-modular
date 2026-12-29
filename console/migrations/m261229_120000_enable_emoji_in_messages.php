<?php

use yii\db\Migration;

class m261229_120000_enable_emoji_in_messages extends Migration
{
    public function up()
    {
        $this->execute('ALTER TABLE {{%messages}} MODIFY [[message]] TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL');
    }

    public function down()
    {
        echo "Cannot downgrade the message charset without risking loss of emoji characters.\n";
        return false;
    }
}
