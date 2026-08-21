<x-userlayout>

    <!-- Main Section -->
    <main>
        <!-- Banner Page Section -->
        <section class="section banner-page banner-service">
            <div class="hero-container">
                <div class="banner-page__inner-container">
                    <h1>Our Professional Services</h1>
                    <nav class="breadcrumb">
                        <a href="{{ route('users.home') }}">Home</a>
                        <span class="separator">/</span>
                        <a href="{{ route('users.services') }}" class="current">Services</a>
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
                    @foreach ($services as $service)
                        <div class="service-section__content-layout service-card animation-box anim-slow anim-delay-md"
                            data-animation="fade-left">

                            <div class="service-card-header">
                                <div class="service-image-container">
                                    <img
                                        src="{{ asset('storage/services/'.$service->image) }}"
                                        alt="{{ $service->image_alt_tag }}"
                                    >
                                </div>

                                <h4 class="service-section__content-title">
                                    {{ $service->name }}
                                </h4>
                            </div>

                            <p class="service-description">
                                {{ \Illuminate\Support\Str::limit(strip_tags($service->description), 100) }}
                            </p>

                            <a href="{{ route('users.servicedetails', ['slug' => $service->slug]) }}"
                            class="service-section__cta-container service-card-link">
                                <span>Learn More</span>
                                <i class="fa-solid fa-circle-chevron-right"></i>
                            </a>

                        </div>
                    @endforeach
                    </div>
                </div>
            </div>
        </section>        
    </main>
    <style>

        /*
        |--------------------------------------------------------------------------
        | Service Grid
        |--------------------------------------------------------------------------
        */

        .service-section__grid-layout {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            align-items: stretch;
        }


        /*
        |--------------------------------------------------------------------------
        | Service Card
        |--------------------------------------------------------------------------
        */

        .service-card {
            display: flex;
            flex-direction: column;
            height: 100%;
        }


        /*
        |--------------------------------------------------------------------------
        | Image + Title
        |--------------------------------------------------------------------------
        */

        .service-card-header {
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 15px;

            /*
             * Keeps all titles starting from the
             * same vertical position.
             */
            min-height: 80px;
        }


        /*
        |--------------------------------------------------------------------------
        | Service Image
        |--------------------------------------------------------------------------
        */

        .service-image-container {
            width: 65px;
            height: 65px;

            min-width: 65px;
            max-width: 65px;

            flex: 0 0 65px;

            display: flex;
            align-items: center;
            justify-content: center;

            overflow: hidden;
        }

        .service-image-container img {
            width: 100%;
            height: 100%;

            object-fit: contain;
            object-position: center;

            display: block;
        }


        /*
        |--------------------------------------------------------------------------
        | Service Title
        |--------------------------------------------------------------------------
        */

        .service-section__content-title {
            margin: 0;

            line-height: 1.3;

            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;

            overflow: hidden;
        }


        /*
        |--------------------------------------------------------------------------
        | Service Description
        |--------------------------------------------------------------------------
        */

        .service-description {
            margin-top: 15px;
            margin-bottom: 18px;

            line-height: 24px;

            /*
             * Keeps description area approximately
             * two lines high for every card.
             */
            min-height: 48px;
        }


        /*
        |--------------------------------------------------------------------------
        | Learn More
        |--------------------------------------------------------------------------
        */

        .service-card-link {
            /*
             * Pushes Learn More to bottom of card
             * so every card stays aligned.
             */
            margin-top: auto;
        }


        /*
        |--------------------------------------------------------------------------
        | Tablet
        |--------------------------------------------------------------------------
        */

        @media (max-width: 991px) {

            .service-section__grid-layout {
                grid-template-columns: repeat(2, 1fr);
            }

        }


        /*
        |--------------------------------------------------------------------------
        | Mobile
        |--------------------------------------------------------------------------
        */

        @media (max-width: 767px) {

            .service-section__grid-layout {
                grid-template-columns: 1fr;
            }

            .service-card-header {
                min-height: auto;
            }

        }

    </style>
</x-userlayout>