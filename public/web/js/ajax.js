$.ajaxSetup({
    headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    },
});

$(document).ready(function() {
    let success = $('#success_flash_msg').text().trim();
    if (success.length > 0) {
        successMsg("Success", success);
    } else {
        let error = $('#error_flash_msg').text().trim();
        if (error.length > 0) {
            errorMsg("Error", error);
        }
    }
});


$('#commentform').on('submit', function(e) {
    e.preventDefault();
    // var formdata = new FormData($(this)[0]);
    var formdata = new FormData(this);
    var url = $(this).attr('action');
    $.ajax({
        url: url,
        type: 'Post',
        cache: false,
        contentType: false,
        processData: false,
        data: formdata,
        success: function(data) {
            // console.log(data);
            if (data.success) {
                successMsg("Success", data.msg);
                getCommentTemplate(data.data);
                // successMsg("Success", data.msg);
                // $('#comment_text_area').val('');
                $('.comments_count').each(function() {
                    $(this).text(parseInt($(this).text()) + 1);
                });      
                $(this).trigger('reset');
            } else {
                errorMsg("Error", data.msg);
            }
        }

    });
});

$('#reviewform').on('submit', function(e) {
    e.preventDefault();
    // var formdata = new FormData($(this)[0]);
    var formdata = new FormData(this);
    var url = $(this).attr('action');
    $.ajax({
        url: url,
        type: 'Post',
        cache: false,
        contentType: false,
        processData: false,
        data: formdata,
        success: function(data) {
            // console.log(data);
            if (data.success) {
                successMsg("Success", data.msg);
                getCommentTemplate(data.data);
                // successMsg("Success", data.msg);
                // $('#comment_text_area').val('');
                $('.comments_count').each(function() {
                    $(this).text(parseInt($(this).text()) + 1);
                });      
                $(this).trigger('reset');
            } else {
                errorMsg("Error", data.msg);
            }
        }

    });
});


function getCommentTemplate(data) {
    var avatar = data.avatar;
    var name = data.name;
    var date = data.date;
    var comment = data.comment;
    var template = $("#comment_template").clone(true, true);
    template.attr("id", null);
    template.find('#temp_img').attr("src", avatar);
    template.find('#temp_name').text(name);
    template.find('#temp_date').text(date);
    template.find('#temp_comment').html(comment);
    template.removeClass('d-none');
    template.appendTo("#comment_list_body");
}




$('.cart_ajax_form').on('submit', function(e) {
    e.preventDefault();
    var formbody = $(this);
    var formdata = new FormData(formbody[0]);
    var item_id = formbody.attr('item_id');
    var url = formbody.attr('action');
    var hide = formbody.hasClass('hideItem');
    var span_text = formbody.find('.cart_btn_text_' + item_id);

    showSpinner(item_id);

    $.ajax({
        url: url,
        type: 'Post',
        cache: false,
        contentType: false,
        processData: false,
        data: formdata,
        success: function(data) {
            if (data.success) {
                successMsg("Success", data.msg);
                $('.cart_btn_text_' + item_id).text(data.title);
                $('.cart_btn_' + item_id).attr('title', data.title);

                if (hide) {
                    $('.cartItem_' + item_id).addClass('d-none');
                }
                // if (data.action_type == 'add') {
                $('.product_qty_control#qty_input_' + item_id).attr('cart_item_id', data.cart_item_id);
                $('.quantity_input_' + item_id).val(data.item.quantity);
                $('.product_cart_item_quantity_' + item_id).val(data.item.quantity);
                $('.dish_total_price_' + item_id).html(data.item.total);
                if (formbody.find('.useIcons').length > 0) {
                    if (data.action_type == 'remove') {
                        span_text.html('<i class="fas fa-shopping-cart"></i>');
                    } else {
                        span_text.html('<i class="fas fa-shopping-cart cart_added"></i>');
                    }
                }
                // }
            } else {
                errorMsg("Error", data.msg);
            }

            updateCartIcons();
            updateCart(data.cart);
            hideSpinner(item_id);
        }

    });
});

