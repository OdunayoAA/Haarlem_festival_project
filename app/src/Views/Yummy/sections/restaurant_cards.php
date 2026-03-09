<?php
// Expects $data['restaurants'] as YummyRestaurant[]
$restaurants = $data['restaurants'] ?? [];
?>

<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center g-4 mb-4">
            <div class="col-md-8">
                <p class="text-uppercase text-muted small mb-1">Food Experience</p>
                <h2 class="fw-bold mb-2">Our Restaurants</h2>
                <p class="text-muted">Pick a restaurant, see sessions and book your seats.</p>
            </div>
        </div>

        <div class="row g-4">
            <?php if (empty($restaurants)): ?>
                <p class="text-muted">No restaurants available yet.</p>
            <?php else: ?>
                <?php foreach ($restaurants as $r): ?>
                    <div class="col-md-4 col-lg-3">
                        <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                            <div class="ratio ratio-4x3">
                                <img class="img-fluid object-fit-cover" src="/assets/yummy/<?php echo htmlspecialchars($r->heroImage); ?>" alt="<?php echo htmlspecialchars($r->title); ?>">
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="fw-semibold mb-1"><?php echo htmlspecialchars($r->title); ?></h5>
                                <p class="text-muted small mb-3"><?php echo htmlspecialchars($r->description ?? ''); ?></p>
                                <div class="mt-auto">
                                    <a class="btn btn-brand w-100" href="/yummy/<?php echo htmlspecialchars($r->slug); ?>">View details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
