/*
 *  Document   : formsValidation.js
 *  Author     : pixelcave
 *  Description: Custom javascript code used in Forms Validation page
 */

var FormsValidation = function() {

    return {
        init: function() {
            /*
             *  Jquery Validation, Check out more examples and documentation at https://github.com/jzaefferer/jquery-validation
             */

            /* Initialize Form Validation */
            $('#form-validation').validate({
                errorClass: 'help-block animation-pullUp', // You can change the animation class for a different entrance animation - check animations page
                errorElement: 'div',
                errorPlacement: function(error, e) {
                    e.parents('.form-group > div').append(error);
                },
                highlight: function(e) {
                    $(e).closest('.form-group').removeClass('has-success has-error').addClass('has-error');
                    $(e).closest('.help-block').remove();
                },
                success: function(e) {
                    // You can use the following if you would like to highlight with green color the input after successful validation!
                    e.closest('.form-group').removeClass('has-success has-error'); // e.closest('.form-group').removeClass('has-success has-error').addClass('has-success');
                    e.closest('.help-block').remove();
                },
                rules: {
                    
					'val-notes': {
                        required: true
                    },
					'val-address': {
                        required: true
                    },
					
                    'val-phone': {
                        required: true
                    },
                    'val-media': {
                        required: true
                    },
					'val-activity': {
                        required: true
                    },
					'val-tasks': {
                        required: true
                    },
					'val-invoice': {
                        required: true
                    },	
					
                    'val-terms': {
                        required: true
                    }
                },
                messages: {     
					
					'val-phone': 'Please Enter a Phone No.',  
                    'val-notes': 'Please Enter a Notes',  
					'val-address': 'Please Enter a Address',  
					'val-terms': 'Please Enter a Terms',                    
                    'val-invoice': 'Please Enter a Invoice',
                    'val-tasks': 'Please Enter a Tasks',
                    'val-activity': 'Please Enter a Activity',
                    'val-media': 'Please Enter a Media',                    
                    'val-terms': 'You must agree to the service terms!'
                }
            });
        }
    };
}();