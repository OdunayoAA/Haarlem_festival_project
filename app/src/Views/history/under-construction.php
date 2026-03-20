<?php
$title = 'Under Construction – Haarlem Festival';
$css   = '/css/history/history.css';

require __DIR__ . '/../partials/head.php';
require __DIR__ . '/../partials/navbar.php';
?>

<main>
  <div class="uc-page">
    <div class="uc-content">

      <!-- Hard hat icon -->
      <svg class="uc-icon" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M8 38c0-13.255 10.745-24 24-24s24 10.745 24 24" stroke="#FFBD7B" stroke-width="3" stroke-linecap="round"/>
        <path d="M32 14V8M20 16.5l-3-5.196M44 16.5l3-5.196" stroke="#FFBD7B" stroke-width="3" stroke-linecap="round"/>
        <rect x="4" y="36" width="56" height="10" rx="5" fill="#FFBD7B" opacity="0.15" stroke="#FFBD7B" stroke-width="2"/>
        <path d="M16 46v6M48 46v6" stroke="#FFBD7B" stroke-width="3" stroke-linecap="round"/>
        <path d="M16 52h32" stroke="#FFBD7B" stroke-width="3" stroke-linecap="round"/>
      </svg>

      <!-- Label -->
      <p class="uc-label">Work in Progress</p>

      <!-- Heading -->
      <h1 class="uc-heading">
        Under<br><span>Construction</span>
      </h1>

      <!-- Divider -->
      <div class="uc-divider"></div>

      <!-- Subtext -->
      <p class="uc-subtext">
        This location's story is still being written.<br>
        Check back soon.
      </p>

      <!-- Back button -->
      <a href="/history" class="uc-back-btn">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <line x1="19" y1="12" x2="5" y2="12"/>
          <polyline points="12 19 5 12 12 5"/>
        </svg>
        Back to History
      </a>

    </div>
  </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>