<?php

$title = 'Yummy! - Haarlem Festival';
$css   = '/css/yummy/homePage.css';

require __DIR__ . '/../../partials/head.php';
require __DIR__ . '/../../partials/navbar.php';

?>

<main class="flex-grow-1" id="mainContent" tabindex="-1">

    <!-- HERO SECTION -->
    <header class="hero-section py-5">
        <div class="container">
            <div class="row align-items-center">
                
                <div class="col-md-6 mb-5 mb-md-0">
                    <div class="hero-subtitle mb-3">Taste Haarlem at</div>
                    <h1 class="hero-title mb-4">YUMMY!</h1>

                    <p class="lead text-muted mb-5">
                        Enjoy special festival menus, unique flavors, and local restaurants at their best.
                        Discover, dine, and enjoy the city's culinary side.
                    </p>

                    <a href="#restaurants" class="btn btn-brand btn-lg shadow">
                        CHOOSE RESTAURANT
                    </a>
                </div>

                <div class="col-md-6 text-center">
                    <img src="/assets/yummy/home_hero_main.png"
                         alt="Festival food in Haarlem"
                         class="hero-img img-fluid  shadow">
                </div>

            </div>
        </div>
    </header>


    <!-- ABOUT SECTION -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center g-5">

                <div class="col-md-6">
                    <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=800&q=80"
                         class="img-fluid rounded-4 shadow-sm"
                         alt="Yummy dining experience">
                </div>

                <div class="col-md-6">
                    <span class="badge bg-white text-dark border rounded-pill px-3 py-2 mb-3">
                        ABOUT
                    </span>

                    <h2 class="display-5 fw-bold mb-4">
                        The <span class="text-warning">YUMMY</span> Experience
                    </h2>

                    <p class="text-muted mb-4">
                        YUMMY celebrates the joy of food, craftsmanship, and shared moments.
                        Local restaurants create unique festival menus, giving visitors the
                        chance to taste Haarlem in a fresh and memorable way.
                    </p>

                    <button class="btn btn-brand">
                        Explore the Experience
                    </button>
                </div>

            </div>
        </div>
    </section>


    <!-- RESTAURANTS SECTION -->
    <section id="restaurants" class="py-5 bg-white">
        <div class="container">
            <div class="row">

                <!-- FILTERS -->
                <aside class="col-lg-3 mb-4">
                    <div class="filter-card p-4 shadow-sm rounded-4 bg-light sticky-top" style="top: 20px;">
                        <h5 class="fw-bold mb-4"><i class="fa-solid fa-sliders me-2"></i>Filters</h5>

                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">Cuisine Type</h6>
                            
                            <div class="form-check mb-2">
                                <input class="form-check-input border-secondary" type="checkbox" id="cuisineDutch">
                                <label class="form-check-label small text-muted" for="cuisineDutch">
                                    Dutch
                                </label>
                            </div>
                            
                            <div class="form-check mb-2">
                                <input class="form-check-input border-secondary" type="checkbox" id="cuisineFrench">
                                <label class="form-check-label small text-muted" for="cuisineFrench">
                                    French
                                </label>
                            </div>
                            
                            <div class="form-check mb-2">
                                <input class="form-check-input border-secondary" type="checkbox" id="cuisineSeafood">
                                <label class="form-check-label small text-muted" for="cuisineSeafood">
                                    Seafood
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input border-secondary" type="checkbox" id="cuisineVegan">
                                <label class="form-check-label small text-muted" for="cuisineVegan">
                                    Vegan
                                </label>
                            </div>
                        </div>

                          <div class="mb-4">
                            <h6 class="fw-bold mb-3">Price Range</h6>
                            <div class="d-flex gap-2">
                                <input type="checkbox" class="btn-check" id="price35" autocomplete="off" checked>
                                <label class="btn btn-outline-warning btn-sm fw-bold px-3" for="price35">€35</label>

                                <input type="checkbox" class="btn-check" id="price45" autocomplete="off">
                                <label class="btn btn-outline-warning btn-sm fw-bold px-3" for="price45">€45</label>
                            </div>
                        </div>
                    </div>
                </aside>

                <!-- RESTAURANT CARDS -->
                <div class="col-lg-6 mb-4">
                    <div class="row g-4">

                        <!-- Restaurant 1 -->
                        <div class="col-md-6">
                            <div class="card restaurant-card h-100 shadow-sm border-0 rounded-4">
                                <div class="position-relative">
                                    <img src="https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=600&q=80"
                                         class="card-img-top"
                                         alt="Café de Roemer">
                                    <div class="position-absolute top-0 end-0 m-2 badge bg-light text-dark shadow-sm">
                                        4 ★
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title fw-bold mb-1">Café de Roemer</h6>
                                    <p class="text-muted small mb-2">Dutch, Seafood, European</p>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="text-success small fw-bold">€35</span>
                                        <button class="btn btn-brand btn-sm">View Details</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Restaurant 2 -->
                        <div class="col-md-6">
                            <div class="card restaurant-card h-100 shadow-sm border-0 rounded-4">
                                <div class="position-relative">
                                    <img src="https://images.unsplash.com/photo-1550966871-3ed3c47e2ce2?auto=format&fit=crop&w=600&q=80"
                                         class="card-img-top"
                                         alt="Ratatouille">
                                    <div class="position-absolute top-0 end-0 m-2 badge bg-light text-dark shadow-sm">
                                        4 ★
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title fw-bold mb-1">Ratatouille</h6>
                                    <p class="text-muted small mb-2">French, Fine Dining</p>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="text-success small fw-bold">€45</span>
                                        <button class="btn btn-brand btn-sm">View Details</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Restaurant 3 -->
                        <div class="col-md-6">
                            <div class="card restaurant-card h-100 shadow-sm border-0 rounded-4">
                                <div class="position-relative">
                                    <img src="https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?auto=format&fit=crop&w=600&q=80"
                                         class="card-img-top"
                                         alt="Restaurant ML">
                                    <div class="position-absolute top-0 end-0 m-2 badge bg-light text-dark shadow-sm">
                                        4 ★
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title fw-bold mb-1">Restaurant ML</h6>
                                    <p class="text-muted small mb-2">Dutch, Modern European</p>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="text-success small fw-bold">€45</span>
                                        <button class="btn btn-brand btn-sm">View Details</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Restaurant 4 -->
                        <div class="col-md-6">
                            <div class="card restaurant-card h-100 shadow-sm border-0 rounded-4">
                                <div class="position-relative">
                                    <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=600&q=80"
                                         class="card-img-top"
                                         alt="New Vegas">
                                    <div class="position-absolute top-0 end-0 m-2 badge bg-light text-dark shadow-sm">
                                        3 ★
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title fw-bold mb-1">New Vegas</h6>
                                    <p class="text-muted small mb-2">Vegan, Plant-based</p>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="text-success small fw-bold">€35</span>
                                        <button class="btn btn-brand btn-sm">View Details</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>


                <!-- MAP -->
                <div class="col-lg-3">
                    <div class="map-container bg-light shadow-sm p-3 rounded-4">
                        <img src="https://images.unsplash.com/photo-1569336415962-a4bd9f69cd83?auto=format&fit=crop&w=600&q=80"
                             class="img-fluid rounded"
                             alt="Map of Haarlem">
                        <div class="text-center mt-2">
                            <small class="text-muted fw-bold">Haarlem Center</small>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main>


<?php require __DIR__ . '/../../partials/footer.php'; ?>
