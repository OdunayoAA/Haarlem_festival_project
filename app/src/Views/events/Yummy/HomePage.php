<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yummy! - Haarlem Festival</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/yummy/homePge.css">
</head>
<body>

    <header class="hero-section"> 
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-5 mb-md-0 position-relative" style="z-index: 3;">
                    <div class="hero-subtitle mb-3">Taste Haarlem at</div>
                    <h1 class="hero-title mb-4">YUMMY!</h1>
                    <p class="lead text-muted mb-5">
                        Enjoy special festival menus, unique flavors, and local restaurants at their best. Discover, dine, and enjoy the city's culinary side.
                    </p>
                    <a href="#restaurants" class="btn btn-brand btn-lg shadow">
                        CHOOSE RESTAURANT <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>

                <div class="col-md-6 text-center hero-img-container">
                    <div class="hero-badge">
                        Fresh Salad <br> @Roemer
                    </div>
                    <img src="https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" 
                         alt="Food" class="hero-img">
                </div>
           
            </div>
        </div>
    </header>

    <section class="py-5" style="background-color: var(--brand-light);">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-md-6">
                    <div class="venue-card">
                        <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" 
                             class="img-fluid w-100" alt="Fine Dining">
                        <div class="venue-overlay shadow">
                            <small class="text-uppercase text-muted d-block" style="font-size: 0.7rem;">Venue Focus</small>
                            <h5 class="fw-bold mb-0 font-serif">A Taste of Craft</h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <span class="badge bg-white text-dark border rounded-pill px-3 py-2 mb-3">ABOUT</span>
                    <h2 class="display-5 fw-bold mb-4 font-serif">The <span style="color: var(--brand-orange);">YUMMY</span><br>Experience</h2>
                    <p class="text-muted mb-4">
                        YUMMY celebrates the joy of food, craftsmanship, and shared moments. Local restaurants create unique festival menus, giving visitors the chance to taste Haarlem in a fresh and memorable way. From casual bites to refined dishes.
                    </p>
                    <button class="btn btn-brand">Explore the Experience +</button>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">How It <span style="color: var(--brand-orange); text-decoration: underline wavy;">Works?</span></h2>
            </div>
            <div class="row text-center justify-content-center">
                <div class="col-md-3 mb-4">
                    <div class="icon-circle bg-green-light">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <p class="small text-muted px-3">See participating YUMMY restaurants and their festival menus.</p>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="icon-circle bg-purple-light">
                        <i class="fa-regular fa-clock"></i>
                    </div>
                    <p class="small text-muted px-3">Select the date and session that fits your schedule.</p>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="icon-circle bg-red-light">
                        <i class="fa-solid fa-utensils"></i>
                    </div>
                    <p class="small text-muted px-3">Add guests, include allergies, and confirm your booking.</p>
                </div>
            </div>
        </div>
    </section>

    <main id="restaurants" class="py-5 bg-light">
        <div class="container">
            <div class="row">
                
                <div class="col-lg-3 mb-4">
                    <div class="filter-card p-4 shadow-sm">
                        <h5 class="fw-bold mb-4"><i class="fa-solid fa-sliders me-2"></i> Filters</h5>
                        
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">Cuisine Type</h6>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="french">
                                <label class="form-check-label small" for="french">French</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="dutch">
                                <label class="form-check-label small" for="dutch">Dutch</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="seafood">
                                <label class="form-check-label small" for="seafood">Fish & Seafood</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="asian">
                                <label class="form-check-label small" for="asian">Asian</label>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">Dietary Options</h6>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="vegan">
                                <label class="form-check-label small" for="vegan">Vegan</label>
                            </div>
                        </div>

                        <div>
                            <h6 class="fw-bold mb-3">Price Range</h6>
                            <button class="btn btn-outline-warning btn-sm fw-bold active">€35</button>
                            <button class="btn btn-outline-warning btn-sm fw-bold">€45</button>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="row g-4">
                        
                        <div class="col-md-6">
                            <div class="card restaurant-card h-100">
                                <div class="position-relative">
                                    <img src="https://images.unsplash.com/photo-1559339352-11d035aa65de?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Roemer">
                                    <div class="rating-badge shadow-sm">4 <i class="fa-solid fa-star text-warning"></i></div>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title fw-bold mb-1">Café de Roemer</h6>
                                    <p class="text-muted small mb-2">Dutch, Seafood, European</p>
                                    
                                    <div class="d-flex align-items-start mb-2">
                                        <i class="fa-regular fa-clock text-muted me-2 mt-1"></i>
                                        <div class="session-info">
                                            <strong>3 Sessions:</strong><br>
                                            18:00 - 19:30 / 19:30 - 21:00<br>21:00 - 22:30
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="text-success small fw-bold"><i class="fa-solid fa-wheelchair"></i> Access</span>
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-outline-warning btn-sm"><i class="fa-solid fa-cart-shopping"></i></button>
                                            <button class="btn btn-brand btn-sm">View Details</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card restaurant-card h-100">
                                <div class="position-relative">
                                    <img src="https://images.unsplash.com/photo-1550966871-3ed3c47e2ce2?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Ratatouille">
                                    <div class="rating-badge shadow-sm">4 <i class="fa-solid fa-star text-warning"></i></div>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title fw-bold mb-1">Ratatouille</h6>
                                    <p class="text-muted small mb-2">French, Seafood, European</p>
                                    
                                    <div class="d-flex align-items-start mb-2">
                                        <i class="fa-regular fa-clock text-muted me-2 mt-1"></i>
                                        <div class="session-info">
                                            <strong>3 Sessions:</strong><br>
                                            17:00 - 19:00 / 19:00 - 21:00<br>21:00 - 23:00
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="text-success small fw-bold"><i class="fa-solid fa-wheelchair"></i> Access</span>
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-outline-warning btn-sm"><i class="fa-solid fa-cart-shopping"></i></button>
                                            <button class="btn btn-brand btn-sm">View Details</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card restaurant-card h-100">
                                <div class="position-relative">
                                    <img src="https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="ML">
                                    <div class="rating-badge shadow-sm">4 <i class="fa-solid fa-star text-warning"></i></div>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title fw-bold mb-1">Restaurant ML</h6>
                                    <p class="text-muted small mb-2">Dutch, Seafood, European</p>
                                    
                                    <div class="d-flex align-items-start mb-2">
                                        <i class="fa-regular fa-clock text-muted me-2 mt-1"></i>
                                        <div class="session-info">
                                            <strong>2 Sessions:</strong><br>
                                            17:00 - 19:00 / 19:00 - 21:00
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="text-success small fw-bold"><i class="fa-solid fa-wheelchair"></i> Access</span>
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-outline-warning btn-sm"><i class="fa-solid fa-cart-shopping"></i></button>
                                            <button class="btn btn-brand btn-sm">View Details</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card restaurant-card h-100">
                                <div class="position-relative">
                                    <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Vegas">
                                    <div class="rating-badge shadow-sm">3 <i class="fa-solid fa-star text-warning"></i></div>
                                </div>
                                <div class="card-body">
                                    <h6 class="card-title fw-bold mb-1">New Vegas</h6>
                                    <p class="text-muted small mb-2">Vegan, Plant-based</p>
                                    
                                    <div class="d-flex align-items-start mb-2">
                                        <i class="fa-regular fa-clock text-muted me-2 mt-1"></i>
                                        <div class="session-info">
                                            <strong>3 Sessions:</strong><br>
                                            17:00 - 18:30 / 18:30 - 20:00
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="text-success small fw-bold"><i class="fa-solid fa-leaf"></i> Vegan</span>
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-outline-warning btn-sm"><i class="fa-solid fa-cart-shopping"></i></button>
                                            <button class="btn btn-brand btn-sm">View Details</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-lg-3">
                    <div class="map-container bg-white shadow-sm p-2">
                        <img src="https://images.unsplash.com/photo-1569336415962-a4bd9f69cd83?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" 
                             class="img-fluid rounded" alt="Map of Haarlem">
                        <div class="text-center mt-2">
                            <small class="text-muted fw-bold">Haarlem Center</small>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>