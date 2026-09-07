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

        

        <section class="section services-main-page">
            <div class="hero-container">
                <div class="case-studies__inner-container">
                    <div class="case-studies__heading-container">
                        <span class="sub-heading">Our Services</span>
                        <h2>Tailored Solutions that Meet your Specific Financial Needs.</h2>
                    </div>

                    <div class="row row-cols-lg-3 row-cols-md-2 row--cols-1 grid-gap-2">
                        @foreach ($services as $service)
                        <div class="col">
                            <div class="case-studies__layout">
                                <div class="image-container case-studies-image">
                                    <img src="{{ asset('storage/services/'.$service->image) }}" alt="{{ $service->image_alt_tag }}" width="600" height="400">
                                </div>

                                

                                <h4><a href="{{ route('users.servicedetails', ['slug' => $service->slug]) }}" class="case-studies__title-link">{{ $service->name }}</a></h4>
                                <p>{{ \Illuminate\Support\Str::limit(strip_tags($service->description), 100) }}</p>
                                <a href="{{ route('users.servicedetails', ['slug' => $service->slug]) }}"
                            class="service-section__cta-container service-card-link">
                                <span>Read More</span>
                                <i class="fa-solid fa-circle-chevron-right"></i>
                            </a>
                            </div>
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
        | Service Main Images
        |--------------------------------------------------------------------------
        */

        .services-main-page .case-studies-image {
            width: 600px;
            max-width: 100%;
            aspect-ratio: 3 / 2;
        }

        .services-main-page .case-studies-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }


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
