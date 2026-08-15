<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MS Associates</title>
    <link rel="stylesheet" href="./assets/css/main.css">
    <link rel="stylesheet" href="./assets/css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon.webp') }}">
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
                                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        Services <i class="fa-solid fa-chevron-down"></i>
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ route('users.services') }}">Our Service</a></li>
                                        <li><a class="dropdown-item" href="{{ route('users.servicedetails', ['slug' => 'service-slug']) }}">Service Detail</a></li>
                                        
                                    </ul>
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
                            <p class="secondary-accent m-0">+232 4594 3030</p>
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
                        <li><a href="{{ route('users.services') }}">Our Service</a></li>
                        <li><a href="{{ route('users.servicedetails', ['slug' => 'service-slug']) }}">Service Details</a></li>
                        <li><a href="#">Pricing</a></li>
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
                                
                                <li><a href="">Contact</a></li>
                                <li><a href="#">Privacy & Policy</a></li>
                            </ul>
                        </div>
                        <div class="card card__footer-newsletter">
                            <h3>Contact Information</h3>

                            <div class="d-flex flex-column flex-gap-2">
                                <div class="d-flex flex-row align-items-start flex-gap-2">
                                    <i class="fa-solid fa-phone secondary-accent"></i>
                                    <div class="d-flex flex-column flex-gap-1">
                                        
                                        <a href="tel:+23245943030" class="secondary-accent">+232 4594 3030</a>
                                    </div>
                                </div>

                                <div class="d-flex flex-row align-items-start flex-gap-2">
                                    <i class="fa-solid fa-envelope secondary-accent"></i>
                                    <div class="d-flex flex-column flex-gap-1">
                                        
                                        <a href="mailto:info@yourfirm.com" class="secondary-accent">info@yourfirm.com</a>
                                    </div>
                                </div>

                                <div class="d-flex flex-row align-items-start flex-gap-2">
                                    <i class="fa-solid fa-location-dot secondary-accent"></i>
                                    <div class="d-flex flex-column flex-gap-1">
                                        
                                        <p class="secondary-accent m-0">123 Business Avenue, Financial District, New York, NY</p>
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
