<x-userlayout :seo-service="$service">

    <!-- Main Section -->
    <main>
        <!-- Banner Page Section -->
        <section class="section banner-page banner-single-service">
            <div class="hero-container">
                <div class="banner-page__inner-container">
                    <h1>{{ $service->name }}</h1>
                    <nav class="breadcrumb">
                        <a href="{{ route('users.home') }}">Home</a>
                        <span class="separator">/</span>
                        <a href="{{ route('users.services') }}">Services</a>
                        <span class="separator">/</span>
                        <span class="current">{{ $service->name }}</span>
                    </nav>
                </div>
            </div>
        </section>

        <!-- Single Service Section -->
        <section class="section">
            <div class="hero-container overflow-hidden">
                <div class="row row-cols-lg-2 row-cols-1 grid-gap-5">
                    <div class="col col-lg-8">
                        <div class="d-flex flex-column flex-gap-2">
                            <div class="image-container single-service-image">
                                <img src="{{ asset('storage/services/' . $service->image) }}" alt="{{ $service->image_alt_tag }}" class="img-fluid" width="600" height="400">
                            </div>
                            <h3>Overview</h3>
                            <div>
                                {!! $service->description !!}
                            </div>
                        </div>
                    </div>
                    <div class="col col-lg-4">
                        <div class="d-flex flex-column flex-gap-5">
                            <div class="single-service__recent-container">
                                <h4>Recent Services</h4>
                                <div class="single-service__divider"></div>
                                <div class="single-service__recent-link-container">
                                    @php
                                        $relatedServices = collect([$previous, $next])
                                            ->filter(fn ($relatedService) => $relatedService && $relatedService->isNot($service))
                                            ->unique('id');
                                    @endphp
                                    @forelse($relatedServices as $relatedService)
                                        <a href="{{ route('users.servicedetails', ['slug' => $relatedService->slug]) }}" class="btn btn-service-link">
                                            <span>{{ $relatedService->name }}</span>
                                            <i class="fa-solid fa-chevron-circle-right service-link-icon"></i>
                                        </a>
                                    @empty
                                        <a href="{{ route('users.services') }}" class="btn btn-service-link">
                                            <span>View all services</span>
                                            <i class="fa-solid fa-chevron-circle-right service-link-icon"></i>
                                        </a>
                                    @endforelse
                                </div>
                            </div>

                            <div class="card card__single-service-cta">
                                <div class="spacer"></div>
                                <h4>Book Your Free Accounting & Tax Consultation Today</h4>
                                <a href="{{ route('users.contactus') }}" class="single-service-cta__link-wrapper">
                                    <span>Contact us</span>
                                    <i class="fa-solid fa-chevron-circle-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</x-userlayout>
