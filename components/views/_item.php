<?php

use yii\helpers\Html;
use yii\helpers\Url;
use app\modules\usermanagement\components\GhostHtml;
?>
<div class="view media col-sm-6 col-lg-4 job_container">
    <div class="widget display-table shadow-z-1 text-center">
        <div class="view-info text-left">
            <?php
            foreach ($cardOptions['attributes'] as $key => $cardOption) {
                $divClass = !empty($cardOption['divClass']) ? $cardOption['divClass'] : 'col-sm-12';
                $attr = $cardOption['key'];
                $ref_key = !empty($cardOption['ref_key']) ? $cardOption['ref_key'] : '';
                $value = (!empty($ref_key) && !empty($cardOption['ref_value'])) ? Yii::$app->general->getforeignkey($model->$ref_key, $cardOption['ref_value']) : $model->$attr;
                ?>
                <div class="<?= $divClass ?>">
                    <b> <?= $model->getAttributeLabel($attr) ?>: </b><?= html::encode($value) ?>
                </div>
            <?php }
            ?>
        </div>
        <div class="push-bit-top action-btn-gorup">
            <?php
            if (!empty($buttons)) {
                foreach ($buttons as $button) {
                    $title = !empty($button['title']) ? $button['title'] : '';
                    $class = !empty($button['class']) ? $button['class'] : '';
                    $iconClass = !empty($button['iconClass']) ? $button['iconClass'] : '';
                    $url = !empty($button['url']) ? $button['url'] : '#';
                    $tag[] = $url;
                    if (!empty($button['key']) && !empty($button['ref_code'])) {
                        $ref_code = $button['ref_code'];
                        $tag[$button['key']] = $model->$ref_code;
                    }
                    $options = ['title' => $title, 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => $title, 'class' => $class];
                    echo GhostHtml::a('<i class="' . $iconClass . '"></i>', $tag, $options);
                }
            }
            ?>
        </div>
    </div>
</div>