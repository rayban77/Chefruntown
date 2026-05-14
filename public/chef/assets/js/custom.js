
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

let pageDishImageMetadata = '';


$(document).on('submit', '#chefApplyForm', function(e) {
    e.preventDefault();

    var id = $(this).val();
    var url = $(this).attr('action');
    var method = $(this).attr('method');
    var formdata = new FormData($(this)[0]);

    $.ajax({
        url: url,
        type: method,
        cache: false,
        contentType: false,
        processData: false,
        data: formdata,
        success: function(data) {
            console.log(data);
            if (data.success) {
                successMsg("Success", data.msg);
                $('#formArea').addClass('d-none');
                $('#responseArea').removeClass('d-none');
            } else {
                errorMsg("Error", data.msg);
            }
        }
    });
});



$(document).on('change', '#add_food_form #regions', function(e) {
    e.preventDefault();
    var id = $(this).val();
    var url = $('option:selected', this).attr('data-url');
    console.log(url);
    $.ajax({
        url: url,
        type: 'Get',
        cache: false,
        contentType: false,
        processData: false,
        data: null,
        success: function(data) {
            $('#add_food_form #food_cats').html('<option value="" disabled selected> Select Category</option>');
            jQuery.each(data, function() {
                var data = this;
                $('#add_food_form #food_cats').append('<option value="' + data.id + '" min="' + data.lowest + '" max="' + data.highest + '" >' + data.name + '</option>');
            });
        }
    });
});


$(document).on('change', '#add_food_form #food_cats', function(e) {
    let selected = $('option:selected', this);
    let min = selected.attr("min");
    let max = selected.attr("max");
    $("#categoryPriceInput").attr("min" , min);
    $("#categoryPriceInput").attr("max" , max);
    $("#priceRange").html("$("+min+" - "+max+")");
});








$('#comment_form').on('submit', function(e) {
    e.preventDefault();
    var formdata = new FormData(this);
    $.ajax({
        url: "/make-comment",
        type: "POST",
        cache: false,
        contentType: false,
        processData: false,
        data: formdata,
        success: function(data) {
            $('#comment_field').val('');
            console.log(data);

            if (data.comment_id == null) {
                $('#comment_list').append(
                    '<div class="" id="comment-' + data.id + '"><div class="authour authour-2"><div class="authour-img authour-img-2">' +
                    '<img src="' + data.avatar + '" alt="author-bg" /></div>' +
                    '<div class="author-bg"><h4>' + data.user_name + '<span><a href="#comment_header" class="reply_comment" id="' + data.id + '" commentor="' + data.user_name + '"><i class="fa fa-reply"></i> Reply</a></span> ' +
                    '<span>Posted: ' + data.post_date + '</span></h4>' +
                    '<p class="text">' + data.comment + '</p></div>' +
                    '<div class="" id="comment_reply-' + data.id + '"></div>'
                );
            } else {
                console.log('data');

                $('#comment_reply-' + data.id).append(
                    '<div class="authour authour-2 authour-3"><div class="authour-img authour-img-2">' +
                    '<img src="' + data.avatar + '" alt="author-bg" /></div>' +
                    '<div class="author-bg"><h4>' + data.user_name + '<span><i class="fa fa-reply"></i> Reply</span>' +
                    '<span>Posted: ' + data.post_date + '</span></h4>' +
                    '<p class="text">' + data.comment + '</p></div>'
                );
            }


            $('.comment_count').each(function() {
                $(this).text(parseInt($(this).text()) + 1);
            });
        }
    });
});

$('.event_countdown').each(function() {

    var id = $(this).attr('id');
    var timeout = $(this).attr('time_out');

    // Set the date we're counting down to
    var countDownDate = new Date(timeout).getTime();

    // Update the count down every 1 second
    var x = setInterval(function() {

        // Get today's date and time
        var now = new Date().getTime();

        // Find the distance between now and the count down date
        var distance = countDownDate - now;

        // Time calculations for days, hours, minutes and seconds
        var days = Math.floor(distance / (1000 * 60 * 60 * 24));
        var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        var seconds = Math.floor((distance % (1000 * 60)) / 1000);

        $('#countdown_days_' + id).text(days);
        $('#countdown_hours_' + id).text(hours);
        $('#countdown_minutes_' + id).text(minutes);
        $('#countdown_secs_' + id).text(seconds);

        // If the count down is finished, write some text
        if (distance < 0) {
            clearInterval(x);
            document.getElementById("demo").innerHTML = "EXPIRED";
        }
    }, 1000);

});

