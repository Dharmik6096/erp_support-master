<?php

/*
 *
 */

namespace app\components;

use yii;
use yii\base\Component;
use yii\helpers\Url;
use app\modules\usermanagement\components\GhostHtml;
use app\modules\usermanagement\models\User;
use yii\helpers\Html;
use kartik\date\DatePicker;
use yii\widgets\MaskedInput;

class Controls extends Component {

    public function view_date_time($value) {
        return ($value == NULL || $value == '') ? '' : Yii::$app->formatter->asDatetime($value . Yii::$app->getTimeZone(), 'php:d-m-Y H:i:s');
    }

    public function view_date($value, $format = 'php:d-m-Y') {
        return ($value == NULL || $value == '' || $value == 'N/A') ? '' : Yii::$app->formatter->asDatetime($value . Yii::$app->getTimeZone(), $format);
    }

    public function view_month($value) {
        return ($value == NULL || $value == '') ? '' : Yii::$app->formatter->asDatetime($value . Yii::$app->getTimeZone(), 'php:m-Y');
    }

    public function add($name, $action = 'create') {
        if (is_array($action))
            $url_path = $action;
        else
            $url_path[] = $action;
        $url = Url::to($url_path);
        echo GhostHtml::a('<i id="arrow" class="mdi-content-add"></i>', $url, ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => 'Add ' . ucfirst($name), 'class' => 'btn btn-fab btn-raised btn-danger add myButton']);
    }

    public function import($flag, $view, $class = 'import-file', $id = 'importModal', $form_id = 'import-form') {
        $baseurl = Yii::$app->request->baseUrl . '/';
        // $checkUrl = str_replace($baseurl, '', Yii::$app->request->pathInfo);
        $checkUrl = str_replace($baseurl, '', Yii::$app->request->url);
        $checkUrl = Yii::$app->general->base64url_decode($checkUrl);
        $url = str_replace('index', 'create', $checkUrl);
        if (User::canRoute($url)) {
            $check = \app\modules\import\importData::getLabels($flag);
            echo $view->render('@app/modules/import/views/default/index', ['type' => $flag, 'import_id' => $id, 'import_class' => $class, 'formId' => $form_id]);
            if (empty($check['mapping'])) {
                echo Html::a(Yii::t('app', '<i class="fa fa-upload"></i>'), 'javascript:void(0)', ['class' => 'btn btn-fab btn-fab-flat btn-raised btn-danger add myButton apply-shortcut ' . $class, 'data-map-flag' => 0, 'id' => 'import-file', 'shortcut_key' => 'ctrl+alt+i', 'title' => 'Import Data']);
            } else {
                $mappField = explode(',', $check['mapping_fields']);
                $code = '<a href="" class="btn btn-create dropdown-toggle" data-toggle="dropdown">' . Yii::t('app', 'Import Data') . '<span class="caret"></span></a>
                <ul class="dropdown-menu"><li>' . Html::a(Yii::t('app', 'Master Import'), 'javascript:void(0)', ['data-map-flag' => 0, 'class' => 'import-file']) . '</li>
                    <li>' . Html::a(Yii::t('app', 'Mapping Import'), 'javascript:void(0)', ['data-map-flag' => 1, 'class' => 'import-file']) . '</li></ul>';

                echo $code;
            }
        }
    }

    public function date($model, $form, $name = 'date', $class = 'form-group col-sm-2', $maxdate = true, $mindate = false, $disabled = false, $label = true, $id = false, $readonly = false, $placeHolder = '', $MaximumDate = '', $MinimumDate = '') {
        $maxdate_value = '';
        $mindate_value = '';
        $options = ['class' => 'form-control floating-label ' . $class];
        if ($id !== false) {
            $options['id'] = $id;
        }
        $options['readonly'] = $readonly;
        $options['placeholder'] = Yii::t('app', $placeHolder);
        $options['autocomplete'] = 'off';
        if ($maxdate) {
            if ($MaximumDate) {
                $maxdate_value = Yii::$app->controls->view_date($MaximumDate);
            } else
                $maxdate_value = date('d-m-Y');
        }

        if ($mindate) {
            if (!empty($MinimumDate)) {
                $mindate_value = Yii::$app->controls->view_date($MinimumDate);
            } else {
                $mindate_value = Yii::$app->controls->view_date(date('d-m-Y'));
            }
        }
        if (isset($model->{$name}))
            $model->{$name} = Yii::$app->controls->view_date($model->{$name});

        $control = $form->field($model, $name, ['options' => ['class' => '']])->widget(DatePicker::className(), [
            'model' => $model,
            'attribute' => $name,
            'value' => date('Y-m-d'),
//            'convertFormat'=>TRUE,
            'pluginOptions' => [
                'format' => 'dd-mm-yyyy',
                'todayHighlight' => true,
                'autoclose' => true,
                'endDate' => $maxdate_value,
                'startDate' => $mindate_value,
                'allowClear' => false,
            ],
            'disabled' => $disabled,
            'options' => $options
        ]);
        if (!$label) {
            $control = $control->label(false);
        }
        return $control;
    }

    public function year($model, $form, $name = 'year', $class = 'form-group col-sm-2', $disabled = false, $label = true, $id = false, $readonly = false, $placeHolder = '') {

        $options = ['class' => 'form-control floating-label'];
        if ($id !== false) {
            $options['id'] = $id;
        }
        $options['readonly'] = $readonly;
        $options['placeholder'] = Yii::t('app', $placeHolder);
        $options['autocomplete'] = 'off';
        $options['dateFormat'] = 'yy';

        $control = $form->field($model, $name, ['options' => ['class' => '']])->widget(DatePicker::className(), [
            'model' => $model,
            'attribute' => $name,
            'value' => date('Y'),
//            'convertFormat'=>TRUE,
            'pluginOptions' => [
                'format' => 'yyyy',
                'todayHighlight' => true,
                'autoclose' => true,
                'allowClear' => false,
                'startView' => 'year',
                'minViewMode' => 'years',
            ],
            'disabled' => $disabled,
            'options' => $options
        ]);
        if (!$label) {
            $control = $control->label(false);
        }
        return $control;
    }

    public function view_time($value, $format = 'php:H:i') {
        return ($value == NULL || $value == '') ? '' : Yii::$app->formatter->asDatetime($value . Yii::$app->getTimeZone(), $format);
    }

    public function maskInput($model, $form, $name = 'time', $class = 'col-md-1 pl0', $mask = '99:99', $label = false, $place_holder = '', $readonly = false) {
        return $form->field($model, $name, ['options' => ['class' => $class]])->widget(MaskedInput::className(), [
                    'mask' => $mask, 'clientOptions' => ['alias' => ' ', 'repeat' => false, 'greedy' => false], 'options' => ['readonly' => $readonly, 'class' => 'form-control floating-label empty', 'placeholder' => $place_holder]
                ])->label($label);
    }

    public function save($value, $model, $btn_type = 'save') {
        echo Html::submitButton(Yii::t('app', $value), ['class' => 'btn btn-primary', 'button' => $btn_type]);
    }

    public function reset() {
        echo Html::resetButton('Reset', ['class' => 'btn btn-primary']);
    }

    public function cancel($model = '', $action = 'index', $params = null, $backArrow = false) {
        $label = 'cancel';
        $class = 'btn btn-danger apply-shortcut';
        if (Yii::$app->controller->action->id == 'view' || $backArrow) {
            $class = 'btn btn-primary apply-shortcut';
            $label = '<i class="fa fa-arrow-left"></i>';
            $tooltip = 'Back To List';
        }
        echo Html::a($label, Url::previous(), ['class' => $class, 'shortcut_key' => 'ctrl+alt+c']);
    }

}
