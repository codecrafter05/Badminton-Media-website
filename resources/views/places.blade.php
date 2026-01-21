<!doctype html>
<html class="no-js" lang="zxx">

<head>

    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Places to Visit - BPC - Bahrain Paralympic Committee</title>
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

                <!-- Places Hero -->
                <div class="tp-hero-shop-area pt-120 p-relative fix" data-bg-color="#f5f5f5">
                    <h1 class="tp-hero-shop-title tp-char-animation">Bahrain</h1>
                    <div class="container container-1830">
                        <div class="tp-hero-shop-slider-main">
                            <div class="tp-hero-shop-slider-wrap">
                                <div class="tp-hero-shop-slider-item">
                                    <div class="row align-items-center">
                                        <div class="col-xl-12">
                                            <div class="tp-hero-shop-slider-content" style="text-align: center; padding-top: 100px; padding-bottom: 50px;">
                                                <h4 class="tp-hero-shop-slider-title">Places to Visit</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Category Filter -->
                <div class="shop-text-slider-area shop-text-slider-style">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12">
                                <div style="text-align: center; padding: 40px 0;">
                                    @if(count($places) > 0)
                                        <button class="places-category-btn active" data-category="all">All</button>
                                        @foreach($allCategories as $category)
                                            @if(in_array($category, $categoriesWithPlaces))
                                            <button class="places-category-btn" data-category="{{ $category }}">{{ $category }}</button>
                                            @endif
                                        @endforeach
                                    @else
                                        <p style="color: #808080; padding: 20px 0;">No places available yet</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Places Gallery -->
                <div class="container-fluid" style="padding: 0 15px 60px;">
                    <div class="row">
                        <div class="col-12">
                            <div class="places-grid">
                                @forelse($places as $place)
                                <div class="place-card" data-category="{{ $place->category }}" data-place-id="{{ $place->id }}">
                                    <div class="place-image-slider">
                                        <div class="place-slider-container">
                                            <div class="place-slider-wrapper">
                                                @if(isset($place->images) && is_array($place->images) && count($place->images) > 0)
                                                    @foreach($place->images as $image)
                                                    <img src="{{ asset('storage/' . $image) }}" alt="{{ $place->name }}">
                                                    @endforeach
                                                @else
                                                    <img src="{{ asset('assets/img/Gemini4.png') }}" alt="{{ $place->name }}">
                                                @endif
                                            </div>
                                        </div>
                                        <button class="place-slider-prev"><i class="far fa-chevron-left"></i></button>
                                        <button class="place-slider-next"><i class="far fa-chevron-right"></i></button>
                                    </div>
                                    <div class="place-card-content">
                                        <h3 class="place-name">{{ $place->name }}</h3>
                                        <p class="place-address"><i class="far fa-map-marker-alt"></i> {{ $place->address }}</p>
                                        <p class="place-description">{{ $place->description }}</p>
                                        <div class="place-footer">
                                            @if($place->google_map_link)
                                            <a href="{{ $place->google_map_link }}" target="_blank" class="place-map-link">
                                                <i class="far fa-map"></i> View on Map
                                            </a>
                                            @endif
                                            <span class="place-price">{{ $place->price ?: 'Free Entry' }}</span>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="col-12" style="text-align: center; padding: 60px 0; color: #808080;">
                                    <p>No places available yet</p>
                                </div>
                                @endforelse

                            </div>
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
        // Category Filter
        $(document).ready(function() {
            $('.places-category-btn').on('click', function() {
                var selectedCategory = $(this).data('category');
                
                // Remove active class from all buttons
                $('.places-category-btn').removeClass('active');
                // Add active class to clicked button
                $(this).addClass('active');
                
                // Filter places
                if (selectedCategory === 'all') {
                    $('.place-card').fadeIn(300);
                } else {
                    $('.place-card').each(function() {
                        if ($(this).data('category') === selectedCategory) {
                            $(this).fadeIn(300);
                        } else {
                            $(this).fadeOut(300);
                        }
                    });
                }
            });

            // Image Slider for each place
            $('.place-card').each(function() {
                var $slider = $(this).find('.place-slider-wrapper');
                var $images = $slider.find('img');
                var currentIndex = 0;
                var totalImages = $images.length;
                
                if (totalImages <= 1) {
                    $(this).find('.place-slider-prev, .place-slider-next').hide();
                    return;
                }
                
                // Set first image as visible
                $images.eq(0).addClass('active');
                
                // Next button
                $(this).find('.place-slider-next').on('click', function(e) {
                    e.stopPropagation();
                    $images.eq(currentIndex).removeClass('active');
                    currentIndex = (currentIndex + 1) % totalImages;
                    $images.eq(currentIndex).addClass('active');
                });
                
                // Prev button
                $(this).find('.place-slider-prev').on('click', function(e) {
                    e.stopPropagation();
                    $images.eq(currentIndex).removeClass('active');
                    currentIndex = (currentIndex - 1 + totalImages) % totalImages;
                    $images.eq(currentIndex).addClass('active');
                });
            });
        });
    </script>
    
    <!-- Analytics Tracking -->
    <script src="{{ asset('assets/js/analytics.js') }}"></script>

    <!-- JS here -->

</body>

</html>
