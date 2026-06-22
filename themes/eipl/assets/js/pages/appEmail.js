/*
 *  Document   : appEmail.js
 *  Author     : pixelcave
 *  Description: Custom javascript code used in Email Center page
 */

var AppEmail = function() {
    //alert('hey');
    return {
        init: function() {
            
            // Choose one of the highlight classes for the message list rows: 'active', 'success', 'warning', 'danger'
            var rowHighlightClass = 'warning';
           
            /* Add/Remove row highlighting on checkbox click */
            $('tbody input:checkbox').click(function() {
                var checkedStatus   = $(this).prop('checked');
                var tableRow        = $(this).closest('tr');

                if (checkedStatus) {
                    tableRow.addClass(rowHighlightClass);
                } else {
                    tableRow.removeClass(rowHighlightClass);
                }
            });

            /* Show/Hide Message view - Just for preview */
            var inboxList = $('#message-list-form');
            var inboxView = $('#message-view');
            
                //alert(inboxList.find('h4 > a').length);
                
            inboxList.find('h4 > a').live('click', function(){
                //alert('test1');
                inboxList
                    .removeClass('animation-fadeInQuick2Inv')
                    .addClass('display-none');

                inboxView
                    .removeClass('display-none')
                    .addClass('animation-fadeInQuick2');
            });
            //alert(inboxList.toSource());
            inboxView.find('#message-view-back').on('click', function(){
                $("#msgbody").empty();
                inboxView
                    .removeClass('animation-fadeInQuick2')
                    .addClass('display-none');

                inboxList
                    .removeClass('display-none')
                    .addClass('animation-fadeInQuick2Inv');
            });
        }
    };
}();
