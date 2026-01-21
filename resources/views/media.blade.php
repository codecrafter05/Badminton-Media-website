<!doctype html>
<html class="no-js" lang="zxx">

<head>

    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Media Center - BPC - Bahrain Paralympic Committee</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Place favicon.ico in the root directory -->
    <link rel="shortcut icon" type="image/x-icon" href="https://npc.bh/wp-content/uploads/2022/10/bahrain-paralympic-committee-official-logo.png">

    <!-- CSS here -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome-pro.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/spacing.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/atropos.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <!-- CSS here -->

</head>

    <body class="tp-magic-cursor" data-bg-color="#ffffff">

    <header>

        <!-- header area start -->
        <div class="tp-header-shop-area header-transparent pt-10">
            <div class="container-fluid">
                <div id="header-sticky" class=" tp-header-blur sticky-white-bg">
                    <div class="row align-items-center">

                        <div class="col-xxl-2 col-xl-2 col-lg-6 col-md-6 col-6">
                            <div class="tp-header-shop-logo text-xl-center">
                                <a href="{{ url('/') }}"><img data-width="120" src="{{ asset('assets/img/Badminton.svg') }}" alt=""></a>
                            </div>
                        </div>
      
                    </div>
                </div>
            </div>
        </div>
        <!-- header area end -->

    </header>


    <div id="smooth-wrapper">
        <div id="smooth-content">

            <main>

                <!-- Media Center Hero -->
                <div class="tp-hero-shop-area pt-120 p-relative fix" data-bg-color="#f5f5f5">
                    <h1 class="tp-hero-shop-title tp-char-animation">Badminton</h1>
                    <div class="container container-1830">
                        <div class="tp-hero-shop-slider-main">
                            <div class="tp-hero-shop-slider-wrap">
                                <div class="tp-hero-shop-slider-item">
                                    <div class="row align-items-center">
                                        <div class="col-xl-12">
                                            <div class="tp-hero-shop-slider-content" style="text-align: center; padding-top: 100px; padding-bottom: 50px;">
                                                <h4 class="tp-hero-shop-slider-title">Media Center</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Day Selection Buttons -->
                <div class="shop-text-slider-area shop-text-slider-style">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12">
                                <div style="text-align: center; padding: 40px 0;">
                                    @if(count($daysWithImages) > 0)
                                        @foreach($daysWithImages as $index => $day)
                                        <button class="media-day-btn {{ $index === 0 ? 'active' : '' }}" data-day="{{ $day }}">Day {{ $day }}</button>
                                        @endforeach
                                    @else
                                        <p style="color: #808080; padding: 20px 0;">No media available yet</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Media Gallery -->
                <div class="container-fluid" style="padding: 0 15px 60px;">
                    <div class="row">
                        <div class="col-12">

                            @if(count($daysWithImages) > 0)
                                @foreach($daysWithImages as $index => $day)
                                <div class="media-day-content {{ $index === 0 ? 'active' : '' }}" id="day-{{ $day }}">
                                <div class="media-gallery">
                                    @if(isset($mediaByDay[$day]) && count($mediaByDay[$day]) > 0)
                                        @foreach($mediaByDay[$day] as $index => $image)
                                        <div class="media-gallery-item">
                                            <img src="{{ asset('storage/' . $image) }}" alt="Day {{ $day }} - Image {{ $index + 1 }}">
                                            <div class="media-gallery-overlay">
                                                <a href="{{ asset('storage/' . $image) }}" class="media-zoom-btn" data-magnific-popup="image">
                                                    <i class="far fa-eye"></i>
                                                </a>
                                                <a href="{{ asset('storage/' . $image) }}" class="media-download-btn" download>
                                                    <i class="far fa-download"></i>
                                                </a>
                                            </div>
                                        </div>
                                        @endforeach
                                    @endif
                                </div>
                                </div>
                                @endforeach
                            @endif
                            
                        </div>
                    </div>
                </div>

            </main>

            <footer>

                <!-- footer area start -->
                <div class="tp-footer-area tp-footer-shop-style pt-60 pb-30" data-bg-color="#808080">
                    <div class="container-fluid p-0">
                        <div class="tp-footer-shop-big-text">
                            <div class="row">
                                <div class="col-lg-12">
                                    <h1 class="tp-hero-shop-title tp-char-animation">Bahrain</h1>
                                </div>
                            </div>
                        </div>
                        <div class="tp-footer-shop-copyright pt-20">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="tp-footer-shop-copyright-text pl-100">
                                        <p class="space">©BPC | 2026</p>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="tp-footer-shop-copyright-text text-lg-end pr-100">
                                        <div class="footer-logos">
                                            <img src="{{ asset('assets/img/Badminton-bahrain.png') }}" alt="Bahrain Badminton">
                                            <img src="{{ asset('assets/img/Badminton.svg') }}" alt="Badminton">
                                            <img src="{{ asset('assets/img/bahrain-paralympic.png') }}" alt="Bahrain Paralympic">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- footer area end -->

            </footer>

        </div>
    </div>



    <!-- JS here -->


    <script src="{{ asset('assets/js/vendor/jquery.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap-bundle.js') }}"></script>
    <script src="{{ asset('assets/js/swiper-bundle.js') }}"></script>
    <script src="{{ asset('assets/js/plugin.js') }}"></script>
    <script src="{{ asset('assets/js/three.js') }}"></script>
    <script src="{{ asset('assets/js/slick.js') }}"></script>
    <script src="{{ asset('assets/js/scroll-magic.js') }}"></script>
    <script src="{{ asset('assets/js/hover-effect.umd.js') }}"></script>
    <script src="{{ asset('assets/js/magnific-popup.js') }}"></script>
    <script src="{{ asset('assets/js/parallax-slider.js') }}"></script>
    <script src="{{ asset('assets/js/nice-select.js') }}"></script>
    <script src="{{ asset('assets/js/purecounter.js') }}"></script>
    <script src="{{ asset('assets/js/isotope-pkgd.js') }}"></script>
    <script src="{{ asset('assets/js/imagesloaded-pkgd.js') }}"></script>
    <script src="{{ asset('assets/js/ajax-form.js') }}"></script>
    <script src="{{ asset('assets/js/Observer.min.js') }}"></script>
    <script src="{{ asset('assets/js/splitting.min.js') }}"></script>
    <script src="{{ asset('assets/js/webgl.js') }}"></script>
    <script src="{{ asset('assets/js/parallax-scroll.js') }}"></script>
    <script src="{{ asset('assets/js/atropos.js') }}"></script>
    <script src="{{ asset('assets/js/slider-active.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="{{ asset('assets/js/tp-cursor.js') }}"></script>
    <script src="{{ asset('assets/js/portfolio-slider-1.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/distortion-img.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/skew-slider/index.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/img-revel/index.js') }}"></script>

    <script>
        // Day Selection Functionality
        $(document).ready(function() {
            // Initialize Magnific Popup for images
            function initMagnificPopup() {
                $('.media-zoom-btn').magnificPopup({
                    type: 'image',
                    gallery: {
                        enabled: true,
                        navigateByImgClick: true,
                        preload: [0,1]
                    },
                    image: {
                        titleSrc: function(item) {
                            return item.el.closest('.media-gallery-item').find('img').attr('alt') || '';
                        }
                    },
                    mainClass: 'mfp-fade',
                    removalDelay: 300
                });
            }
            
            // Initialize on page load
            initMagnificPopup();
            
            // Set first available day as active if no day is active
            if ($('.media-day-btn.active').length === 0 && $('.media-day-btn').length > 0) {
                $('.media-day-btn').first().addClass('active');
                var firstDay = $('.media-day-btn').first().data('day');
                $('.media-day-content').removeClass('active');
                $('#day-' + firstDay).addClass('active');
            }
            
            $('.media-day-btn').on('click', function() {
                var selectedDay = $(this).data('day');
                
                // Remove active class from all buttons
                $('.media-day-btn').removeClass('active');
                // Add active class to clicked button
                $(this).addClass('active');
                
                // Hide all day contents
                $('.media-day-content').removeClass('active');
                // Show selected day content
                $('#day-' + selectedDay).addClass('active');
                
                // Reinitialize magnific popup for new content
                setTimeout(function() {
                    initMagnificPopup();
                }, 100);
            });
        });
    </script>
    
    <!-- Analytics Tracking -->
    <script src="{{ asset('assets/js/analytics.js') }}"></script>

    <!-- JS here -->

</body>

</html>
