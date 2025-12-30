$(document).ready(function() {
    $('#img1').hide();
    $('#img1').fadeIn(6000);
});

//plug-in called slick slider, to use on purchase page
$(document).ready(function() {
    $(".slider").slick({
        autoplay: true,
        arrows: false,
        dots: true,
        responsive: [
            {
                breakpoint: 500,
                settings: {
                    slidesToShow: 3
                }
            }
        ]
    });
});

//plug in to hide the nav bar 5s after page loads, and reappears when it's hovered over
$(document).ready(function() {
    function hideNavbarAfterDelay() {
        setTimeout(function() {
            $('nav ul').fadeOut();}, 5000);
    }
    $('nav ul').hide();
    hideNavbarAfterDelay();
    $('nav').hover(
        function() {
            $('nav ul').stop().fadeIn();
        },
        function() {
            if (!$('nav ul').is(':animated') && !$('nav ul').is(':hidden')) {
                hideNavbarAfterDelay();
            }
        }
    );
});
