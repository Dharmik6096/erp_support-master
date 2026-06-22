$(window).load(function () {
    var timezone = jstz.determine();
    //alert(timezone.name());
    $('#timezone').val(timezone.name());
    $('button').prop('disabled', false);
    //var tz =$('#timezone').val();
    //alert(tz);
});
$(document).ready(function () {
    if ($("form .error").length !== 0) {
        $("form input.error:first").focus();
        $("form input.error:first").parent('.form-group').addClass('is-active is-completed');
    }
    else
    {
        $(":input:first").focus();
    }

    $('.form-control').each(function () {
        if ($(this).val() != "") {
            $(this).parent().addClass("is-active is-completed");
        }
    });

    $(".form-control").on('focus', function () {
        $(this).parent().addClass("is-active is-completed");
    });

    $(".form-control").focusout(function () {
        if ($(this).val() === "")
            $(this).parent().removeClass("is-completed");
        $(this).parent().removeClass("is-active");
    });

    localStorage.removeItem('redirectionUrl');


    //alert(timezone.name());
    //console.log('hello');
    //console.log(timezone.name());
});