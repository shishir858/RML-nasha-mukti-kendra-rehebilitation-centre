

<?php include __DIR__ . '/../service-data.php'; ?>

<!-- Services Banner -->
<section class="position-relative text-white text-center py-5 mb-5" style="background: url('assets/images/banner-1.jpeg') center center/cover no-repeat; min-height: 260px;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(1,61,148,0.7); z-index:1;"></div>
    <div class="container position-relative" style="z-index:2;">
        <h1 class="display-5 fw-bold mb-2">Our Services</h1>
        <p class="lead mb-0">Comprehensive, compassionate care for every stage of recovery</p>
    </div>
</section>

<section class="py-5 services-section animate__animated animate__fadeInUp">
    <div class="container">
        <div class="row g-4">
            <?php foreach($services as $service): ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-lg border-0 animate__animated animate__zoomIn service-card-modern">
                        <img src="<?php echo $service['image']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($service['title']); ?>">
                        <div class="card-body">
                            <h5 class="card-title fw-bold" style="color: var(--brand-blue);"><?php echo htmlspecialchars($service['title']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars($service['short']); ?></p>
                            <a href="index.php?page=service-details&id=<?php echo $service['id']; ?>" class="btn btn-warning btn-sm mt-2 px-4 fw-bold">Read More</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
