jQuery(document).ready(function ($) {
    $('#downloadpdf').click(function () {
        $.ajax({
            type: 'POST',
            url: ajaxurl, // WordPress AJAX URL
            data: {
                action: 'custom_php_function_action'
            },
            success: function (response) {
                // Handle the response data from the PHP function
                console.log(response);
            }
        });
    });
});
