
<?php
include __DIR__ . '/../service-data.php';
$serviceId = isset($_GET['id']) ? intval($_GET['id']) : 0;
$service = null;
foreach ($services as $s) {
		if ($s['id'] === $serviceId) {
				$service = $s;
				break;
		}
}
if (!$service) {
		header('Location: index.php?page=services');
		exit;
}
?>


<!-- Service Details Blog/Product Style -->
<section class="service-details-hero position-relative text-white text-center py-5 mb-5" style="background: url('<?php echo $service['image']; ?>') center center/cover no-repeat; min-height: 320px;">
	<div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(1,61,148,0.7); z-index:1;"></div>
	<div class="container position-relative" style="z-index:2;">
		<h1 class="display-4 fw-bold mb-2"><?php echo htmlspecialchars($service['title']); ?></h1>
		<div class="d-flex justify-content-center align-items-center gap-3 flex-wrap mb-2">
			<span class="badge bg-success px-3 py-2">RML Nasha Mukti Kendra</span>
			<span class="badge bg-warning text-dark px-3 py-2">Professional Care</span>
		</div>
		<p class="lead mb-0"><?php echo htmlspecialchars($service['short_desc'] ?? $service['short']); ?></p>
	</div>
</section>

<section class="service-detail-blog py-5 animate__animated animate__fadeInUp">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-10">
				<div class="card shadow-lg border-0 rounded-4 overflow-hidden">
					<div class="row g-0">
						<div class="col-md-6 d-flex align-items-stretch">
							<img src="<?php echo $service['image']; ?>" class="img-fluid w-100 h-100 object-fit-cover" style="min-height:320px;max-height:420px;object-fit:cover;" alt="<?php echo htmlspecialchars($service['title']); ?>">
						</div>
						<div class="col-md-6 d-flex align-items-center">
							<div class="p-4 p-md-5 w-100">
								<h2 class="fw-bold mb-3" style="color: var(--brand-blue);">Why Choose This Service?</h2>
								<p class="lead mb-3"><?php echo htmlspecialchars($service['long_desc'] ?? $service['details']); ?></p>
								<?php if (!empty($service['features'])): ?>
								<div class="mb-4">
									<h5 class="fw-bold mb-2" style="color: var(--brand-green);">Key Features</h5>
									<ul class="list-unstyled mb-0">
										<?php foreach ($service['features'] as $feature): ?>
											<li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i><?php echo htmlspecialchars($feature); ?></li>
										<?php endforeach; ?>
									</ul>
								</div>
								<?php endif; ?>
								<a href="index.php?page=services" class="btn btn-warning px-4 fw-bold">&#8592; Back to Services</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
