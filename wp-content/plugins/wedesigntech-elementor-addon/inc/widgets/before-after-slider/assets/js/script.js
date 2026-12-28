(function ($) {

  const wdtBeforeAfterSlideWidgetHandlers = function($scope, $) {


    const slider = document.getElementById("wdt_before_after_slider");
    slider.addEventListener("input", function () {
    const frontImage = document.querySelector(".wdt-foreground-img");
    // Change the front image's clip-path based on range input's value
    frontImage.style.clipPath = `polygon(0 0, ${this.value}% 0, ${this.value}% 100%, 0% 100%)`;
    });

    
    // $(window).load(function() {
    //   $(".wdt-slider-button").css("left", `calc(50% - 0px)`);
    // });

    // var element_scope = $scope.find('.wdt-before-after-slider-container');

    // $.each(element_scope, function() {

    //   var element = $(this);
    //   var element_div = element.find('input');
    //   var element_id = element_div.attr('id');

    //   $("#"+element_id).on("input change", (e) => {
    //     const BeforeAfterSlider = e.target.value;
    //     element.find(".wdt-foreground-img").css("width", `${BeforeAfterSlider}%`);
    //     element.find(".wdt-slider-button").css("left", `calc(${BeforeAfterSlider}% - 18px)`);
    //   });

    // });

    return  wdtBeforeAfterSlideWidgetHandlers;
  }

  document.querySelector('#wdt-before-after-scrollable').addEventListener('wheel', preventScroll, {passive: false});

  function preventScroll(e){
      e.preventDefault();
      e.stopPropagation();

      return false;
  }

  $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction('frontend/element_ready/wdt-before-after-slider.default', wdtBeforeAfterSlideWidgetHandlers);
  });


})(jQuery);
