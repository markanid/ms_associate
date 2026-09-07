<x-userlayout>
    <!-- Main Section -->
    <main>
        <!-- Banner Page Section -->
        <section class="section banner-page banner-about">
            <div class="hero-container">
                <div class="banner-page__inner-container">
                    <h1>About Our Firm</h1>
                    <nav class="breadcrumb">
                        <a href="{{ route('users.home') }}">Home</a>
                        <span class="separator">/</span>
                        <a href="{{ route('users.aboutus') }}" class="current">About Us</a>
                    </nav>
                </div>
            </div>
        </section>

        <!-- About Mission Section -->
        <section class="section">
            <div class="hero-container">
                <div class="about-mission__inner-container">
                    <div class="about-mission__image-wrapper">
                        <div class="image-container about-mission__image offset-down">
                            <img src="{{ $about?->image ? asset('storage/abouts/' . $about->image) : asset('assets/images/dummy-img-600x800.jpg') }}" alt="About Mission Image">
                        </div>
                        <div class="image-container about-mission__image">
                            <img src="{{ $about?->image_2 ? asset('storage/abouts/' . $about->image_2) : asset('assets/images/dummy-img-600x800.jpg') }}" alt="About Mission Image">
                        </div>
                    </div>
                    <div class="about-mission__main-content">
                        <span class="sub-heading">What Drives Us</span>
                        <p>{{ $about->our_journey }}</p>
                        <div class="card card__about-mission">
                            <h4>Mission Statement</h4>
                            <p class="primary-accent m-0">“{{ $about->mission }}”</p>
                        </div>
                        <div class="card card__about-mission vision-card">
                            <h4 class="accent-color">Vision Statement</h4>
                            <p class="primary-accent m-0">“{{ $about->vision }}”</p>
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

        <!-- Team Section -->
        <section class="section">
            <div class="hero-container">
                <div class="team__inner-container">
                    <div class="row row-cols-md-2 row-cols-1 grid-gap-3">
                        <div class="col col-md-8">
                            <div class="d-flex flex-column flex-gap-2">
                                <span class="sub-heading animation-box anim-normal anim-delay-none" data-animation="fade-left">Meet the Experts</span>
                                <h2 class="animation-box anim-normal anim-delay-sm" data-animation="fade-left">Behind Every Successful Client is our Team</h2>
                            </div>
                        </div>

                        <div class="col col-md-4">
                            <div class="d-flex flex-column h-100 justify-content-end">
                                <p>Behind every successful client is our team of skilled professionals dedicated to delivering excellence. </p>
                            </div>
                        </div>
                    </div>

                    <div class="row row-cols-lg-4 row-cols-md-2 row-cols-1 grid-gap-2">
                        <div class="col">
                            <div class="team-container">
                                <div class="image-container team-image">
                                    <img src="./assets/images/dummy-img-600x600.jpg" alt="Team">
                                </div>
                                <div class="d-flex flex-column flex-gap-1">
                                    <div class="d-flex flex-column flex-gap-0">
                                        <h4>Michael Turner</h4>
                                        <h6>Senior Tax Consultant</h6>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </section>
    </main>
</x-userlayout>
    
