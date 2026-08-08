<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help & Support - Vehicle Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{asset('assets/css/styles.css')}}">
</head>
<body>
    
    @include('userdash.partials.sidebar')

        <div class="content-area">
            <div class="page-header">
                <div>
                    <h2>Help & Support</h2>
                    <p>Find answers to common questions or get in touch with our team</p>
                </div>
            </div>

    
            <div class="support-search mb-4">
                <input type="text" class="form-control" placeholder="Search for help articles, feature or topics...">
                <i class="bi bi-search"></i>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-lg-4 col-md-6">
                    <div class="support-card">
                        <div class="support-icon">
                            <i class="bi bi-chat-dots"></i>
                        </div>
                        <h4>Contact Support</h4>
                        <p>Get help from our support team</p>
                        <a href="https://wa.me/94700000000?text=Hello, I need help with the Vehicle Marketplace." 
           class="btn btn-success" 
           target="_blank">
           Start Chat
        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="support-card">
                        <div class="support-icon">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <h4>Email Support</h4>
                        <p>Send us a detailed message</p>
                        <button class="btn btn-primary">Send Email</button>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="support-card">
                        <div class="support-icon">
                            <i class="bi bi-telephone"></i>
                        </div>
                        <h4>Phone Support</h4>
                        <p>Speak with a representative</p>
                        <button class="btn btn-purple">Call Now</button>
                    </div>
                </div>
            </div>

            <div class="section-card">
                <h3 class="section-title">Frequently Asked Questions</h3>
                
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                How do I post a vehicle ad?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Simply click on "Post Ad" in the navigation menu, fill out the vehicle details form, upload photos, and submit. Your ad will be live within 24 hours after review.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                How do I become a certified broker?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Visit our "Broker Register" page and complete the multi-step application process. You'll need to provide your license information, insurance details, and professional references.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                What payment methods do you accept?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We accept all major credit cards, PayPal, bank transfers, and financing options through our partner lenders for qualified buyers.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                How do I report a suspicious listing?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Click the "Report" button on any listing or contact our support team directly. We take all reports seriously and investigate within 24 hours.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                Can I edit my listing after posting?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes! Go to "My Ads", find your listing, and click the "Edit" button. You can update photos, price, description, and other details at any time.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                                How does the boost feature work?
                            </button>
                        </h2>
                        <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Boosting your listing increases its visibility in search results and featured sections. Choose your boost duration and budget, and your listing will appear more prominently to potential buyers.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('assets/js/script.js')}}"></script>
</body>
</html>