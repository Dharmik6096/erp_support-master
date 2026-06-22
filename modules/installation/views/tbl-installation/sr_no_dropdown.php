<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 *
 */

use yii\web\View;
use yii\helpers\Url;

$script = "
$(document).ready(function(){
               
    $(document).on('change','.product_codes', function() {
        var tr_key = $(this).closest('tr').attr('data-key');
        setSerialNo(tr_key);
    });

    $(document).on('change','#tblinstallation-installation_datetime,#tblinstallation-project_code,#tblinstallation-party_code', function() {
        fetchData();
    });

    $(document).on('change','.serial_no', function() {
        var tr_key = $(this).closest('tr').attr('data-key');
        var dataDate = $('option:selected', this).attr('data-date');
        var dataPeriod = $('option:selected', this).attr('data-period');
        $('#tblinstallationdetail-'+tr_key+'-warranty_period').val(dataPeriod);
        $('#tblinstallationdetail-'+tr_key+'-warranty_end_date').val(dataDate);
    });

    
    fetchData();
    function fetchData(){
        $('.product_codes').each(function(index) {
            var tr_key = $(this).closest('tr').attr('data-key');
            setSerialNo(tr_key);
        });
    }
    
    function setSerialNo(tr_key){

        var productCode = $('#tblinstallationdetail-'+tr_key+'-product_code').val();
        var instDetailCode = $('#tblinstallationdetail-'+tr_key+'-inst_detail_code').val();
        var partyCode = $('#tblinstallation-party_code').val();
        var projectCode = $('#tblinstallation-project_code').val();
        var installationDatetime = $('#tblinstallation-installation_datetime').val();

        $.ajax({
            url: '" . Url::to(['/inventory/tbl-dispatch/get-serial-no-warranty']) . "',
            type: 'POST',
            data: {'product_code':productCode,'party_code':partyCode,'project_code':projectCode,'inst_detail_code':instDetailCode,'installation_datetime':installationDatetime},
            success: function (response) {
                var data = JSON.parse(response);
                if(data.output != null){
                    $('#sr_no_'+tr_key).html(data.output);
                    $('#sr_no_'+tr_key).trigger('change');
                }
            },
        });
    }

});";
$this->registerJs($script, View::POS_END, 'sr_no_warranty_info');
?>
