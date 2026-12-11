<?php

use common\components\I18n; ?>


<nav class="inner-subnav">
    <div class="wrap">
        <a href="#contacts"><?= I18n::translate('contacts') ?></a>
        <a href="#map"><?= I18n::translate('map') ?></a>
        <a href="#units"><?= I18n::translate('contact_departments') ?></a>
        <a href="#feedback"><?= I18n::translate('write_to_us') ?></a>
    </div>
</nav>
<section class="inner-section" id="contacts">
    <div class="wrap contact-grid">
        <div>
            <div class="eyebrow red"><?= I18n::translate('main building') ?></div>
            <h2 class="display-inner"><?= I18n::translate('footer_contact_address') ?></h2>
            <div class="facts-list">
                <?php if (isset(Yii::$app->globalData->settings['footer_contact_phone'])): ?>
                    <div>
                        <strong><?= I18n::translate('phone') ?></strong>
                        <span><?= Yii::$app->globalData->settings['footer_contact_phone'] ?></span>
                    </div>
                <?php endif; ?>

                <?php if (isset(Yii::$app->globalData->settings['info_email'])): ?>
                    <div>
                        <strong><?= I18n::translate('email') ?></strong>
                        <span><?= Yii::$app->globalData->settings['info_email'] ?></span>
                    </div>
                <?php endif; ?>

                <div>
                    <strong><?= I18n::translate('working_hours') ?></strong>
                    <span><?= I18n::translate('contact_page_working_hours') ?></span>
                </div>
            </div>
        </div>
        <div class="map-placeholder" id="map">
            <?php if (isset(Yii::$app->globalData->settings['contact_map_data'])): ?>
                <?= Yii::$app->globalData->settings['contact_map_data'] ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<section class="inner-section white" id="units">
    <div class="wrap">
        <div class="eyebrow red">Ստորաբաժանումներ</div>
        <h2 class="display-inner">Կոնտակտներ</h2>
        <div>

            <div class="table-wrap">
                <table class="contact-directory">
                    <thead>
                    <tr>
                        <th>Ստորաբաժանում</th>
                        <th>Հեռախոս</th>
                        <th>Էլ. փոստ</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <th scope="row"><a href="admission.html">Ընդունող հանձնաժողով</a></th>
                        <td><a href="tel:+37410000001">+374 10 000 001</a></td>
                        <td><a href="mailto:admission@asue.am">admission@asue.am</a></td>
                    </tr>
                    <tr>
                        <th scope="row"><a href="international.html">Միջազգային կապեր</a></th>
                        <td><a href="tel:+37410000002">+374 10 000 002</a></td>
                        <td><a href="mailto:international@asue.am">international@asue.am</a></td>
                    </tr>
                    <tr>
                        <th scope="row"><a href="student.html">Ուսանողական ծառայություններ</a></th>
                        <td><a href="tel:+37410000003">+374 10 000 003</a></td>
                        <td><a href="mailto:student@asue.am">student@asue.am</a></td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <p data-directory-empty hidden>Համապատասխան կոնտակտներ չկան։</p>
        </div>
    </div>
</section>

<section class="inner-section" id="feedback">
    <div class="wrap inner-grid-2">
        <div>
            <div class="eyebrow red"><?= I18n::translate('feedback') ?></div>
            <h2 class="display-inner"><?= I18n::translate('write_to_us') ?></h2>
            <form class="form-grid">
                <div class="field">
                    <label><?= I18n::translate('name') ?></label>
                    <input>
                </div>
                <div class="field">
                    <label><?= I18n::translate('email') ?></label>
                    <input type="email">
                </div>
                <div class="field full">
                    <label><?= I18n::translate('subject') ?></label>
                    <input>
                </div>
                <div class="field full">
                    <label><?= I18n::translate('new_message') ?></label>
                    <textarea></textarea>
                </div>
                <div class="field full">
                    <button class="btn-red"><?= I18n::translate('send') ?> →</button>
                </div>
            </form>
        </div>
        <aside>
            <div class="meta-label"><?= I18n::translate('other_addresses') ?></div>
            <div class="facts-list">
                <div>
                    <strong>Ավան</strong>
                    <span>Բաբաջանյան 9</span>
                </div>
                <div>
                    <strong>Մասնաշենք</strong>
                    <span>Պ. Սևակի 77</span>
                </div>
            </div>
        </aside>
    </div>
</section>