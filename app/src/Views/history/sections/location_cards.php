<?php

/* ------------------------------------------------------------------
   PARTIAL: location_cards.php
   Used by: History landing page
   $section->title     → "Explore Our Locations"
   $section->content   → JSON with intro text and map center
   $data['locations']  → array of 9 location rows from DB
   Keys per location:
     event_id, title, slug, subtitle,
     location_name, address, location_id, card_image
   ------------------------------------------------------------------ */

$asset_base = '/assets/history/';

$extra     = history_decode_content($section->content ?? '');
$intro     = $extra['intro']          ?? '';
$viewButtonLabel = $extra['view_button_label']   ?? 'View Venue';
$centerLat = $extra['map']['center_lat'] ?? 52.3813;
$centerLng = $extra['map']['center_lng'] ?? 4.6368;
$mapZoom   = $extra['map']['zoom']       ?? 14;

$locations = $data['locations'] ?? [];
?>

<!-- =====================================================================
     SECTION: LOCATIONS
     ===================================================================== -->
<section class="locations-section" id="venues">
    <div class="container-fluid px-4">
        <div class="row">

            <!-- LEFT — Cards grid (8 columns) -->
            <div class="col-12 col-lg-8 locations-left">
                <div class="locations-grid">

                    <?php if (empty($locations)): ?>
                        <p class="text-muted">No locations available.</p>
                    <?php else: ?>
                        <?php foreach ($locations as $location): ?>

                            <div class="location-card">

                                <!-- Image -->
                                <img
                                    class="location-card-image"
                                    src="<?= $asset_base . htmlspecialchars($location['card_image'] ?? '') ?>"
                                    alt="<?= htmlspecialchars($location['title'] ?? '') ?>" />

                                <!-- Card body -->
                                <div class="location-card-body">

                                    <!-- Title -->
                                    <h2 class="location-card-title">
                                        <?= htmlspecialchars($location['title'] ?? '') ?>
                                    </h2>

                                    <!-- Subtitle -->
                                    <p class="location-card-subtitle">
                                        <?= htmlspecialchars($location['subtitle'] ?? '') ?>
                                    </p>

                                    <!-- Address -->
                                    <div class="location-card-address">
                                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M12 2C8.686 2 6 4.686 6 8c0 5.25 6 13 6 13s6-7.75 6-13c0-3.314-2.686-6-6-6z" />
                                            <circle cx="12" cy="8" r="2" />
                                        </svg>
                                        <span><?= htmlspecialchars($location['address'] ?? '') ?></span>
                                    </div>

                                    <!-- Action buttons -->
                                    <div class="location-card-actions">

                                        <!-- Map button -->
                                        <button
                                            class="location-card-map-btn"
                                            onclick="panMapTo(
                        <?= htmlspecialchars($location['lat'] ?? '0') ?>,
                        <?= htmlspecialchars($location['lng'] ?? '0') ?>,
                        '<?= htmlspecialchars($location['title'] ?? '') ?>'
                      )"
                                            title="Show on map">
                                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6" />
                                                <line x1="8" y1="2" x2="8" y2="18" />
                                                <line x1="16" y1="6" x2="16" y2="22" />
                                            </svg>
                                        </button>

                                        <!-- View Venue button -->
                                        <a

                                            class="location-card-view-btn"
                                            href="/history/<?= htmlspecialchars($location['slug'] ?? '') ?>">
                                            <?= htmlspecialchars($viewButtonLabel) ?>
                                        </a>

                                    </div>

                                </div>
                            </div>

                        <?php endforeach; ?>
                    <?php endif; ?>

                </div>
            </div>

            <!-- RIGHT — Sticky map (4 columns) -->
            <div class="col-12 col-lg-4 locations-right">
                <div class="locations-map-sticky">
                    <p class="locations-map-label">Explore on the map</p>
                    <div id="locations-map"></div>
                </div>
            </div>

        </div>
    </div>
</section>