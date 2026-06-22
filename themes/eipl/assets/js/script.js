var initDepdropMs;
(function ($) {
    initDepdropMs = function (id, text, val) {
        var $s2 = $('#' + id), $s2cont = $('#' + id).parent('.form-group'), ph = '...';

        $s2.on('depdrop.beforeChange', function () {
            $s2.find('option').attr('value', ph).html(text);
            $s2.val(ph);
            $s2.multiselect('select', ph);
            $s2cont.removeClass('kv-loading').addClass('kv-loading');
        }).on('depdrop.afterChange', function (event, id, value) {
            $s2.multiselect('rebuild');
            if (value != '')
            {
                $s2.multiselect('enable');
            } else
            {
                $s2.multiselect('disable');
            }
            if (JSON.parse(val) != null)
            {
                $s2.multiselect('select', JSON.parse(val), true);
            }
            $s2cont.removeClass('kv-loading');
        });
    };
    $(document).ready(function () {
        $('.navbar-fixed-top .toggle_menu').trigger('click');
        var pageloader = $("#pageloader");
        pageloader.liveloader({
            bgcolor: '#EEEEEE',
            bordercolor: '#607D8B',
            color: '#607D8B',
            faspeed: 'slow',
            fafont: 'spinner',
            faeffect: 'spin',
            fasize: 'fa-4x'
        });
        var num;
        var $tds;
        var tdsx = $("table.kv-grid-table").not('.allowAllData').children('tbody').children('tr:first-child').children('td').length;
        $("table.kv-grid-table").each(function (i, t) {
            $tds = $("td", t);
            num = $tds.length;
            if (tdsx > 1) {
                for (var i = tdsx; i < num; i++) {
                    var t = $tds.eq(i).text();
                    if ($tds.eq(i).text().length > 20 && $tds.eq(i).html().indexOf('<div') < 0)
                    {
                        $tds.eq(i).text(t.substr(0, 20) + '...');
                        $tds.eq(i).attr("title", t);
                    }

                }
            }

        });

    });

    $('.image-popup-no-margins').magnificPopup({
        type: 'image',
        closeOnContentClick: true,
        closeBtnInside: false,
        fixedContentPos: true,
        mainClass: 'mfp-no-margins mfp-with-zoom', // class to remove default margin from left and right side
        image: {
            verticalFit: true
        },
        zoom: {
            enabled: true,
            duration: 300 // don't foget to change the duration also in CSS
        }
    });

    $('input.form-control').on('focus', function () {
        $(this).removeClass('empty');
    });

    $('input.form-control').on('blur', function () {
        if ($(this).val() === null || $(this).val() == "undefined" || $(this).val() === "") {
            $(this).addClass("empty");
        }
    });

    $('.number_input').keypress(function (e) {
        var keyVal = String.fromCharCode(e.which);
        if (isNaN(keyVal) && keyVal != '.') {
            return false;
        }
    });

    $('.multi_email').keypress(function (e) {
        var exist_email = $(this).val();
        var keyVal = String.fromCharCode(e.which);
        if (keyVal == ',' && exist_email.substr(-1, 1) == ',') {
            return false;
        }
    });

    $('#jquery_back_btn').on('click', function () {
        var goBackCount = -1;
        if (document.referrer == window.location.href) {
            goBackCount = -2;
        }
        window.history.go(goBackCount);
    });

    $('form').on('beforeValidate', function () {
        $('button[button = "save"]').prop('disabled', true);
    });

    $('form').on('afterValidate', function () {
        if ($('form').attr('id') != 'jasper-report-form') {
            var len = $('form').find('.error').length;
            if (len >= 1) {
                $('button[button = "save"]').prop('disabled', false);
            } else {
                $('button[button = "save"]').prop('disabled', true);
                $('#pageloader').show();
                $('#loadercontent').show();
            }
        }
    });

    $('a.submit_btn').click(function () {
        $('#pageloader').show();
        $('#loadercontent').show();
    });


    $('form').on('submit', function (e) {
        var type = $(this).attr('method');
        if (type.toLowerCase() === 'get')
        {
            $(this).find('input[name=q]').remove();
            encryptData($(this));
            $(this).unbind().submit();
        }
    });
    $(document).on('submit', 'form[data-pjax]', function (event) {
        $(this).find('input[name=q]').remove();
        encryptData($(this));
        $.pjax.submit(event, '.grid-content');
    });
    function encryptData(frm)
    {
        var olddata = false;
        if (frm.parents('.grid-search').length == 0)
        {
            var searchfrm = $('.grid-search form');
            olddata = searchfrm.serialize();
        }
        var formString = frm.serialize();
        if (olddata !== false && olddata != '')
        {
            formString = olddata + '&' + formString; // All data in one String.
        }
        $.each(SearchParam, function (index, value) {
            formString = index + '=' + value + '&' + formString;
        });
        var encrypted = window.btoa(formString);
        encrypted = Base64UrlEncode(encrypted);
        $('<input>').attr({
            type: 'hidden',
            id: 'qstr',
            name: 'q'
        }).appendTo(frm);
        $('#qstr').val(encrypted);
        frm.find('select').not($('#qstr')).attr('disabled', 'disabled');
        frm.find('input').not($('#qstr')).attr('disabled', 'disabled');
    }
    function Base64UrlEncode(s)
    {
        s = s.split('=')[0]; // Remove any trailing '='s
        s = s.replace('+', '-'); // 62nd char of encoding
        s = s.replace('/', '_'); // 63rd char of encoding
        return s;

    }
    var specialDecimalKeys = new Array();
    specialDecimalKeys.push(8);
    $(".number-validate").bind("keypress", function (e) {
        var keyCode = e.which ? e.which : e.keyCode;
        var ret = ((keyCode >= 48 && keyCode <= 57) || (specialDecimalKeys.indexOf(keyCode) != -1) || keyCode == 9 || keyCode == 46);
        return ret;
    });

    $(".psd_validate").bind("keypress", function (e) {
        var keyCode = e.which ? e.which : e.keyCode;
        var ret = ((keyCode >= 65 && keyCode <= 90) || (keyCode >= 97 && keyCode <= 122) || keyCode == 32);
        return !ret;
    });

    $(document).on('click', '.exportToExcel', function (e) {
        e.preventDefault();
        var tableId = $(this).attr('data-tableId');
        var extenstion = $(this).attr('data-extension');
        var fileName = $(this).attr('data-fileName');
        var hasActions = $(this).attr('data-hasActions');
        var dataToExport = $(this).attr('data-jsonData');
        dataToExport = JSON.parse(dataToExport);


//        var worksheet = XLSX.utils.json_to_sheet(dataToExport);
//        var workbook = {Sheets: {'data': worksheet}, SheetNames: ['data']};
//        const bufferData = XLSX.write(workbook, {bookType: 'xlsx', type: 'array'});
//        const data = new Blob([dataToExport], {
//            type: 'application/vnd.ms-excel'
//        });
//        console.log(data);
////        var FileSaver = require('file-saver');
//        saveAs(data, 'test.xlsx');
//        console.log(FileSaver);
//        exportTableToExcel(tableId, fileName + '.' + extenstion, hasActions);


        var csv = [];
        var i = 0;
        $.each(dataToExport, function (k, v) {
            var row = [];
            if (i == 0) {
                for (const key in v) {
                    row.push({
                        "text": key
                    });
                }
                csv.push(row);
            }
            i++;
            var row = [];
            for (const key in v) {
                var str = '';
                if (v[key] != undefined && v[key] != null) {
                    str = v[key];
                }
                row.push({
                    "text": str
                });
            }
            csv.push(row);
        });
//        console.log(csv);
        var tableData = [
            {
                "sheetName": "Sheet1",
                "data": csv
            }
        ];
        var options = {
            fileName: fileName
        };
        Jhxlsx.export(tableData, options);
//        console.log(csv);
        return false;
        $.each(dataToExport, function (k, v) {
            var row = [];
            var max_length = 0;
            if (i == 0) {
                for (const key in v) {
                    var max_length = 0;
                    var str = '';
                    if (key != undefined && key != null) {
                        str = key;
                        str = str.replace(/\n/g, ",");
                    }
                    max_length = (str.length > max_length) ? str.length : max_length;
                    row.push(str.padEnd(max_length, ' '));
                }
                csv.push(row.join("\t"));
                row = [];
            }
            for (const key in v) {
                var max_length = 0;
                var str = '';
                if (v[key] != undefined && v[key] != null) {
                    str = v[key];
                    str = '\0' + str;
                    str = str.replace(/\n/g, ",");
                }
//                str = '\0' + str;
                max_length = (str.length > max_length) ? str.length : max_length;
                row.push(String("\u0000" + (str.padEnd(max_length, ' ').toString())));
            }
            i++;
            csv.push(row.join("\t"));
        });
        var final_content = csv.join("\n");
        downloadCSV(final_content, fileName + '.' + extenstion);
    });

    function exportTableToExcel(tableID, filename = '', hasActions = 'No') {
        var csv = [];
        var rows = document.querySelectorAll("table#" + tableID + " tr");

        for (var i = 0; i < rows.length; i++) {
            var max_length = 0;
            var row = [], cols = rows[i].querySelectorAll("td, th");
            var m = 0;
            for (var j = 0; j < cols.length; j++) {
                m = m + 1;
                var max_length = 0;
                var elem = document.querySelectorAll('table tbody tr td:nth-child(' + m + ')');
                for (var p = 0; p < elem.length; p++) {
                    max_length = elem[p].innerText.length > max_length ? elem[p].innerText.length : max_length;
                }
                if (j != 0) {
                    if (hasActions == 'No' || j < (cols.length - 1)) {
                        var text = cols[j].innerText;
                        row.push(text.padEnd(max_length, ' '));
                    }
                }
            }

            csv.push(row.join("\t"));
        }
        var final_content = csv.join("\n");
//        printReport(final_content);
        downloadCSV(csv.join("\n"), filename);
    }

    function downloadCSV(csv, filename) {
        var csvFile;
        var downloadLink;

        // CSV file
        csvFile = new Blob([csv], {type: "text/txt"});

        // Download link
        downloadLink = document.createElement("a");

        // File name
        downloadLink.download = filename;

        // Create a link to the file
        downloadLink.href = window.URL.createObjectURL(csvFile);

        // Hide download link
        downloadLink.style.display = "none";

        // Add the link to DOM
        document.body.appendChild(downloadLink);

        // Click download link
        downloadLink.click();
    }
})(jQuery);