$('.cart_icon').on('click', function(e) {
    e.preventDefault();
    var item_id = $(this).attr('item_id');
    var form = $('#cart_action_form_' + item_id);
    form.trigger('submit');
});

updateCartIcons();

function updateCartIcons() {
    jQuery.each($('.cart_icon'), function() {
        var item_id = $(this).attr('item_id');
        var form = $('#cart_action_form_' + item_id);
        var button = form.find('.cart_btn_' + item_id);
        var span_text = form.find('.cart_btn_text_' + item_id);
        $(this).attr('title', button.attr('title'));
        $(this).html(span_text.html());
    });
}


function updateCart(cart) {
    var count = cart.quantity,
        price = cart.price,
        discount = cart.discount,
        total = cart.total;

    $('.cart_count').text(count);
    $('.cart_price').text(price);
    $('.cart_discount').text(discount);
    $('.cart_total').text(total);

    if (count < 1) {
        $('#has_cart_items').addClass('d-none');
        $('#no_cart_item').removeClass('d-none');
    }
}

function showSpinner(item_id) {
    $('.cart_btn_' + item_id).attr('disabled', true);
    $('.cart_btn_spinner_' + item_id).removeClass('d-none');
}



function hideSpinner(item_id) {
    $('.cart_btn_' + item_id).removeAttr('disabled');
    $('.cart_btn_spinner_' + item_id).addClass('d-none');
}
$('.product_qty_control').on('change', function() {
    var target = $(this).attr('data-target');
    var item_id = $(this).attr('item_id');
    var quantity = $(this).val();
    var update = $(this).hasClass('updateItemProduct');
    var updateTarget = $(this).attr('product-target');
    $(target).val(quantity);


    var form = $('#quantity_form_' + item_id);
    var url = form.attr('action');
    var formdata = new FormData(form[0]);
    formdata.append('product_id', item_id);

    $.ajax({
        url: url,
        type: 'Post',
        cache: false,
        contentType: false,
        processData: false,
        data: formdata,
        success: function(data) {
            if (data.success) {
                if (data.msg.length > 0) {
                    successMsg("Success", data.msg);
                }
                // if (update) {
                $(updateTarget).html(data.item.total);
                // }
            } else {
                errorMsg("Error", data.msg);
            }
            updateCart(data.cart);

        }
    });

    $('.input-group.input-spinner').css('z-index', '1');

});


$('.quantity_minus_btn').on('click', function() {
    updateQuantityInputValue($(this).attr('data-target'), false);
});


$('.quantity_plus_btn').on('click', function() {
    updateQuantityInputValue($(this).attr('data-target'), true);
});


function updateQuantityInputValue(target, add) {
    var item = $(target);
    var quantity = parseInt(item.val());
    var min = parseInt(item.attr('min'));
    var max = parseInt(item.attr('max'));
    console.log(max);
    if (quantity > min && !add) {
        item.val(quantity - 1);
    }
    if (add) {
        item.val(quantity + 1);
    }
    item.trigger('change');

}
$('.select_address_input').on('change', function() {
    $('.selected_address').val($(this).val());
});



$('.address_card').on('click', function() {
    $(this).find('.select_address_input').prop('checked', true).trigger('change');
});



// Dish Comment Start

$('#dish_comment_form').on('submit', function(e) {
    e.preventDefault();
    var formdata = new FormData($(this)[0]);
    var url = $(this).attr('action');
    $.ajax({
        url: url,
        type: 'Post',
        cache: false,
        contentType: false,
        processData: false,
        data: formdata,
        success: function(data) {
            console.log(data);
            if (data.success) {
                getCommentTemplate(data.data);
                successMsg("Success", data.msg);
                $('#comment_text_area').val('');
            } else {
                errorMsg("Error", data.msg);
            }
        }

    });
});


