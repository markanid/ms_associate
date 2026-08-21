function initBannerSlideshow() {
    var $root = $('#banner-slideshow');
    var $slides = $root.find('[data-banner-slide]');
    var $copies = $root.find('[data-banner-copy]');
    var currentSlide = 0;

    if ($root.length === 0 || $slides.length === 0 || $root.data('banner-initialized')) {
        return;
    }

    $root.data('banner-initialized', true);

    function activateSlide(index) {
        $slides.removeClass('active').addClass('preparing');
        $copies.removeClass('active');

        $slides.eq(index).removeClass('preparing').addClass('active');
        $copies.eq(index).addClass('active');
        currentSlide = index;
    }

    activateSlide(0);

    if ($slides.length > 1) {
        window.setInterval(function() {
            activateSlide((currentSlide + 1) % $slides.length);
        }, 6000);
    }
}

$(document).ready(function() {
    initBannerSlideshow();
});
