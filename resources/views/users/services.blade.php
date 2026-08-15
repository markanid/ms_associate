<x-userlayout>

    <!-- Main Section -->
    <main>
        <!-- Banner Page Section -->
        <section class="section banner-page banner-service">
            <div class="hero-container">
                <div class="banner-page__inner-container">
                    <h1>Our Professional Service</h1>
                    <nav class="breadcrumb">
                        <a href="{{ route('users.home') }}">Home</a>
                        <span class="separator">/</span>
                        <a href="{{ route('users.services') }}" class="current">Service</a>
                    </nav>
                </div>
            </div>
        </section>

        <!-- Service Section -->
        <section class="section">
            <div class="hero-container">
                <div class="service-section-container">
                    <div class="service-section__heading service-list-heading animation-box anim-normal anim-delay-sm" data-animation="fade-right">
                        <span class="sub-heading">Our Services</span>
                        <h2>Tailored Solutions that Meet your Specific Financial Needs.</h2>
                    </div>

                    <div class="service-section__grid-layout">
                        <div class="service-section__content-layout animation-box anim-slow anim-delay-md" data-animation="fade-left">
                            <div class="d-flex flex-row align-items-center flex-gap-3">
                                <div class="image-container">
                                <img src="./assets/images/dummy-img-600x400.jpg" alt="Service Image">
                            </div>
                                <h4 class="service-section__content-title">Bookkeeping & Accounting</h4>
                            </div>

                            <p class="mb-0">Maintain accurate financial records with professional bookkeeping services, ensuring clarity and compliance.</p>

                            <a href="#" class="service-section__cta-container">
                                <span>Learn More</span>
                                <i class="fa-solid fa-circle-chevron-right"></i>
                            </a>
                        </div>

                        
                    </div>
                </div>
            </div>
        </section>

        
    </main>
</x-userlayout>