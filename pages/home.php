

<!-- Hero Section with Background Video and Overlay -->
<section class="hero-section-video position-relative text-white text-center animate__animated animate__fadeIn" style="min-height: 520px;">
  <video autoplay loop muted playsinline class="hero-bg-video w-100 h-100 position-absolute top-0 start-0 object-fit-cover" style="z-index:1;">
    <source src="https://www.w3schools.com/howto/rain.mp4" type="video/mp4">
    <!-- Example royalty-free video. Replace with a more relevant one if needed. -->
  </video>
  <div class="hero-overlay position-absolute top-0 start-0 w-100 h-100" style="background: rgba(1,61,148,0.7); z-index:2;"></div>
    <div class="container position-relative" style="z-index:3;">
        <div class="row align-items-center justify-content-center flex-lg-row flex-column-reverse" style="min-height: 420px;">
            <div class="col-lg-7 text-center text-lg-start mb-4 mb-lg-0">
                <h1 class="display-4 fw-bold mb-3">Welcome to RML Nasha Mukti Kendra & Rehabilitation Centre</h1>
                <p class="lead mb-4">Your trusted partner in de-addiction and wellness for over a decade. Professional, compassionate, and result-driven care for lasting recovery.</p>
                <a href="/contact" class="btn btn-warning btn-lg shadow">Get Help Now</a>
            </div>
            <div class="col-lg-5 mb-4 mb-lg-0">
                <div id="mainCarousel" class="carousel slide shadow rounded" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="assets/images/slider-1.jpeg" class="d-block w-100 rounded" alt="Banner 1">
                        </div>
                        <div class="carousel-item">
                            <img src="assets/images/slider-2.jpeg" class="d-block w-100 rounded" alt="Banner 2">
                        </div>
                        <div class="carousel-item">
                            <img src="assets/images/banner-1.jpeg" class="d-block w-100 rounded" alt="Banner 3">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Why Choose Us Section -->
<section class="py-5 bg-white animate__animated animate__fadeInUp">
    <div class="container">
        <h2 class="fw-bold text-center mb-5" style="color: var(--brand-green);">Why Choose Us?</h2>
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="p-4 shadow rounded h-100">
                    <i class="bi bi-shield-check fs-1 mb-3 text-success"></i>
                    <h5 class="fw-bold">Certified & Trusted</h5>
                    <p class="small">Govt. approved, 15+ years experience, 1000s of lives changed.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 shadow rounded h-100">
                    <i class="bi bi-people-fill fs-1 mb-3 text-primary"></i>
                    <h5 class="fw-bold">Expert Team</h5>
                    <p class="small">Doctors, counselors, and support staff with deep expertise.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 shadow rounded h-100">
                    <i class="bi bi-heart-pulse fs-1 mb-3 text-danger"></i>
                    <h5 class="fw-bold">Holistic Care</h5>
                    <p class="small">Medical, psychological, and wellness therapies under one roof.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 shadow rounded h-100">
                    <i class="bi bi-clock-history fs-1 mb-3 text-warning"></i>
                    <h5 class="fw-bold">24x7 Support</h5>
                    <p class="small">Round-the-clock care and emergency assistance for all patients.</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- About Section (Attractive with Background Image & Overlay) -->
<section class="py-5 about-section animate__animated animate__fadeInUp position-relative" style="background: url('assets/images/banner-2.jpeg') center center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(17,135,96,0.85); z-index:1;"></div>
    <div class="container position-relative" style="z-index:2;">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0">
                <div class="bg-white rounded shadow p-4 h-100 d-flex flex-column align-items-center justify-content-center">
                    <img src="assets/images/banner-2.jpeg" class="img-fluid rounded mb-3" alt="About RML" style="max-width:320px;">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-hospital fs-2 text-success"></i>
                        <span class="badge bg-success">15+ Years of Care</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 text-white">
                <h2 class="fw-bold mb-3">About Us</h2>
                <p class="lead">With more than 10 years of experience, <span class="fw-bold" style="color: var(--brand-yellow);">RML Nasha Mukti Kendra & Rehabilitation Centre</span> is dedicated to helping individuals overcome addiction and lead fulfilling lives. Our expert team provides compassionate care and evidence-based treatments in a supportive environment.</p>
                <ul class="list-unstyled mb-4">
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i>Govt. Certified & Trusted</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i>Personalized, holistic treatment</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i>Confidential & family-friendly</li>
                </ul>
                <a href="/about" class="btn btn-warning text-dark fw-bold shadow">Learn More</a>
            </div>
        </div>
    </div>
