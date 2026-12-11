<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\ContactForm $model */

?>
<table>
    <tbody>
    <tr>
        <td>
            <div class="verify-email">
                <h1><?php $model->subject ?></h1>
                <p>
                    <strong>
                        Email:
                    </strong>
                    <?= Html::encode($model->email) ?>,</p>

                <p>
                    <strong>Name: </strong>
                    <?= $model->name ?>
                </p>

                <p>
                    <strong>Body: </strong>
                    <?= $model->body ?>
                </p>
            </div>
        </td>
    </tr>
    </tbody>
</table>