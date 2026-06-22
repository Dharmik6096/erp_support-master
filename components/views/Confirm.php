<?php
use yii\web\View;
$script = "$(function() {
                    bootbox.confirm({
                        message: '<div class=\"row\"><div class=\"col-sm-2 mt10\"><i class=\"fa fa-3x fa-exclamation-triangle text-warning\"></i></div><div class=\"col-sm-10 padding-left-0\">".$msg."</div></div>',
                        buttons: {
                            'cancel': {
                                            label: 'No',
                                            className: 'btn btn-default'
                              },
                            'confirm': {
                                            label: 'Yes',
                                            className: 'btn btn-default'
                             }
                        },
                        callback: function(result) {
                            if (!result){
                                bootbox.hideAll();
                                $('#".$field."').focus().select();
                            }else{
                                $('#".$hiddenfield."').val(1);
                            }
                        },
                        closeButton: false,
                    });
        });";

$this->registerJs($script, View::POS_END,'warning'); ?>