</section>

<!-- Services Section (Dynamic, Attractive Cards) -->
<?php include 'service-data.php'; ?>
<section class="py-5 services-section animate__animated animate__fadeInUp">
    <div class="container">
        <h2 class="fw-bold text-center mb-5">Our Services</h2>
        <div class="row g-4">
            <?php foreach(array_slice($services,0,6) as $service): ?>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-lg animate__animated animate__zoomIn position-relative service-card-gradient" style="overflow:hidden;">
                        <div style="background: linear-gradient(120deg, var(--brand-yellow) 0%, var(--brand-green) 100%); height: 6px; width: 100%; position: absolute; top: 0; left: 0;"></div>
                        <img src="<?php echo $service['image']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($service['title']); ?>" style="height:220px; object-fit:cover; border-radius: 0 0 16px 16px;">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title fw-bold mb-2" style="color: var(--brand-blue);">
                                    <i class="bi bi-star-fill me-2 text-warning"></i><?php echo htmlspecialchars($service['title']); ?>
                                </h5>
                                <p class="card-text mb-3"><?php echo htmlspecialchars($service['short']); ?></p>
                            </div>
                            <a href="/service-details.php?id=<?php echo $service['id']; ?>" class="btn btn-success btn-sm fw-bold shadow">Read More <i class="bi bi-arrow-right"></i></a>
                        </div>
                        <span class="badge bg-danger position-absolute top-0 end-0 m-2 shadow">Top</span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="/services" class="btn btn-outline-primary btn-lg">View All Services</a>
        </div>
    </div>
</section>


<!-- Animated Counters Section (Gradient, Rounded, Container) -->
<section class="py-5 animate__animated animate__fadeInUp">
    <div class="container">
        <div class="p-4 p-md-5 rounded-4 shadow-lg mx-auto" style="background: linear-gradient(120deg, var(--brand-green) 0%, var(--brand-yellow) 100%);">
            <div class="row text-center align-items-center">
                <div class="col-md-3 mb-4 mb-md-0">
                    <div class="display-4 fw-bold" style="color: #fff; text-shadow: 1px 1px 8px rgba(0,0,0,0.12);" id="counter-years">15+</div>
                    <div class="small text-white-50">Years Experience</div>
                </div>
                <div class="col-md-3 mb-4 mb-md-0">
                    <div class="display-4 fw-bold" style="color: #fff; text-shadow: 1px 1px 8px rgba(0,0,0,0.12);" id="counter-patients">5000+</div>
                    <div class="small text-white-50">Patients Treated</div>
                </div>
                <div class="col-md-3 mb-4 mb-md-0">
                    <div class="display-4 fw-bold" style="color: #fff; text-shadow: 1px 1px 8px rgba(0,0,0,0.12);" id="counter-success">98%</div>
                    <div class="small text-white-50">Success Rate</div>
                </div>
                <div class="col-md-3">
                    <div class="display-4 fw-bold" style="color: #fff; text-shadow: 1px 1px 8px rgba(0,0,0,0.12);" id="counter-centers">3</div>
                    <div class="small text-white-50">Centers in NCR</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Team Section (Short) -->
<section class="py-5 bg-white animate__animated animate__fadeInUp">
    <div class="container">
        <h2 class="fw-bold text-center mb-5" style="color: var(--brand-blue);">Meet Our Team</h2>
        <div class="row justify-content-center g-4">
            <div class="col-md-4 text-center">
                <div class="p-4 shadow rounded h-100">
                    <img src="https://ui-avatars.com/api/?name=Dr+R+Sharma&background=116760&color=fff&size=96" class="rounded-circle mb-3" alt="Dr. R Sharma">
                    <h6 class="fw-bold mb-1">Dr. R Sharma</h6>
                    <div class="small text-muted mb-2">Chief Medical Officer</div>
                    <p class="small">15+ years in addiction medicine, passionate about patient recovery.</p>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="p-4 shadow rounded h-100">
                    <img src="https://ui-avatars.com/api/?name=Ms+S+Verma&background=feb736&color=fff&size=96" class="rounded-circle mb-3" alt="Ms. S Verma">
                    <h6 class="fw-bold mb-1">Ms. S Verma</h6>
                    <div class="small text-muted mb-2">Lead Counselor</div>
                    <p class="small">Expert in behavioral therapy and family counseling for addiction.</p>
                </div>
            </div>
            <div class="col-md-4 text-center">
                <div class="p-4 shadow rounded h-100">
                    <img src="https://ui-avatars.com/api/?name=Mr+P+Singh&background=c32b10&color=fff&size=96" class="rounded-circle mb-3" alt="Mr. P Singh">
                    <h6 class="fw-bold mb-1">Mr. P Singh</h6>
                    <div class="small text-muted mb-2">Wellness Coach</div>
                    <p class="small">Yoga, meditation, and holistic wellness specialist.</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Our Process Section (Gradient Background, Rounded) -->
