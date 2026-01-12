

<!-- Contact Banner -->
<section class="position-relative text-white text-center py-5 mb-5" style="background: url('assets/images/banner-3.jpeg') center center/cover no-repeat; min-height: 260px;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(1,61,148,0.7); z-index:1;"></div>
    <div class="container position-relative" style="z-index:2;">
        <h1 class="display-5 fw-bold mb-2">Contact Us</h1>
        <p class="lead mb-0">We're here to help you 24/7. Reach out for confidential support.</p>
    </div>
</section>


<section class="py-5 contact-section animate__animated animate__fadeInUp">
    <div class="container">
        <div class="row g-5 align-items-stretch">
            <div class="col-lg-6 mb-4 mb-lg-0 d-flex flex-column justify-content-between">
                <div class="card shadow-lg border-0 rounded-4 p-4 h-100 bg-white">
                    <h2 class="fw-bold mb-3" style="color: var(--brand-blue);">Contact Information</h2>
                    <div class="mb-3 d-flex align-items-center"><i class="bi bi-geo-alt-fill fs-3 text-success me-3"></i>
                        <div>
                            <div class="fw-bold">Address</div>
                            <div class="small">Main banthla, chirori road, new mokhsdham madir, loni, Ghaziabad, Uttar Pradesh 201102</div>
                        </div>
                    </div>
                    <div class="mb-3 d-flex align-items-center"><i class="bi bi-telephone-fill fs-3 text-primary me-3"></i>
                        <div>
                            <div class="fw-bold">Phone</div>
                            <a href="tel:78300067984" class="text-primary text-decoration-none">78300067984</a>, <a href="tel:8882868584" class="text-primary text-decoration-none">8882868584</a>
                        </div>
                    </div>
                    <div class="mb-3 d-flex align-items-center"><i class="bi bi-envelope-fill fs-3 text-danger me-3"></i>
                        <div>
                            <div class="fw-bold">Email</div>
                            <a href="mailto:info@rmlnashamuktikendra.com" class="text-danger text-decoration-none">info@rmlnashamuktikendra.com</a>
                        </div>
                    </div>
                    <div class="mb-3 d-flex align-items-center"><i class="bi bi-clock-history fs-3 text-warning me-3"></i>
                        <div>
                            <div class="fw-bold">Timings</div>
                            <div class="small">Open 24/7</div>
                        </div>
                    </div>
                    <div class="mb-3 d-flex align-items-center gap-2">
                        <a href="https://facebook.com" class="top-header-icon" title="Facebook" target="_blank"><i class="bi bi-facebook"></i></a>
                        <a href="https://instagram.com" class="top-header-icon" title="Instagram" target="_blank"><i class="bi bi-instagram"></i></a>
                        <a href="https://wa.me/78300067984" class="top-header-icon" title="WhatsApp" target="_blank"><i class="bi bi-whatsapp"></i></a>
                    </div>
                    <div class="rounded-4 overflow-hidden mt-3 shadow-sm" style="min-height:180px;">
                        <iframe src="https://www.google.com/maps?q=Main+banthla,+chirori+road,+new+mokhsdham+madir,+loni,+Ghaziabad,+Uttar+Pradesh+201102&output=embed" width="100%" height="180" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-flex align-items-center">
                <div class="card shadow-lg border-0 rounded-4 p-4 w-100 bg-white">
                    <h2 class="fw-bold mb-3 text-center" style="color: var(--brand-blue);">Send Us a Message</h2>
                    <form id="contactForm" method="post" action="contact-mailer.php">
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="phone" name="phone" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email">
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100 fw-bold">Send</button>
                        <div id="formMsg" class="mt-3"></div>
                    </form>
                    <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        var form = document.getElementById('contactForm');
                        var msg = document.getElementById('formMsg');
                        form.addEventListener('submit', function(e) {
                            e.preventDefault();
                            msg.innerHTML = '';
                            var formData = new FormData(form);
                            fetch('contact-mailer.php', {
                                method: 'POST',
                                body: formData
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    msg.innerHTML = '<div class="alert alert-success">Thank you! Your message has been sent.</div>';
                                    form.reset();
                                } else {
                                    msg.innerHTML = '<div class="alert alert-danger">Sorry, there was an error sending your message. Please try again later.</div>';
                                }
                            })
                            .catch(() => {
                                msg.innerHTML = '<div class="alert alert-danger">Sorry, there was an error sending your message. Please try again later.</div>';
                            });
                        });
                    });
                    </script>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
