<x-userlayout>

    <!-- Main Section -->
    <main>
        <!-- Banner Page Section -->
        <section class="section banner-page banner-contact">
            <div class="hero-container">
                <div class="banner-page__inner-container">
                    <h1>Contact Us Today</h1>
                    <nav class="breadcrumb">
                        <a href="{{ route('users.home') }}">Home</a>
                        <span class="separator">/</span>
                        <a href="{{ route('users.contactus') }}" class="current">Contact Us</a>
                    </nav>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section class="section">
            <div class="hero-container overflow-hidden">
                <div class="row row-cols-lg-3 row-cols-1 grid-gap-5">
                    <div class="col">
                        <div class="d-flex flex-column flex-gap-2">
                            <span class="sub-heading">Get in Touch</span>
                            <h2>Talk to Our Specialists</h2>
                            <div>
                                <p>We're here to answer your questions & help you find the right financial solutions.</p>
                                <p>Whether you need accounting support, tax advice, or business consultation, our team is ready to assist.</p>
                            </div>
                            <h4>Social Media</h4>
                            <div class="d-flex flex-row align-items-center flex-gap-1">
                                <a href="{{ !empty($contact->instagram) ? $contact->instagram : 'N/A' }}" class="social-icon-contact">
                                    <i class="fa-brands fa-instagram"></i>
                                </a>
                                <a href="{{ !empty($contact->facebook) ? $contact->facebook : 'N/A' }}" class="social-icon-contact">
                                    <i class="fa-brands fa-facebook"></i>
                                </a>
                                <a href="{{ !empty($contact->twitter) ? $contact->twitter : 'N/A' }}" class="social-icon-contact">
                                    <i class="fa-brands fa-twitter"></i>
                                </a>
                                <a href="{{ !empty($contact->youtube) ? $contact->youtube : 'N/A' }}" class="social-icon-contact">
                                    <i class="fa-brands fa-youtube"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="d-flex flex-column flex-gap-2">

                            <div class="alert success success-message-contact hidden">
                                <span class="check-icon"><i class="fa-solid fa-2xl fa-check"></i></span>
                                <p>Thank you! Form submitted successfully.</p>
                            </div>
                            
                            <div class="alert error error-message-contact hidden">
                                <span class="cross-icon"><i class="fa-solid fa-2xl fa-xmark"></i></span>
                                <p>Oops! Form submission failed. Please try again.</p>
                            </div>

                            <div class="card__contact-card">
                                <h4 class="text-center">Have a question or need a consultation?</h4>
                                <form id="contact-form" action="#" method="post" class="form">
                                    <div class="row row-cols-md-2 row-cols-1 grid-gap-3">
                                        <div class="col">
                                            <input type="text" name="name" id="name" placeholder="Full Name">
                                        </div>
                                        <div class="col">
                                            <input type="email" name="email" id="email" placeholder="Email Address">
                                        </div>
                                    </div>
                                    <input type="text" name="subject" id="subject" placeholder="Subject">
                                    <textarea name="message" id="message" rows="4" placeholder="Message"></textarea>
                                    <button type="submit" class="btn btn-accent">
                                        <span class="btn-title">Send Message</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="d-flex flex-column flex-gap-4">
                            <h4>Contact Information</h4>

                            <div class="contact__info-item-container">

                                <div class="contact__info-item">
                                    <i class="fa-solid fa-location-dot contact-info-icon"></i>
                                    <div class="d-flex flex-column flex-gap-1">
                                        <h5>Phone</h5>
                                        <h6>{{ !empty($contact->phones) ? implode(', ', $contact->phones) : 'N/A' }}</h6>
                                    </div>
                                </div>
    
                                <div class="contact__info-item">
                                    <i class="fa-solid fa-envelope contact-info-icon"></i>
                                    <div class="d-flex flex-column flex-gap-1">
                                        <h5>Email</h5>
                                        <h6>{{ !empty($contact->emails) ? $contact->emails[0] : 'N/A' }}</h6>
                                    </div>
                                </div>
    
                                <div class="contact__info-item">
                                    <i class="fa-solid fa-clock contact-info-icon"></i>
                                    <div class="d-flex flex-column flex-gap-1">
                                        <h5>Bussiness Hours</h5>
                                        <h6>Monday - Friday: 9:00 AM - 6:00 PM Saturday - Sunday: Closed</h6>
                                    </div>
                                </div>
    
                                <div class="contact__info-item">
                                    <i class="fa-solid fa-home contact-info-icon"></i>
                                    <div class="d-flex flex-column flex-gap-1">
                                        <h5>Head Office</h5>
                                        <h6>{{ !empty($contact->address) ? $contact->address : 'N/A' }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Maps Section -->
        <section class="section p-0">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.5333459809844!2d76.64517757355182!3d10.77040245930785!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba86d58c38e1687%3A0x1a96f85656ac823a!2sM%20S%20ASSOCIATES!5e0!3m2!1sen!2sin!4v1786265815647!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
        </section>

        
    </main>
</x-userlayout>