$('.limit_50').each(function() {
    var text = $(this).text();
    console.log(text);
    $(this).html(text.substr(0, 50));
    $(this).css('display', 'block');
});


$('.limit_100').each(function() {
    var text = $(this).text();
    console.log(text);
    $(this).html(text.substr(0, 100));
    $(this).css('display', 'block');
});


$(document).on('click', '.reply_comment', function() {
    var id = $(this).attr('id');
    var name = $(this).attr('commentor');
    $('#comment_id').val(id);
    $('#commentor_name').text(name);
    $('#reply_info').css('display', 'block');
});





$(document).on('click', '#filterImagesBtn', function(e) {
    e.preventDefault();
    // var id = $(this).val();
    var url = $(this).attr('action');
    let searchKeyword = $("#filterImagesInput").val();
    loadNewDishImages(url+'?searchKeyword='+searchKeyword);
});

function loadNewDishImages(url , appendToExisting = false){
    var method = "GET";
    $.ajax({
        url: url,
        type: method,
        cache: false,
        contentType: false,
        processData: false,
        success: function(data) {
            if (data.success) {
                pageDishImageMetadata = data.data.paginated_meta;
                let imgList = $("#filterImagesList");
                if(!appendToExisting){
                    imgList.empty();
                }
                populateDishImageList(imgList , data.data.data);
               
            } else {
                errorMsg("Error", data.msg);
            }
        }
    });
}


function populateDishImageList(imgList, data){
    let count = 0
    jQuery.each(data , function(index){
        count++;
        currData = data[index];
        let item = '<div class="col-md-3 dish_image_item_area" item_id="'+ currData.id +'" is_selected="0"><d class="overlay d-none"></d><div class="dish_image_item" style="background-image: url('+ currData.image +');"></div></div>';
        imgList.append(item);
    });
    if(count > 0){
        $(".hasDishImages").removeClass('d-none');
        $(".noDishImages").addClass('d-none');
    }
    else{
        $(".hasDishImages").addClass('d-none');
        $(".noDishImages").removeClass('d-none');
    }
}

$(document).on("ready" ,function () {
    let isBottom = $("#filterImagesList").on('scroll', check_scroll);
    if(isBottom && pageDishImageMetadata != ''){
        let pagination = pageDishImageMetadata.paginated_meta;
        let currPage = pagination.current_page;
        let lastPage = pagination.last_page;
        let nextPage = parseInt(currPage) + 1;
        if(lastPage > currPage && nextPage != '' && nextPage > currPage){
            var url = $(this).attr('action');
            let searchKeyword = $("#filterImagesInput").val();
            loadNewDishImages(url+'?searchKeyword='+searchKeyword+'&page='+nextPage , true);
        }
    }
});

function check_scroll(e) {
    var elem = $(e.currentTarget);
    if (elem[0].scrollHeight - elem.scrollTop() == elem.outerHeight()) {
        return true
    }
    return false;
}



$(document).on('click', '.dish_image_item_area', function(e) {
    let key = "is_selected";
    e.preventDefault();
    var selected = $(this).attr(key);
    console.log(selected);
    if(selected == "1"){
        $(this).attr(key , "0");
        $(this).find('.overlay').addClass('d-none');
    }
    else{
        $(this).attr(key , "1");
        $(this).find('.overlay').removeClass('d-none');
    }
    let ids = [];
    jQuery.each($(".dish_image_item_area") , function(){
        let item_id = $(this).attr("item_id");
        let isSelected = $(this).attr(key);
        if(isSelected == "1"){
            ids.push(item_id);
        }
    });
    $(".imagesInput").val(ids.toString());
});