<section class="py-5 animate__animated animate__fadeInUp">
    <div class="container">
        <div class="p-4 p-md-5 rounded-4 shadow-lg mx-auto" style="background: linear-gradient(120deg, var(--brand-red) 0%, var(--brand-yellow) 100%);">
            <h2 class="fw-bold text-center mb-5 text-white" style="text-shadow:1px 1px 8px rgba(0,0,0,0.12);">How We Work</h2>
            <div class="row g-4 text-center align-items-center">
                <div class="col-md-3">
                    <div class="p-4 shadow rounded h-100 bg-white bg-opacity-75">
                        <i class="bi bi-person-check fs-1 mb-3 text-success"></i>
                        <h6 class="fw-bold">Assessment</h6>
                        <p class="small">Personalized evaluation and treatment planning.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-4 shadow rounded h-100 bg-white bg-opacity-75">
                        <i class="bi bi-capsule-pill fs-1 mb-3 text-primary"></i>
                        <h6 class="fw-bold">Detox & Care</h6>
                        <p class="small">Safe medical detox and round-the-clock care.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-4 shadow rounded h-100 bg-white bg-opacity-75">
                        <i class="bi bi-chat-dots fs-1 mb-3 text-warning"></i>
                        <h6 class="fw-bold">Therapy</h6>
                        <p class="small">Counseling, group therapy, and family support.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-4 shadow rounded h-100 bg-white bg-opacity-75">
                        <i class="bi bi-emoji-smile fs-1 mb-3 text-danger"></i>
                        <h6 class="fw-bold">Aftercare</h6>
                        <p class="small">Relapse prevention and lifelong support.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Awards & Certifications Section -->
<section class="py-5 bg-white animate__animated animate__fadeInUp">
    <div class="container">
        <h2 class="fw-bold text-center mb-5" style="color: var(--brand-yellow);">Awards & Certifications</h2>
        <div class="row justify-content-center g-4">
            <div class="col-md-3 text-center">
                <div class="p-4 shadow rounded h-100">
                    <i class="bi bi-award fs-1 mb-3 text-warning"></i>
                    <h6 class="fw-bold mb-1">Govt. Certified</h6>
                    <div class="small text-muted">Recognized by health authorities</div>
                </div>
            </div>
            <div class="col-md-3 text-center">
                <div class="p-4 shadow rounded h-100">
                    <i class="bi bi-star-fill fs-1 mb-3 text-success"></i>
                    <h6 class="fw-bold mb-1">Best Rehab 2024</h6>
                    <div class="small text-muted">Awarded for excellence in care</div>
                </div>
            </div>
            <div class="col-md-3 text-center">
                <div class="p-4 shadow rounded h-100">
                    <i class="bi bi-patch-check-fill fs-1 mb-3 text-primary"></i>
                    <h6 class="fw-bold mb-1">ISO 9001:2015</h6>
                    <div class="small text-muted">Quality management certified</div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Testimonials Section with Banner Background, Overlay, and Slider -->
