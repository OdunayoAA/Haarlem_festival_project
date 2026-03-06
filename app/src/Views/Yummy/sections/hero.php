<?php
// Expects $data with keys: title, hero_image, address, city, session_count, cuisines
$title   = $data['title']        ?? 'Yummy!';
$image   = $data['hero_image']   ?? '/assets/yummy/home_hero_main.png';
$address = $data['address']      ?? '';
$city    = $data['city']         ?? '';
$sessions= $data['session_count']?? 0;
$cuisine = $data['cuisines']     ?? '';
?>

<header class="hero-section py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-5 mb-md-0">
                <div class="hero-subtitle mb-3">Taste Haarlem at</div>
                <h1 class="hero-title mb-4"><?php echo htmlspecialchars($title); ?></h1>

                <p class="lead text-muted mb-2">
                    <?php echo htmlspecialchars($address); ?> <?php echo $city ? '· ' . htmlspecialchars($city) : ''; ?>
                </p>
                <p class="text-muted small mb-4">
                    <?php echo $sessions; ?> sessions · <?php echo htmlspecialchars($cuisine); ?>
                </p>

                <a href="#sessions" class="btn btn-brand btn-lg shadow">
                    View Sessions
                </a>
            </div>

            <div class="col-md-6 text-center">
                <img src="<?php echo htmlspecialchars($image); ?>"
                     alt="Festival food in Haarlem"
                     class="hero-img img-fluid shadow">
            </div>
        </div>
    </div>
</header>
