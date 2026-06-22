<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use webvimark\modules\UserManagement\models\User;
use yii\web\View;
use yii\helpers\Url;
use softark\duallistbox\DualListbox;

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
$title = Yii::$app->label->title('edit', 'user organization::') .' '. Yii::$app->general->getUserName($user->username);
$this->params['backUrl'] = Url::to([$backUrl]);
$button = Yii::$app->label->button('edit');

$this->title = Yii::t('app', $title);
?>
<div class="user-create">
    <div class="panel panel-main">
        <?php
        $form = ActiveForm::begin([
                    'id' => 'user-org',
                    'validateOnBlur' => false,
        ]);
        ?>
        <div class="panel-body">
            <div class="panel-subheading">
                <?php echo $form->errorSummary($model); ?>
                <div class="row">
                    <?php
                    echo $form->field($model, 'federation', [ 'options' => ['class' => 'form-group col-sm-12']])
                            ->widget(DualListbox::className(), [
                                'items' => $company['data'],
                                'clientOptions' => [
                                    'moveOnSelect' => false,
                                    'selectedListLabel' => FALSE,
                                    'nonSelectedListLabel' => FALSE,
                                    'filterPlaceHolder' => '',
                                ],
                    ]);
                    echo $form->field($model, 'union', [ 'options' => ['class' => 'form-group col-sm-12',]])
                            ->widget(DualListbox::className(), [
                                'items' => $party['data'],
                                'clientOptions' => [
                                    'moveOnSelect' => false,
                                    'selectedListLabel' => FALSE,
                                    'nonSelectedListLabel' => FALSE,
                                    'filterPlaceHolder' => '',
                                ],
                    ]);
                    echo $form->field($model, 'plant', [ 'options' => ['class' => 'form-group col-sm-12',]])
                            ->widget(DualListbox::className(), [
                                'items' => $plant['data'],
                                'clientOptions' => [
                                    'moveOnSelect' => false,
                                    'selectedListLabel' => FALSE,
                                    'nonSelectedListLabel' => FALSE,
                                    'filterPlaceHolder' => '',
                                ],
                    ]);
                    echo $form->field($model, 'mcc', [ 'options' => ['class' => 'form-group col-sm-12',]])
                            ->widget(DualListbox::className(), [
                                'items' => $mcc['data'],
                                'clientOptions' => [
                                    'moveOnSelect' => false,
                                    'selectedListLabel' => FALSE,
                                    'nonSelectedListLabel' => FALSE,
                                    'filterPlaceHolder' => '',
                                ],
                    ]);
                    ?>
                </div>        
            </div>
            <?= Html::hiddenInput('user_type', 1, ['id' => 'user_type']); ?>
        </div>
        <div class="pl5" shortcut="true" display_shortcut="false" hilight_shortcut="false">
            <?=
            Html::submitButton(Yii::t('app', 'Update'), ['class' => 'btn btn-effect-ripple btn-raised btn-primary'])
            ?>
            <?= Html::resetButton('Reset', ['class' => 'btn btn-primary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
<?php
$script = "
    setData();
    $('#tbluserorganizationmapping-federation').on('change',function(){          
        var codes = []; 
        $('#tbluserorganizationmapping-federation :selected').each(function(i, selected){ 
            codes[i] = $(selected).val(); 
        });
        var flag = 'company';
        var current = 'federation';
        var current_code = 1;
        var prev_code = 1;
        var next = 'union';
        setSequence(codes, flag, current, next, current_code, prev_code);           
    });
    
    $('#tbluserorganizationmapping-union').on('change',function(){          
        var codes = []; 
        $('#tbluserorganizationmapping-union :selected').each(function(i, selected){ 
            codes[i] = $(selected).val(); 
        });
        var flag = 'party';
        var current = 'union';
        var current_code = 2;
        var prev_code = 1;
        var next = 'plant';
        setSequence(codes, flag, current, next, current_code, prev_code);           
    });
    
    $('#tbluserorganizationmapping-plant').on('change',function(){          
        var codes = []; 
        $('#tbluserorganizationmapping-plant :selected').each(function(i, selected){ 
            codes[i] = $(selected).val(); 
        });
        var flag = 'plant';
        var current = 'plant';
        var current_code = 3;
        var prev_code = 2;
        var next = 'mcc';
        setSequence(codes, flag, current, next, current_code, prev_code);           
    });
    
    $('#tbluserorganizationmapping-mcc').on('change',function(){
        setData();
    });
    
    function setSequence(codes, flag, current, next, current_code, prev_code){
        $.ajax({
            type: 'post',
            url: '" . Url::to(['/organisation/tbl-organisation-master/get-org-sequence']) . "',    
            data: {'codes' : codes, 'flag' : flag},
            success: function(data) {
                var obj1 = $.parseJSON(data);
                if (obj1.status == 'success')
              {      
              var selected_array =  $('#tbluserorganizationmapping-'+next+' option:selected').map(function () {
                                        return this.value;
                                      }).get();
              $('#tbluserorganizationmapping-'+next+' option').remove();                        
              $('#tbluserorganizationmapping-'+next).bootstrapDualListbox('refresh', true);
                   var options='';              
                    $.each(obj1.data, function(index, value) {
                    if(jQuery.inArray(index,selected_array) == -1){   
                        options += '<option value=\"'+index+'\">'+value+'</option>';
                    }else{
                        options += '<option value=\"'+index+'\" selected>'+value+'</option>';
                    }
                    });   
                    $('#tbluserorganizationmapping-'+next).html(options);
                    $('#tbluserorganizationmapping-'+next).bootstrapDualListbox('refresh', true); 
                    $('#tbluserorganizationmapping-'+next).trigger('change');
                }
              setData();  
            },
            error:function(data){
                        //alert('Your data has not been submitted..Please try again');
                    }
    });
    }
    
function setData(){
    var selectedMcc =  $('#tbluserorganizationmapping-mcc :selected').length;
    var count = $('#tbluserorganizationmapping-mcc option').length;
    if(count > 0 && selectedMcc != 0){
        $('#user_type').val(4);
        if(selectedMcc==count){ 
            $('#user_type').val(3);
        }
    }else{
        var selectedPlant =  $('#tbluserorganizationmapping-plant :selected').length;
        var count = $('#tbluserorganizationmapping-plant option').length;
        if(count > 0 && selectedPlant != 0){
            $('#user_type').val(3);
            if(selectedPlant==count){ 
                $('#user_type').val(2);
            }
        }else{
            var selectedParty =  $('#tbluserorganizationmapping-union :selected').length;
            var count = $('#tbluserorganizationmapping-union option').length;
            if(count > 0 && selectedParty != 0){
                $('#user_type').val(2);
                if(selectedParty==count){ 
                    $('#user_type').val(1);
                }
            }else{
                $('#user_type').val(1);
            }
        }
    }
    
}        

";
$this->registerJs($script, View::POS_END, 'village-code');
?>