<section class="py-5 position-relative testimonials-section animate__animated animate__fadeInUp" style="background: url('assets/images/banner-3.jpeg') center center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(1,61,148,0.85); z-index:1;"></div>
    <div class="container position-relative" style="z-index:2;">
        <h2 class="fw-bold text-center mb-5 text-white">What Our Clients Say</h2>
        <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="row justify-content-center">
                        <div class="col-md-8 col-lg-6">
                            <div class="testimonial-card bg-white bg-opacity-75 rounded-4 shadow-lg p-4 text-center mx-auto">
                                <div class="mb-3">
                                    <img src="https://ui-avatars.com/api/?name=Rajesh+Kumar&background=116760&color=fff&size=64" class="rounded-circle border border-3 border-warning" alt="Rajesh Kumar">
                                </div>
                                <p class="fs-5 mb-3 fst-italic">"RML Nasha Mukti Kendra changed my life. The staff is caring and the environment is very supportive."</p>
                                <h6 class="fw-bold mb-0">Rajesh Kumar</h6>
                                <div class="text-warning small mb-2">★★★★★</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="row justify-content-center">
                        <div class="col-md-8 col-lg-6">
                            <div class="testimonial-card bg-white bg-opacity-75 rounded-4 shadow-lg p-4 text-center mx-auto">
                                <div class="mb-3">
                                    <img src="https://ui-avatars.com/api/?name=Sunita+Sharma&background=feb736&color=fff&size=64" class="rounded-circle border border-3 border-success" alt="Sunita Sharma">
                                </div>
                                <p class="fs-5 mb-3 fst-italic">"Best rehabilitation centre in Ghaziabad. Highly recommended for anyone seeking real recovery."</p>
                                <h6 class="fw-bold mb-0">Sunita Sharma</h6>
                                <div class="text-warning small mb-2">★★★★★</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="row justify-content-center">
                        <div class="col-md-8 col-lg-6">
                            <div class="testimonial-card bg-white bg-opacity-75 rounded-4 shadow-lg p-4 text-center mx-auto">
                                <div class="mb-3">
                                    <img src="https://ui-avatars.com/api/?name=Amit+Singh&background=c32b10&color=fff&size=64" class="rounded-circle border border-3 border-primary" alt="Amit Singh">
                                </div>
                                <p class="fs-5 mb-3 fst-italic">"Professional team and excellent facilities. Thank you for helping my brother!"</p>
                                <h6 class="fw-bold mb-0">Amit Singh</h6>
                                <div class="text-warning small mb-2">★★★★★</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5 bg-light animate__animated animate__fadeInUp">
    <div class="container">
        <h2 class="fw-bold text-center mb-5" style="color: var(--brand-green);">Frequently Asked Questions</h2>
        <div class="accordion" id="faqAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header" id="faq1">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                        What is the admission process?
                    </button>
                </h2>
                <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="faq1" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Call us or visit our center for a confidential assessment. We guide you through paperwork and admission.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="faq2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                        Are family visits allowed?
                    </button>
                </h2>
                <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="faq2" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Yes, family visits are encouraged as part of the recovery process, with scheduled timings.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="faq3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                        Is treatment confidential?
                    </button>
                </h2>
                <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="faq3" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Absolutely. All patient information and treatment details are kept strictly confidential.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="faq4">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                        What types of addiction do you treat?
                    </button>
                </h2>
                <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="faq4" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        We treat alcohol, drug, and other substance addictions, as well as behavioral addictions. Contact us for details.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="faq5">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                        What facilities are available at your center?
                    </button>
                </h2>
                <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="faq5" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        We offer comfortable accommodation, nutritious meals, medical supervision, counseling, recreational activities, and more.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="faq6">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="false" aria-controls="collapse6">
                        How long does the treatment program last?
                    </button>
                </h2>
                <div id="collapse6" class="accordion-collapse collapse" aria-labelledby="faq6" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        The duration varies based on individual needs, but most programs range from 1 to 6 months. We provide personalized plans.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="faq7">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse7" aria-expanded="false" aria-controls="collapse7">
                        Do you provide aftercare support?
                    </button>
                </h2>
                <div id="collapse7" class="accordion-collapse collapse" aria-labelledby="faq7" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Yes, we offer aftercare and relapse prevention support to help clients maintain long-term recovery.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="faq8">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse8" aria-expanded="false" aria-controls="collapse8">
                        Is there a medical team available 24/7?
                    </button>
                </h2>
                <div id="collapse8" class="accordion-collapse collapse" aria-labelledby="faq8" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        Yes, our center is staffed with qualified medical professionals available round the clock for emergencies and care.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Contact Section CTA - Banner Style -->
<section class="py-5 position-relative contact-cta-section animate__animated animate__fadeInUp" style="background: url('assets/images/banner-2.jpeg') center center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(1,61,148,0.85); z-index:1;"></div>
    <div class="container position-relative" style="z-index:2;">
        <div class="row justify-content-center align-items-center">
            <div class="col-lg-8 text-center text-white">
                <h2 class="fw-bold mb-3 display-5">Ready to Start Your Recovery?</h2>
                <p class="lead mb-4">Take the first step towards a healthier, addiction-free life. Our team is here to support you with compassion and confidentiality.</p>
                <div class="d-flex flex-column flex-md-row justify-content-center gap-3 mt-4">
                    <a href="#enquiry-form" class="btn btn-warning btn-lg px-5 fw-bold shadow">Enquire Now</a>
                    <a href="/contact" class="btn btn-outline-light btn-lg px-5 fw-bold shadow">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</section>
