<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 *
 */
use yii\web\View;
use yii\widgets\Pjax;
use yii\helpers\Html;
use yii\helpers\Url;

$script = "
            $(document).ready(function(){
                    $('#" . $id . "').on('click','.delete-record',function(e){
                    var id= $(this).attr('data-val');
                    var name = $(this).attr('data-name');
                    bootbox.confirm({
                        message: '<div class=\"row\"><div class=\"col-sm-2 mt10\"><i class=\"fa fa-3x fa-question-circle text-primary\"></i></div><div class=\"col-sm-10 padding-left-0\">" . Yii::t('app', 'Are you sure you want to delete') . " " . "\"'+name+'\"?</div></div>',
                        buttons: {
                            'cancel': {
                                            label: '" . Yii::t('app', 'Cancel') . "',
                                            className: 'btn btn-default'
                              },
                            'confirm': {
                                            label: '" . Yii::t('app', 'Ok') . "',
                                            className: 'btn btn-default'
                             }
                        },
                        callback: function(result) {
                            if (result) {
                              $('#loader').show();
                                 $.ajax({
                                        type: 'post',
                                        url: '" . Url::to([$url]) . "',
                                        data: 'id='+id,
                                        success: function(data) {

                                            var obj1 = $.parseJSON(data);
                                            if (obj1.status == 'success')
                                            {
                                                
                                                bootbox.alert({message:\"<div class='row'><div class='col-sm-2'><i class='fa fa-3x fa-info-circle text-primary'></i></div><div class='col-sm-10 padding-left-0'>\"+obj1.msg+\"</div></div>\",
                                                                callback: function () {  $.pjax.reload({container: '#" . $id . "'});  }});
                                               
                                                //$.snackbar({content: 'Record successfully deleted.', timeout: 8000, style: 'successbar'});
                                                $('#loader').hide();
                                            }
                                            else if (obj1.status == 'error'){
                                                bootbox.alert(\"<div class='row'><div class='col-sm-2'><i class='fa fa-3x fa-times-circle aria-hidden=\\\"true\\\"'></i></div><div class='col-sm-10 padding-left-0'>\"+obj1.msg+\"</div></div>\");
                                                //$.snackbar({content: 'Record is not deleted.', timeout: 8000, style: 'errorbar'});
                                                $('#loader').hide();
                                            }
                                        },
                                        error:function(data){
                                        $('#loader').hide();
                                                    //alert('Your data has not been submitted..Please try again');
                                                }
                            });
                            }
                        }
                    });
                    });
                });";
$this->registerJs($script, View::POS_END, 'delete-manager');
?>