function getDishCommentTemplate(data) {
    var avatar = data.avatar;
    var name = data.name;
    var date = data.date;
    var comment = data.comment;
    var template = $("#comment_template").clone(true, true);
    template.attr("id", null);
    template.find('#temp_img').attr("src", avatar);
    template.find('#temp_name').text(name);
    template.find('#temp_date').text(date);
    template.find('#temp_comment').html(comment);
    template.removeClass('d-none');
    template.appendTo("#comment_list_body");
}


$(".rate_dish i").on("click" , function(){
    let clickedVal = $(this).attr("data-rating");
    $("#dish_review_input").val(clickedVal);
    jQuery.each($(".rate_dish i") , function(){
        let curVal = $(this).attr("data-rating");
        if(clickedVal >= curVal){
            $(this).removeClass("far");
            $(this).addClass("fas");
        }
        else{
            $(this).removeClass("fas");
            $(this).addClass("far");
        }
    });
});



$(".selected_days_label").on("click" , function(){
    let target = $("#"+$(this).attr("for"));
    let selected = [];
    if(target.attr("prop") == "true"){
        target.attr("prop" , false);
    }
    else{
        target.attr("prop" , true);
    }
    jQuery.each($(".select_days") , function(){
        let checked = $(this).attr("prop");
        console.log(checked)
        if(checked == "true"){
            selected.push($(this).val());
        }
    });
    $("#available_days_input").val(selected.toString());

});



$(".loadLocationOptions").on("change" , function(){
    let url = $(this).attr('url')+'/'+$(this).val();
    let target = $($(this).attr('data-target'));
    getLocationData(url , target);

})


function getLocationData(url, targetElement, method = "GET"){
    $.ajax({
        url: url,
        type: method,
        cache: false,
        contentType: false,
        processData: false,
        success: function(data) {
            console.log(data);
            if (data.success) {
                targetElement.empty()
               jQuery.each(data.data , function(index){
                    let item = data.data[index];
                    targetElement.append('<option value="'+ item.id +'">'+ item.name +'</option>');
               });
            }
        }

    });
}




$('#chefApplyForm').on('submit', function(e) {
    e.preventDefault();
    let message = $(this).find("#messageBody");
    var formdata = new FormData($(this)[0]);
    var url = $(this).attr('action');
    message.addClass("d-none");
    $.ajax({
        url: url,
        type: 'Post',
        cache: false,
        contentType: false,
        processData: false,
        data: formdata,
        success: function(data) {
            if (data.success) {
                message.addClass("alert-success");
                message.removeClass("alert-danger");
            } else {
                message.removeClass("alert-success");
                message.addClass("alert-danger");
            }
            message.find("#messageText").html(data.msg);
        },
        error: function(error){
            message.removeClass("alert-success");
            message.addClass("alert-danger");
            message.find("#messageText").html(error.responseJSON.msg);
        }
    });
    message.removeClass("d-none");
});

$('#agentApplyForm').on('submit', function(e) {
    e.preventDefault();
    let message = $(this).find("#messageBody");
    var formdata = new FormData($(this)[0]);
    var url = $(this).attr('action');
    message.addClass("d-none");
    $.ajax({
        url: url,
        type: 'Post',
        cache: false,
        contentType: false,
        processData: false,
        data: formdata,
        success: function(data) {
            if (data.success) {
                message.addClass("alert-success");
                message.removeClass("alert-danger");
            } else {
                message.removeClass("alert-success");
                message.addClass("alert-danger");
            }
            message.find("#messageText").html(data.msg);
        },
        error: function(error){
            message.removeClass("alert-success");
            message.addClass("alert-danger");
            message.find("#messageText").html(error.responseJSON.msg);
        }
    });
    message.removeClass("d-none");
});


// $('#creditCardInput').on('keyup', function(e) {
//     $(this).val(cc_format($(this).val()));
// });


// function cc_format(value) {
//     var parts = []

//     let body = split('',value);

//     for (i=0, .length; i<len; i+=4) {
//         parts.push(match.substring(i, i+4))
//     }

//     if (parts.length) {
//         return parts.join(' ')
//     } else {
//         return value
//     }
// }
