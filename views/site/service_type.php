<?php
/* @var $this JobTypeMasterController */
/* @var $model JobTypeMaster */

//$this->breadcrumbs=array(
//	'Service Type Masters'=>array('admin'),
//	'Create',
//);
//
//$this->menu=array(
//	array('label'=>'List JobTypeMaster', 'url'=>array('index')),
//	array('label'=>'Manage JobTypeMaster', 'url'=>array('admin')),
//);
?>

    <?php // $this->renderPartial('_form', array('model'=>$model)); ?>

<div>
    <?php
        /*$this->widget('application.extensions.flash.Flash', array(
           'keys'=>array('success','error'), 
           'htmlOptions'=>array('class'=>'flash'),
           )); */
    ?>
</div>
<?php // $this->renderPartial('_form_grid', array('dataProvider'=>$model->updateSearch(),'model'=>$model)); ?>

<a data-toggle="collapse" data-target="#collapseOne" 
   href="javascript:void(0)" class="btn btn-fab btn-raised btn-danger add myButton">
         <i id="arrow" class="mdi-content-add"></i>
</a>
<script>
$(".myButton").click(function () {
     /*$('.myButton').animate({  
  $('#arrow').toggleClass('mdi-content-clear mdi-content-add');
 }, 400, 'easeOutQuint'); */
    $('#arrow').toggleClass('mdi-content-clear mdi-content-add');
    //$('#myDiv').toggle(1000);
});
</script>