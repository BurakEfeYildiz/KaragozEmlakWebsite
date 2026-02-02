/**
 * Main JavaScript - Karagöz Emlak & Dekorasyon
 * Bootstrap 5 versiyonu
 */

(function ($) {
    "use strict";

    // Preloader
    $(window).on('load', function () {
        if ($('#preloader').length) {
            $('#preloader').delay(100).fadeOut('slow', function () {
                $(this).remove();
            });
        }
    });

    // Back to top button
    $(window).scroll(function () {
        if ($(this).scrollTop() > 100) {
            $('#backToTop').addClass('active');
        } else {
            $('#backToTop').removeClass('active');
        }
    });

    $('#backToTop').on('click', function (e) {
        e.preventDefault();
        $('html, body').animate({
            scrollTop: 0
        }, 'slow');
    });

    // Smooth scroll for the navigation menu and links with .scrollto classes
    var scrolltoOffset = 80;

    $(document).on('click', 'a.scrollto', function (e) {
        if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
            var target = $(this.hash);
            if (target.length) {
                e.preventDefault();

                var scrollto = target.offset().top - scrolltoOffset;

                if ($(this).attr("href") == '#header') {
                    scrollto = 0;
                }

                $('html, body').animate({
                    scrollTop: scrollto
                }, 'slow');

                if ($(this).parents('.navbar-nav').length) {
                    $('.navbar-nav .active').removeClass('active');
                    $(this).closest('a').addClass('active');
                }

                return false;
            }
        }
    });

    // Slick Carousel Initialization
    $(document).ready(function () {
        // Check if slick is loaded
        if (typeof $.fn.slick === 'undefined') {
            console.error("Slick carousel plugin is not loaded.");
            return;
        }
        
        // Safely initialize sliders
        try {
            // Hero Slider
            if ($('.hero-slider').length) {
                $('.hero-slider').slick({
                    autoplay: true,
                    autoplaySpeed: 5000,
                    dots: true,
                    arrows: false,
                    fade: true,
                    speed: 1000,
                    infinite: true,
                    cssEase: 'ease-in-out'
                });
                console.log("Hero slider initialized");
            } 
            
            // Testimonial Carousel
            if ($('.testimonial-carousel').length) {
                $('.testimonial-carousel').slick({
                    dots: true,
                    arrows: false,
                    infinite: true,
                    speed: 500,
                    slidesToShow: 1,
                    adaptiveHeight: true,
                    autoplay: true,
                    autoplaySpeed: 5000
                });
                console.log("Testimonial carousel initialized");
            }
            
            // Partners Carousel
            if ($('.partners-carousel').length && $('.partners-carousel').find('[role="option"]').length > 0) {
                try {
                    $('.partners-carousel').slick({
                        dots: false,
                        arrows: false,
                        infinite: true,
                        speed: 500,
                        slidesToShow: 5,
                        slidesToScroll: 1,
                        autoplay: true,
                        autoplaySpeed: 3000,
                        responsive: [
                            {
                                breakpoint: 1024,
                                settings: {
                                    slidesToShow: 4
                                }
                            },
                            {
                                breakpoint: 768,
                                settings: {
                                    slidesToShow: 3
                                }
                            },
                            {
                                breakpoint: 576,
                                settings: {
                                    slidesToShow: 2
                                }
                            }
                        ]
                    });
                    console.log("Partners carousel initialized");
                } catch (carouselError) {
                    console.log("Partners carousel error (this is ok):", carouselError.message);
                }
            } else {
                console.log("Partners carousel element not found - this is ok if you don't have this element on the current page");
            }
        } catch (error) {
            console.error("Error initializing slick carousels:", error);
        }
    });

    // Custom Counter Animation
    function initCounters() {
        $('.counter').each(function () {
            const $this = $(this);
            const countTo = parseInt($this.attr('data-count'));

            if (!isNaN(countTo)) {
                $({ countNum: 0 }).animate({
                    countNum: countTo
                }, {
                    duration: 1500,
                    easing: 'swing',
                    step: function () {
                        $this.text(Math.floor(this.countNum));
                    },
                    complete: function () {
                        $this.text(this.countNum);
                    }
                });
            }
        });
    }

    // Check if element is in viewport
    function isInViewport(elem) {
        if (!elem) return false;
        const bounding = elem.getBoundingClientRect();
        return (
            bounding.top >= 0 &&
            bounding.left >= 0 &&
            bounding.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
            bounding.right <= (window.innerWidth || document.documentElement.clientWidth)
        );
    }

    // Init animations
    function initAnimations() {
        // Add .animated class to elements with .animate__ classes when they come into view
        const animatedElements = document.querySelectorAll('.animate__animated');

        if (animatedElements.length > 0) {
            try {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('animated');
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.1
                });

                animatedElements.forEach(element => {
                    observer.observe(element);
                });
            } catch (error) {
                console.error("Error initializing animations:", error);
                // Fallback for browsers that don't support IntersectionObserver
                animatedElements.forEach(element => {
                    element.classList.add('animated');
                });
            }
        }
    }

    // Initialize counters when they come into view
    $(window).on('scroll', function () {
        const counterSection = document.querySelector('.stats');
        if (counterSection && isInViewport(counterSection)) {
            initCounters();
            // Remove scroll event once counters initialized
            $(window).off('scroll');
        }
    });

    // Check on load as well
    $(window).on('load', function () {
        initAnimations();

        const counterSection = document.querySelector('.stats');
        if (counterSection && isInViewport(counterSection)) {
            initCounters();
        }
    });

    // Dropdown menu animation
    $('.dropdown').on('show.bs.dropdown', function (e) {
        $(this).find('.dropdown-menu').first().stop(true, true).slideDown(300);
    });

    $('.dropdown').on('hide.bs.dropdown', function (e) {
        $(this).find('.dropdown-menu').first().stop(true, true).slideUp(200);
    });

    // Enable tooltips
    try {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    } catch (error) {
        console.warn("Tooltips initialization error:", error);
    }

    // Property filter
    $('.property-filter-btn').on('click', function () {
        var filterValue = $(this).attr('data-filter');

        $('.property-filter-btn').removeClass('active');
        $(this).addClass('active');

        if (filterValue == 'all') {
            $('.property-card').show(300);
        } else {
            $('.property-card').not('.' + filterValue).hide(300);
            $('.property-card').filter('.' + filterValue).show(300);
        }
    });

    // File input custom text
    $(document).on('change', '.custom-file-input', function () {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });

    // Form validation
    const forms = document.querySelectorAll('.needs-validation');

    if (forms.length > 0) {
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }

                form.classList.add('was-validated');
            }, false);
        });
    }

})(jQuery);