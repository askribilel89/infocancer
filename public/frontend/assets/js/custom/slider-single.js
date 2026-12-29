
$('.items-slider-single').slick({
    slidesToShow: 1,
    slidesToScroll: 1,
    arrows: false,
    fade: true,
    lazyLoad: 'ondemand',
    asNavFor: '.items-slider-single-2'
});
$('.items-slider-single-2').slick({
    slidesToShow: 3,
    slidesToScroll: 1,
    asNavFor: '.items-slider-single',
    dots: true,
    centerMode: true,
    focusOnSelect: true
});
