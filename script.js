$(document).ready(function(){
    $('.side-icon').click(function(){
        $('.message-popup').show();
    });
    $('.form-close').click(function(){
        $('.message-popup').hide();
    });



    $(document).mouseup(function(e){
        var wrapper = $('.message-wrapper');
        var form = $('.message-popup');

        if(!wrapper.is(e.target) && wrapper.has(e.target).length === 0){
            form.hide();
        }
    })
})



