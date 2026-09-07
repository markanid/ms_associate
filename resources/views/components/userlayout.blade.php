@props(['seoService' => null])

<!DOCTYPE html>
<html lang="en">
<head>
    @php
        $metadata = $siteMeta ?? null;
        $defaultTitle = 'MS Associates';
        $defaultDescription = 'Professional accounting, tax, compliance, and business support services.';
        $defaultKeywords = 'accounting, tax, compliance, business support';
        $brand = $metadata?->title
            ? (string) \Illuminate\Support\Str::of($metadata->title)->before('|')->trim()
            : $defaultTitle;
        $brand = $brand ?: $defaultTitle;

        $globalTitle = $metadata?->title ?: $defaultTitle;
        $globalDescription = $metadata?->desciption ?: $defaultDescription;
        $globalKeywords = $metadata?->keyword ?: $defaultKeywords;
        $globalImage = $metadata?->og_image
            ? asset('storage/meta_datas/'.$metadata->og_image)
            : asset('assets/images/logo.png');

        $routeName = request()->route()?->getName();
        $pageTitle = match ($routeName) {
            'users.home' => $brand.' | Home',
            'users.aboutus' => $brand.' | About Us',
            'users.services' => $brand.' | Services',
            'users.contactus' => $brand.' | Contact Us',
            'users.privacy-policy' => $brand.' | Privacy & Policy',
            default => $globalTitle,
        };
        $pageDescription = $globalDescription;
        $pageKeywords = $globalKeywords;
        $pageImage = $globalImage;
        $pageImageAlt = $brand.' social sharing image';

        if ($routeName === 'users.servicedetails' && $seoService) {
            $serviceTitle = trim((string) $seoService->name);
            $serviceDescription = trim((string) preg_replace(
                '/\s+/',
                ' ',
                html_entity_decode(strip_tags((string) $seoService->description), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            ));

            $pageTitle = $serviceTitle ? $brand.' | '.$serviceTitle : $globalTitle;
            $pageDescription = $serviceDescription ?: $globalDescription;
            $pageKeywords = $seoService->keyword ?: $globalKeywords;
            $pageImage = $seoService->image
                ? asset('storage/services/'.$seoService->image)
                : $globalImage;
            $pageImageAlt = $seoService->image_alt_tag ?: ($serviceTitle ?: $pageImageAlt);
        }

        $pageDescription = \Illuminate\Support\Str::limit($pageDescription, 160);
    @endphp

    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="keywords" content="{{ $pageKeywords }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:image" content="{{ $pageImage }}">
    <meta property="og:image:alt" content="{{ $pageImageAlt }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon.webp') }}">
    <style>
        .services-nav-wrapper {
            display: flex;
            align-items: center;
        }
        
        .services-link {
            padding-right: 4px !important;
        }
        
        .services-dropdown-toggle {
            border: none;
            outline: none;
            background: transparent !important;
            color: #009fe3;
            padding: 0 4px;
            margin: 0;
            font-size: 13px;
            line-height: 1;
            cursor: pointer;
        }
        
        .services-dropdown-toggle:hover,
        .services-dropdown-toggle:focus,
        .services-dropdown-toggle:active {
            background: transparent !important;
            color: #009fe3;
            box-shadow: none !important;
            outline: none !important;
        }
        
        .services-dropdown-toggle i {
            font-size: 11px;
            transition: transform 0.2s ease;
        }
        
        .services-dropdown-toggle[aria-expanded="true"] i {
            transform: rotate(180deg);
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <header>
        <div class="header-container">
            <div class="hero-container">
                <nav class="navbar navbar-expand-lg">
                    <div class="navbar-nav-container">
                
                    <!-- Logo Container -->
                    <div class="navbar-logo-container">
                        <a class="navbar-brand fw-bold" href="#">
                            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" class="img-fluid">
                        </a>
                    </div>
                
                    <!-- Nav Link Container -->
                    <div class="nav-link-container">
                        <div class="collapse navbar-collapse" id="navbarNav">
                            <ul class="navbar-nav mx-auto">
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('users.home') }}">Home</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('users.aboutus') }}">About Us</a>
                                </li>
                                <li class="nav-item dropdown">
                                    <div class="services-nav-wrapper">
                                        <a class="nav-link services-link"
                                           href="{{ route('users.services') }}">
                                            Services
                                        </a>
                                
                                        <button
                                            type="button"
                                            class="services-dropdown-toggle"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                
                                        <ul class="dropdown-menu">
                                            @foreach ($navigationServices as $service)
                                                <li>
                                                    <a class="dropdown-item"
                                                       href="{{ route('users.servicedetails', ['slug' => $service->slug]) }}">
                                                        {{ $service->name }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('users.contactus') }}">Contact Us</a>
                                </li>
                                
                                
                            </ul>
                        </div>
                    </div>
            
                    <button class="nav-btn" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                
                    <!-- Navbar Social Container -->
                    <div class="navbar-cta-container">
                        <i class="fa-solid fa-phone-square navbar-cta-icon"></i>
                        <div class="d-flex flex-column">
                            <h6 class="secondary-accent">Phone Number</h6>
                            <p class="secondary-accent m-0">
                                {{ !empty($sharedContact->phones) ? implode(', ', $sharedContact->phones) : 'N/A' }}
                            </p>
                        </div>
                    </div>
                
                    </div>
                </nav>
            </div>
        </div>
    </header>

    <!-- Sidebar Section -->
    <aside>
        <div class="sidebar-overlay"></div>
        <div class="sidebar">
            <div class="sidebar-header">
                <button class="sidebar-close-btn"><span>X</span></button>
            </div>
            <ul class="sidebar-menu">
                <li><a href="{{ route('users.home') }}">Home</a></li>
                <li><a href="{{ route('users.aboutus') }}">About Us</a></li>
                <li class="sidebar-dropdown">
                    <div class="dropdown-header">
                        <a href="#">Services</a>
                        <button class="sidebar-dropdown-btn"><i class="fa-solid fa-angle-down"></i></button>
                    </div>
                    <ul class="sidebar-dropdown-menu">
                        <li><a href="{{ route('users.services') }}">All Services</a></li>
                        @foreach ($navigationServices as $navigationService)
                            <li><a href="{{ route('users.servicedetails', ['slug' => $navigationService->slug]) }}">{{ $navigationService->name }}</a></li>
                        @endforeach
                    </ul>
                </li>
                <li><a href="#">Case Studies</a></li>
                <li class="sidebar-dropdown">
                    <div class="dropdown-header">
                        <a href="#">Pages</a>
                        <button class="sidebar-dropdown-btn"><i class="fa-solid fa-angle-down"></i></button>
                    </div>
                    <ul class="sidebar-dropdown-menu">
                        <li><a href="#">Booking</a></li>
                        <li><a href="#">Testimonials</a></li>
                        <li><a href="#">Faq</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Single Post</a></li>
                        <li><a href="#">404</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </aside>
    {{ $slot }}
    <footer>
        <div class="footer-banner">
            <div class="hero-container overflow-hidden">
                <div class="footer__highlight-text-container">
                    <span class="footer__highlight-text-fill">
                        Let's
                    </span>
                    <span class="footer__highlight-text-outline">
                        Connect
                    </span>
                </div>

                <div class="footer__content-wrapper">
                    <div class="footer__inner-container">
                        <div class="card card__footer-info">
                            <div class="image-container footer__logo">
                                <img src="{{ asset('assets/images/logo.png') }}" alt="logo">
                            </div>
                            <p class="secondary-accent m-0">Your trusted partner for reliable tax, compliance, and business support services.</p>
                            <div class="d-flex flex-row align-items-center flex-gap-1">
                                <a href="#" class="social-icon">
                                    <i class="fa-brands fa-facebook"></i>
                                </a>
                                <a href="#" class="social-icon">
                                    <i class="fa-brands fa-x-twitter"></i>
                                </a>
                                <a href="#" class="social-icon">
                                    <i class="fa-brands fa-linkedin"></i>
                                </a>
                                <a href="#" class="social-icon">
                                    <i class="fa-brands fa-pinterest"></i>
                                </a>
                                <a href="#" class="social-icon">
                                    <i class="fa-brands fa-youtube"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card card__footer-quick-links">
                            <h4>Quick Links</h4>
                            <ul class="circle-check-list">
                                <li><a href="{{ route('users.home') }}">Home</a></li>
                                <li><a href="{{ route('users.aboutus') }}">About</a></li>
                                <li><a href="{{ route('users.services') }}">Service</a></li>
                                <li><a href="{{ route('users.contactus') }}">Contact</a></li>
                                <li><a href="{{ route('users.privacy-policy') }}">Privacy & Policy</a></li>
                            </ul>
                        </div>
                        <div class="card card__footer-newsletter">
                            <h3>Contact Information</h3>

                            <div class="d-flex flex-column flex-gap-2">
                                <div class="d-flex flex-row align-items-start flex-gap-2">
                                    <i class="fa-solid fa-phone secondary-accent"></i>
                                    <div class="d-flex flex-column flex-gap-1">
                                        
                                        <a href="tel:+23245943030" class="secondary-accent">
                                            {{ !empty($sharedContact->phones) ? implode(', ', $sharedContact->phones) : 'N/A' }}
                                        </a>
                                    </div>
                                </div>

                                <div class="d-flex flex-row align-items-start flex-gap-2">
                                    <i class="fa-solid fa-envelope secondary-accent"></i>
                                    <div class="d-flex flex-column flex-gap-1">
                                        
                                        <a href="mailto:info@yourfirm.com" class="secondary-accent">
                                            {{ $sharedContact->emails[0] ?? 'N/A' }}
                                        </a>
                                    </div>
                                </div>

                                <div class="d-flex flex-row align-items-start flex-gap-2">
                                    <i class="fa-solid fa-location-dot secondary-accent"></i>
                                    <div class="d-flex flex-column flex-gap-1">
                                        
                                        <p class="secondary-accent m-0">
                                            {{ $sharedContact->address ?? 'N/A' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="footer__copyright-wrapper">
                    <div class="footer__copyright-container">
                        <h6>&COPY; Copyright 
               <script>
                  document.write(new Date().getFullYear());
               </script> 
               by 
               <a href="https://msassociate.in/" target="_blank">
                  MS Associates
               </a></h6>

                        <div class="d-flex flex-row align-items-center flex-gap-1">
                            Powered by <a href="https://apexsoftlabs.com" target="_blank">Apex Soft Labs
               </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Js Script -->
    <script src="{{ asset('assets/js/vendor/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/swiper.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/flatpickr.min.js') }}"></script>
    <script src="{{ asset('assets/js/script.js') }}"></script>
    <script src="{{ asset('assets/js/banner.js') }}"></script>
    <script src="{{ asset('assets/js/swiper-script.js') }}"></script>
</body>
</html>
