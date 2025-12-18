$(function () {

    $(document).ready(function () {
        $('.clientsLogoSecSlider').slick({
            slidesToShow: 4,
            slidesToScroll: 1,
            arrows: true,
            autoplay: true,
            responsive: [{
              breakpoint: 600,
              settings: {
                slidesToShow: 2,
                slidesToScroll: 1
              }
            },
            {
               breakpoint: 575,
               settings: {
                  arrows: false,
                  slidesToShow: 2,
                  slidesToScroll: 1
               }
            }]
        });
    });

    // FAQ's dropdowns
    $('.accordianQuestion').on('click', function () {
        $('.accordianAnswer').slideUp();
        $('.minusImg').removeClass('flex').hide();
        $('.plusImg').show();


        var $answer = $(this).next('.accordianAnswer');
        var $plusImg = $(this).find('.plusImg');
        var $minusImg = $(this).find('.minusImg');

        if ($answer.is(':visible')) {
            $answer.slideUp();
            $plusImg.show();
            $minusImg.removeClass('flex').hide();
        } else {
            $answer.slideDown();
            $plusImg.hide();
            $minusImg.addClass('flex').show();
        }
    });

    // mobileNavigation js
    $('.mobileNavigationOpen').click(function () {
        $('.mobileNavigation').fadeIn();
        $('.mobileNavigationBox').addClass('active');
        $('body').addClass('active');
    });
    $('.mobileNavigationClose').click(function () {
        $('.mobileNavigation').fadeOut();
        $('.mobileNavigationBox').removeClass('active');
        $('body').removeClass('active');
    });
});