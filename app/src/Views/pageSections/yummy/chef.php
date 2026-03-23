<?php
// sections/chef.php
/** @var \App\Models\PageSection $section */
?>
<section class="chef-section">
    <div class="chef-container">
        
        <div class="chef-text-col">
            <h2 class="chef-title"><?= htmlspecialchars($section->title ?? 'Chef') ?></h2
            <p class="chef-description">
                <?= htmlspecialchars($section->content ?? '') ?>
            </p>
        </div>

        <div class="chef-image-col">
            <div class="chef-image-wrapper">
                <?php if ($section->imageUrl): ?>
                    <img src="/assets/yummy/<?= htmlspecialchars($section->imageUrl) ?>"
                         alt="<?= htmlspecialchars($section->title ?? 'Chef') ?>"
                         class="chef-img">
                <?php endif; ?>
                
                <svg class="curved-text-svg" viewBox="0 0 280 280" preserveAspectRatio="xMidYMid meet">
                    <defs>
                        <path id="text-arc" d="M 140, 15 A 125, 125 0 0, 1 140, 265" fill="transparent"/>
                    </defs>
                    <text class="curved-text">
                        <textPath href="#text-arc" startOffset="50%" text-anchor="middle">Meet the Chef!</textPath>
                    </text>
                </svg>
            </div>
        </div>

    </div>
</section>

<style>
    :root {
        --brand-orange: #E8832C;
        --text-dark: #1A1A1A;
        --bg-color: #FFFFFF;
    }



    .chef-container {
        display: flex;
       /*  background-color: var(--bg-color); */
        margin: 0 auto;
        overflow: hidden;
        gap: 80px;
        margin-top: 50px;
        margin-bottom: 50px;
        margin-left: 200px;
    }

    .chef-text-col {
        flex: 1.2;
        padding: 60px 40px 60px 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .chef-title {
        font-size: 26px;
        font-weight: bold;
        color: var(--text-dark);
        margin-bottom: 24px;
        position: relative;
        padding-left: 16px;
        display: flex;
        align-items: center;
    }

    .chef-title::before {
        content: '';
        position: absolute;
        left: 0;
        height: 100%;
        width: 4px;
        background-color: var(--brand-orange);
        border-radius: 2px;
    }

    .chef-description {
        font-size: 16px;
        line-height: 1.6;
        color: var(--text-dark);
    }

    .chef-image-col {
        flex: 1;
        background-color: var(--brand-orange);
        border-top-left-radius: 250px;
        border-bottom-left-radius: 250px;
        display: flex;
        align-items: center;
        padding-left: 20px;
        position: relative;
        min-height: 280px;
    }

    .chef-image-wrapper {
        position: relative;
        width: 220px;
        height: 220px;
        display: flex;
        align-items: center;
        justify-content: center;
        
    }

    .chef-img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        position: relative;
        z-index: 2;
        box-shadow: -4px 4px 15px rgba(0, 0, 0, 0.15);
    }

    .curved-text-svg {
        position: absolute;
        width: 280px;
        height: 280px;
        top: -30px;
        left: -30px;
        z-index: 3;
        pointer-events: none;
    }
    
    .curved-text {
        fill: #FFFFFF;
        font-size: 26px;
        font-weight: bold;
        letter-spacing: 1px;
    }

    @media (max-width: 768px) {
        .chef-container {
            flex-direction: column;
            gap: 30px;
        }

        .chef-text-col {
            padding: 40px 20px;
        }

        .chef-image-col {
            border-radius: 0;
            min-height: 250px;
            justify-content: center;
        }
    }
</style>
