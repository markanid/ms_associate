<x-userlayout>
    <!-- Main Section -->
    <main>
        <!-- Banner Page Section -->
        <section class="section banner-page banner-about">
            <div class="hero-container">
                <div class="banner-page__inner-container">
                    <h1>Privacy & Policy</h1>
                    <nav class="breadcrumb">
                        <a href="{{ route('users.home') }}">Home</a>
                        <span class="separator">/</span>
                        <a href="{{ route('users.privacy-policy') }}" class="current">Privacy & Policy</a>
                    </nav>
                </div>
            </div>
        </section>

        <!-- Privacy Policy Section -->
        <section class="section privacy-policy-page">
            <div class="hero-container">
                <div class="privacy-policy__content">
                    <span class="sub-heading">Privacy Commitment</span>
                    <h2>How We Protect Your Information</h2>
                    <p>
                        MS Associates respects your privacy and is committed to protecting the personal information
                        you share with us through our website, contact forms, consultations, and professional services.
                        This policy explains how we collect, use, store, and safeguard your information.
                    </p>

                    <div class="privacy-policy__section">
                        <h4>Information We Collect</h4>
                        <p>
                            We may collect your name, phone number, email address, business details, documents, messages,
                            and other information you choose to provide when you contact us or request our accounting,
                            tax, compliance, or advisory services.
                        </p>
                    </div>

                    <div class="privacy-policy__section">
                        <h4>How We Use Your Information</h4>
                        <p>
                            Your information is used to respond to enquiries, provide professional services, maintain
                            client records, communicate service updates, meet legal or regulatory requirements, and
                            improve the quality of our website and client support.
                        </p>
                    </div>

                    <div class="privacy-policy__section">
                        <h4>Information Sharing</h4>
                        <p>
                            We do not sell or rent your personal information. We may share information only when required
                            to deliver requested services, comply with law, work with authorized service providers, or
                            protect our legal rights and business operations.
                        </p>
                    </div>

                    <div class="privacy-policy__section">
                        <h4>Data Security</h4>
                        <p>
                            We use reasonable administrative, technical, and physical safeguards to protect your
                            information from unauthorized access, misuse, loss, or disclosure. However, no online
                            transmission or storage method can be guaranteed to be completely secure.
                        </p>
                    </div>

                    <div class="privacy-policy__section">
                        <h4>Cookies and Website Usage</h4>
                        <p>
                            Our website may use cookies or similar technologies to improve site performance, understand
                            visitor activity, and provide a better browsing experience. You can manage cookie preferences
                            through your browser settings.
                        </p>
                    </div>

                    <div class="privacy-policy__section">
                        <h4>Your Rights</h4>
                        <p>
                            You may request access, correction, or deletion of your personal information, subject to
                            applicable legal, professional, and record-keeping obligations. To make a request, please
                            contact us using the details provided on our contact page.
                        </p>
                    </div>

                    <div class="privacy-policy__section">
                        <h4>Policy Updates</h4>
                        <p>
                            We may update this Privacy & Policy page from time to time. Any changes will be posted on
                            this page with the updated content taking effect from the date it is published.
                        </p>
                    </div>

                    <div class="privacy-policy__section">
                        <h4>Contact Us</h4>
                        <p>
                            If you have questions about this policy or how your information is handled, please contact
                            MS Associates through the details listed on our Contact Us page.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <style>
        .privacy-policy-page .privacy-policy__content {
            max-width: 960px;
            margin: 0 auto;
        }

        .privacy-policy-page h2 {
            margin-bottom: 24px;
        }

        .privacy-policy-page p {
            margin-bottom: 0;
        }

        .privacy-policy__section {
            margin-top: 30px;
        }

        .privacy-policy__section h4 {
            margin-bottom: 12px;
        }
    </style>
</x-userlayout>
