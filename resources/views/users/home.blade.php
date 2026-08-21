<x-userlayout>

    <!-- Main Section -->
    <main>
        <!-- Banner Home Section -->
        <section class="section banner-home" id="banner-slideshow">
            <div class="slideshow-container" aria-hidden="true">
                @forelse($banners as $banner)
                    <div
                        class="slide {{ $loop->first ? 'active' : 'preparing' }}"
                        data-banner-slide="{{ $loop->index }}"
                        style="background-image: url('{{ $banner->slider ? asset('storage/banners/'.$banner->slider) : asset('assets/images/dummy-img-1920x900.jpg') }}')"
                    ></div>
                @empty
                    <div
                        class="slide active"
                        data-banner-slide="0"
                        style="background-image: url('{{ asset('assets/images/dummy-img-1920x900.jpg') }}')"
                    ></div>
                @endforelse
            </div>
            <div class="hero-container">
                <div class="banner-home-container">
                    <div class="banner-home__copy-stage">
                        @forelse($banners as $banner)
                            <div class="banner-home__copy {{ $loop->first ? 'active' : '' }}" data-banner-copy="{{ $loop->index }}">
                                <div class="row row-cols-md-2 row-cols-1 grid-gap-1">
                                    <div class="col">
                                        <div class="banner-home__title-content">
                                            <span class="sub-heading banner-home__sub-heading">Welcome to</span>
                                            <h1 class="banner-home__title">{{ $banner->header }}</h1>
                                        </div>
                                    </div>
                                    <div class="col d-flex align-items-end">
                                        <div class="banner-home__description-content">
                                            <p class="banner-home__description">{{ $banner->description }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="banner-home__copy active" data-banner-copy="0">
                                <div class="row row-cols-md-2 row-cols-1 grid-gap-1">
                                    <div class="col">
                                        <div class="banner-home__title-content">
                                            <span class="sub-heading banner-home__sub-heading">Welcome to</span>
                                            <h1 class="banner-home__title">MS Associates</h1>
                                        </div>
                                    </div>
                                    <div class="col d-flex align-items-end">
                                        <div class="banner-home__description-content">
                                            <p class="banner-home__description">Professional accounting, tax, compliance, and business support services.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <div class="banner-home__experience-container">
                        <div class="row row-cols-md-3 row-cols-1 grid-gap-2 animation-box anim-normal anim-delay-sm" data-animation="fade-up">
                            <div class="col">
                                <div class="d-flex flex-column align-items-center align-items-md-start text-center text-md-start flex-gap-1">
                                    <div class="d-flex flex-row align-items-center flex-gap-1">
                                        <span class="banner-home__experience-rate counter" data-target="15" data-format="full">0</span>
                                        <span class="banner-home-experience-rate-suffix">+</span>
                                    </div>
                                    <h5 class="secondary-accent">Years of Experience</h5>
                                </div>
                            </div>
                            <div class="col">
                                <div class="d-flex flex-column align-items-center align-items-md-start text-center text-md-start flex-gap-1">
                                    <div class="d-flex flex-row align-items-center flex-gap-1">
                                        <span class="banner-home__experience-rate counter" data-target="1200" data-format="full">0</span>
                                        <span class="banner-home-experience-rate-suffix">+</span>
                                    </div>
                                    <h5 class="secondary-accent">Tax Reports Field</h5>
                                </div>
                            </div>
                            <div class="col">
                                <div class="d-flex flex-column align-items-center align-items-md-start text-center text-md-start flex-gap-1">
                                    <div class="d-flex flex-row align-items-center flex-gap-1">
                                        <span class="banner-home__experience-rate counter" data-target="98" data-format="full">0</span>
                                        <span class="banner-home-experience-rate-suffix">%</span>
                                    </div>
                                    <h5 class="secondary-accent">Client Retention</h5>
                                </div>
                            </div>
                        </div>

                        
                    </div>
                </div>
            </div>
        </section>

        <!-- Service Section -->
        <section class="section">
            <div class="hero-container">
                <div class="service-section-container">
                    <div class="service-section__heading-container">
                        <div class="service-section__description-container animation-box anim-normal anim-delay-sm" data-animation="fade-left">
                            <p class="service-section__description">{{ $about?->welcome ?: 'Reliable accounting, tax, compliance, and business support services tailored to your needs.' }}
 <a href="{{ route('users.aboutus') }}" class="service-link-wrapper">View More</a></p>
                        </div>
                        <div class="service-section__heading  animation-box anim-normal anim-delay-sm" data-animation="fade-right">
                            <span class="sub-heading">About MS Associate</span>
                            <h2>Expert Financial Solutions for Your Business</h2>
                        </div>
                    </div>

                    <div class="service-section__grid-layout">
                        <div class="service-section__content-layout animation-box anim-slow anim-delay-md" data-animation="fade-left">
                            <div class="d-flex flex-row align-items-center flex-gap-3">
                                <div class="image-container service-icon">
                                    <img src="./assets/images/dummy-img-400x400.jpg" alt="Service Icon">
                                </div>
                                <h4 class="service-section__content-title">TAX PRACTIONERS</h4>
                            </div>
                            <div class="image-container">
                                <img src="./assets/images/dummy-img-600x400.jpg" alt="Service Image">
                            </div>

                            <p class="mb-0">Expert tax advisory and compliance
solutions for businesses and individuals,
ensuring accuracy, compliance, and tax
efficiency.
</p>

                            
                        </div>

                        <div class="service-section__content-layout animation-box anim-normal anim-delay-sm" data-animation="fade-left">
                            <div class="d-flex flex-row align-items-center flex-gap-3">
                                <div class="image-container service-icon">
                                    <img src="./assets/images/dummy-img-400x400.jpg" alt="Service Icon">
                                </div>
                                <h4 class="service-section__content-title">INSURANCE SERVICE</h4>
                            </div>
                            <div class="image-container">
                                <img src="./assets/images/dummy-img-600x400.jpg" alt="Service Image">
                            </div>

                            <p class="mb-0">We provide a wide range of
insurance services to our clients
that help protect their business
and ensure steady growth.</p>

                            
                        </div>

                        <div class="service-section__content-layout animation-box anim-fast anim-delay-none" data-animation="fade-left">
                            <div class="d-flex flex-row align-items-center flex-gap-3">
                                <div class="image-container service-icon">
                                    <img src="./assets/images/dummy-img-400x400.jpg" alt="Service Icon">
                                </div>
                                <h4 class="service-section__content-title">LOAN CONSULTING</h4>
                            </div>
                            <div class="image-container">
                                <img src="./assets/images/dummy-img-600x400.jpg" alt="Service Image">
                            </div>

                            <p class="mb-0">Expert assistance for business
and personal loans, including
project reports and consulting.
</p>

                            
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- Trust Overview Section -->
        <section class="section trust-overview__banner">
            <div class="hero-container">
                <div class="trust-overview__inner-container">
                    <div class="trust-overview__title-container">
                        <span class="sub-heading">Your Trusted Partner in Accounting & Tax Solutions</span>

                        <div class="title-description animation-box anim-normal anim-delay-sm" data-animation="fade-right">
                            <h2>Building Trust Through Accurate Accounting & Tax Solutions</h2>
                            <p class="secondary-accent">{{ $about?->glimbse ?: 'We help businesses stay compliant, financially informed, and ready for sustainable growth.' }}</p>
                            <a href="{{ route('users.aboutus') }}" class="btn btn-accent">
                                <span class="btn-title">More About Us</span>
                                <i class="fa-solid fa-arrow-right btn-icon"></i>
                            </a>
                        </div>
                    </div>

                    <div class="trust-overview__highlight-content">
                        <div class="image-container trust-overview__highlight-image  animation-box anim-normal anim-delay-sm" data-animation="fade-left">
                            <img src="./assets/images/dummy-img-600x400.jpg" alt="Trust Overview Image">
                            <div class="card card-trust-overview-cta animation-box anim-normal anim-delay-sm" data-animation="fade-up">
                                <h4>“Behind every successful business is a trusted accountant who understands more than just numbers.”</h4>
                                <a href="./about.html" class="card-trust-overview-link">
                                    <span>Explore Our Story</span>
                                    <i class="fa-solid fa-chevron-circle-right"></i>
                                </a>
                            </div>
                        </div>

                        <div class="card card-trust-overview-highlight animation-box anim-fast anim-delay-none" data-animation="fade-left">
                            <h4>Our dedicated team of certified accountants offers clear strategies</h4>
                            <div class="spacer"></div>
                            <div class="trust-overview__stat-container">
                                <div class="d-flex flex-row align-items-center flex-gap-1">
                                    <span class="trust-overview-stat counter" data-target="87" data-format="full">0</span>
                                    <span class="trust-overview-suffix">+</span>
                                </div>
                                <h5>Established Companies Worldwide</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        

        <!-- Why Choose Us Section -->
        <section class="section">
            <div class="hero-container">
                <div class="whychooseus__inner-container">
                    <div class="whychooseus__title-container">
                        <span class="sub-heading animation-box anim-slow anim-delay-md" data-animation="fade-left">Why Choose Us</span>
                        <h2 class="animation-box anim-normal anim-delay-sm" data-animation="fade-left">Why Businesses Trust Our Accounting & Tax Expertise</h2>
                        <div class="spacer"></div>
                        <div class="image-container whychooseus-image-title animation-box anim-normal anim-delay-sm" data-animation="fade-left">
                            <img src="./assets/images/dummy-img-600x400.jpg" alt="Why Choose Us Image">
                        </div>
                        <div class="card card-chooseus-cta animation-box anim-normal anim-delay-sm" data-animation="fade-up">
                            <h4>Our team is always ready to provide expert guidance & real solutions.</h4>
                            <a href="./booking.html" class="card-chooseus-link">
                                <span>Get Started Today</span>
                                <i class="fa-solid fa-circle-chevron-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="whychooseus__highlight-contaner">
                        <div class="image-container whychooseus-image-highlight order-3 order-lg-1 animation-box anim-normal anim-delay-sm" data-animation="fade-down">
                            <img src="./assets/images/dummy-img-600x400.jpg" alt="Why Choose Us Image">
                        </div>
                        <p class="order-1 order-lg-2">We combine professional expertise with a personalized approach to deliver reliable accounting and tax services. Our mission is to help businesses stay financially confident, compliant, and ready to grow.</p>
                        <div class="d-flex flex-column flex-gap-2 order-2 order-lg-3">

                            <div class="whychooseus-highlight-item animation-box anim-fast anim-delay-none" data-animation="fade-right">
                                <i class="fa-solid fa-circle-check chooseus-highlight-icon"></i>
                                <div class="d-flex flex-column flex-gap-2">
                                    <h4>Experienced Accounting Professionals</h4>
                                    <p class="m-0">Work with a team of certified accountant & tax consultant who understand your business needs.</p>
                                </div>
                            </div>
                            <div class="whychooseus-highlight-item animation-box anim-normal anim-delay-sm" data-animation="fade-right">
                                <i class="fa-solid fa-circle-check chooseus-highlight-icon"></i>
                                <div class="d-flex flex-column flex-gap-2">
                                    <h4>Accurate & Transparent Processes</h4>
                                    <p class="m-0">Every number matters. We ensure precise reporting, clear communication, and full compliance.</p>
                                </div>
                            </div>
                            <div class="whychooseus-highlight-item animation-box anim-slow anim-delay-md" data-animation="fade-right">
                                <i class="fa-solid fa-circle-check chooseus-highlight-icon"></i>
                                <div class="d-flex flex-column flex-gap-2">
                                    <h4>Tailored Financial Solutions</h4>
                                    <p class="m-0">From startups to corporations, our services adapt to fit your unique goals and structure.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Company Intro Section -->
        <section class="section company-intro-banner">
            <div class="hero-container">
                <div class="company-intro__inner-container">
                    <div class="company-intro__content-title">
                        <h3 class="secondary-accent animation-box anim-normal anim-delay-sm" data-animation="fade-left">“Good accounting is more than numbers it's the foundation of confident business decisions.”</h3>
                        <div class="company-intro__reviewer-content">
                            <div class="company-intro__reviewer-image-container">
                                <img src="./assets/images/dummy-img-400x400.jpg" alt="company intro reviewer" class="company-intro-avatar">
                                <img src="./assets/images/dummy-img-400x400.jpg" alt="company intro reviewer" class="company-intro-avatar">
                                <img src="./assets/images/dummy-img-400x400.jpg" alt="company intro reviewer" class="company-intro-avatar">
                            </div>
                            <h5 class="secondary-accent company-intro-avatar-title">Trusted by 250+ Business</h5>
                        </div>
                    </div>
                    
                </div>
            </div>
        </section>

        

        

        
        <!-- How it Works Section -->
        <section class="section">
            <div class="hero-container">
                <div class="d-flex flex-column flex-gap-0">

                    <div class="steps-consultation__inner-container">
                        <div class="steps-consultation__card-steps">
                            <div class="d-flex flex-row align-items-center flex-gap-2 justify-content-between">
                                <div class="image-container how-it-works__icon">
                                    <img src="./assets/images/dummy-img-400x400.jpg" alt="Steps Icon">
                                </div>
                                <h5>01</h5>
                            </div>
                            <div class="spacer"></div>
                            <h4>Schedule a Consultation</h4>
                            <p class="secondary-accent m-0">Our expert accountants provide tailored solutions to ensure accurate bookkeeping and efficient tax planning.</p>
                        </div>
                        <div class="steps-consultation__heading-wrapper">
                            <div class="steps-consultation__heading-container">
                                <span class="sub-heading animation-box anim-normal anim-delay-sm" data-animation="fade-right">How It Works</span>
                                <h2 class="animation-box anim-normal anim-delay-sm" data-animation="fade-right">Our Simple & Transparent Accounting Process</h2>
                            </div>
                        </div>
                    </div>

                    <div class="steps-analyze__inner-container">
                        <div class="steps-analyze__image-wrapper">
                            <div class="image-container steps-analyze__image-container">
                                <img src="./assets/images/dummy-img-600x400.jpg" alt="Steps Image Analyze" class="animation-box anim-normal anim-delay-sm" data-animation="fade-left">
                            </div>
                        </div>
                        <div class="steps-analyze__card-steps">
                            <div class="d-flex flex-row align-items-center flex-gap-2 justify-content-between">
                                <div class="image-container how-it-works__icon">
                                    <img src="./assets/images/dummy-img-400x400.jpg" alt="Steps Icon">
                                </div>

                                <h5>02</h5>
                            </div>
                            <div class="spacer"></div>
                            <h4>Analyze & Strategize</h4>
                            <p class="secondary-accent m-0">Our team reviews your financial records, identifies opportunities to optimize tax savings, and creates a clear accounting</p>
                        </div>
                        <div class="steps-analyze__description-content-wrapper">
                            <div class="steps-analyze__description-content-container">
                                <div class="animation-box anim-normal anim-delay-sm" data-animation="fade-right">
                                    <p>We make managing your finances easier through a clear, structured process. From consultation to reporting.</p>
                                    <p>We make managing your finances easier through a clear, structured process. From consultation to reporting.</p>
                                </div>
                                <a href="./service.html" class="btn btn-accent animation-box anim-normal anim-delay-sm" data-animation="fade-right">
                                    <span class="btn-title">View Our Services</span>
                                    <i class="fa-solid fa-arrow-right btn-icon"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="steps-support__inner-container">
                        <div class="steps-support__image-wrapper">
                            <div class="image-container steps-support__image-container">
                                <img src="./assets/images/dummy-img-600x400.jpg" alt="Steps Image Support" class="animation-box anim-normal anim-delay-sm" data-animation="fade-left">
                            </div>
                        </div>
                        <div class="steps-support__card-steps">
                            <div class="d-flex flex-row align-items-center flex-gap-2 justify-content-between">
                                <div class="image-container how-it-works__icon">
                                    <img src="./assets/images/dummy-img-400x400.jpg" alt="Steps Icon">
                                </div>

                                <h5>03</h5>
                            </div>
                            <div class="spacer"></div>
                            <h4>Manage & Support</h4>
                            <p class="secondary-accent m-0">We handle the day-to-day accounting, tax filings, and reporting so you can focus on growing your business with confidence.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Proven Results Section -->
        <section class="section proven-result__banner">
            <div class="hero-container">
                <div class="proven-result__inner-container">
                    <div class="proven-result__heading-container animation-box anim-normal anim-delay-sm" data-animation="fade-left">
                        <div class="sub-heading">Proven Results</div>
                        <h2>Our Achievement Speak for Themselves</h2>
                        <p class="secondary-accent">We take pride in delivering measurable financial results. With years of expertise and trusted service, our firm has supported businesses of all sizes to stay compliant, efficient, and financially strong.</p>
                        <div class="d-flex flex-column flex-md-row aling-items-start align-items-md-center flex-gap-2">
                            <a href="./about.html" class="btn btn-accent">
                                <span class="btn-title">More About Us</span>
                                <i class="fa-solid fa-arrow-right btn-icon"></i>
                            </a>

                            <div class="proven-result__reviewer-content">
                                <div class="proven-result__reviewer-image-container">
                                    <img src="./assets/images/dummy-img-400x400.jpg" alt="proven results reviewer" class="proven-result-avatar">
                                    <img src="./assets/images/dummy-img-400x400.jpg" alt="proven results reviewer" class="proven-result-avatar">
                                    <img src="./assets/images/dummy-img-400x400.jpg" alt="proven results reviewer" class="proven-result-avatar">
                                </div>
                                <h5 class="secondary-accent proven-result-avatar-title">Satisfied Clients</h5>
                            </div>
                        </div>
                    </div>
                    <div class="proven-result__achievement-container">
                        <div class="proven-result__achievement-item">
                            <div class="d-flex flex-row align-items-center flex-gap-1">
                                <span class="proven-result-stat counter" data-target="500" data-format="full">0</span>
                                <span class="proven-result-suffix">+</span>
                            </div>
                            <h4>Business Served</h4>
                        </div>

                        <div class="proven-result__achievement-item">
                            <div class="d-flex flex-row align-items-center flex-gap-1">
                                <span class="proven-result-stat counter" data-target="12000000" data-format="compact">0</span>
                                <span class="proven-result-suffix">+</span>
                            </div>
                            <h4>Transactions Processed</h4>
                        </div>

                        <div class="proven-result__achievement-item">
                            <div class="d-flex flex-row align-items-center flex-gap-1">
                                <span class="proven-result-stat counter" data-target="95" data-format="full">0</span>
                                <span class="proven-result-suffix">%</span>
                            </div>
                            <h4>Client Satisfaction Rate</h4>
                        </div>

                        <div class="proven-result__achievement-item">
                            <div class="d-flex flex-row align-items-center flex-gap-1">
                                <span class="proven-result-stat counter" data-target="300" data-format="full">0</span>
                                <span class="proven-result-suffix">+</span>
                            </div>
                            <h4>Tax Strategies Implemented</h4>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        

        <!-- Contact CTA Section -->
        <section class="section pt-0">
            <div class="hero-container">
                <div class="contact-cta__banner">
                    <div class="contact-cta__title-container animation-box anim-normal anim-delay-sm" data-animation="fade-up">
                        <h3>Book Your Free Accounting & Tax Consultation Today</h3>
                        <a href="./booking.html" class="btn btn-accent btn-accent-secondary">
                            <span class="btn-title">Schedule Consultation</span>
                            <i class="fa-solid fa-arrow-right btn-icon"></i>
                        </a>
                    </div>
                    <div class="image-container contact-cta__image">
                        <img src="./assets/images/dummy-img-600x800.jpg" alt="Contact Cta image">
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer Section -->
</x-userlayout>
