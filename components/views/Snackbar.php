<?php
use yii\web\View;
if($type=='successbar')
    $class='fa fa-3x fa-info-circle text-primary';
else
    $class='fa fa-3x fa-times-circle aria-hidden=\'true\'';

$script = '$(function() {
            var msg = "'.$msg.'";
            var css_class="'.$type.'";
            bootbox.alert("<div class=\'row\'><div class=\'col-sm-2\'><i class=\''.$class.'\'></i></div><div class=\'col-sm-10 padding-left-0\'>'.stripslashes($msg).'</div></div>");
            //$.snackbar({content: msg, timeout: 8000, style: css_class});
        });';
$this->registerJs($script, View::POS_END,'snackbarAlert');

?>