<?php
// Expects $data['images'] as Image[] or associative arrays
$images = $data['images'] ?? [];
$eventFolder = $viewFolder ?? 'yummy';
?>

<section class="gallery-section py-5">
    <div class="container">
        <h2 class="gallery-title">Gallery</h2>

        <?php if (empty($images)): ?>
            <p class="text-muted">Gallery coming soon.</p>
        <?php else: ?>
            <div class="gallery-container">
                <?php foreach ($images as $img): ?>
                    <?php
                        $file = $img instanceof \App\Models\Image ? $img->fileName : ($img['file_name'] ?? '');
                        $type = $img instanceof \App\Models\Image ? $img->imageType : ($img['image_type'] ?? '');
                    ?>
                    <div class="gallery-item">
                        <img class="img-fluid" src="/assets/<?php echo htmlspecialchars($eventFolder); ?>/<?php echo htmlspecialchars($file); ?>" alt="<?php echo htmlspecialchars($type); ?>">
                        <div class="gallery-overlay"></div>
                        <div class="gallery-text"><?php echo htmlspecialchars($type); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
    :root {
        --brand-orange: #E8832C;
        --bg-color: #FAF4EE;
        --text-dark: #1A1A1A;
    }

    .gallery-section {
        background-color: var(--bg-color);
    }

    .gallery-title {
        font-size: 36px;
        font-weight: 800;
        color: var(--text-dark);
        margin-bottom: 24px;
        position: relative;
        padding-left: 18px;
    }

    .gallery-title::before {
        content: '';
        position: absolute;
        left: 0;
        height: 90%;
        width: 5px;
        background-color: var(--brand-orange);
        border-radius: 3px;
    }

    .gallery-container {
        display: flex;
        height: 400px;
        gap: 15px;
        width: 100%;
    }

    .gallery-item {
        flex: 1;
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        cursor: pointer;
        transition: flex 0.5s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    .gallery-item:hover {
        flex: 3;
    }

    .gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .gallery-item:hover img {
        transform: scale(1.05);
    }

    .gallery-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to right, rgba(0,0,0,0.65) 0%, rgba(0,0,0,0) 40%);
        pointer-events: none;
    }

    .gallery-text {
        position: absolute;
        top: 24px;
        left: 20px;
        color: #FFFFFF;
        font-size: 22px;
        font-weight: 700;
        letter-spacing: 0.5px;
        writing-mode: vertical-rl;
        transform: rotate(180deg);
        white-space: nowrap;
    }

    @media (max-width: 768px) {
        .gallery-container {
            flex-direction: column;
            height: 600px;
        }
        .gallery-overlay {
            background: linear-gradient(to bottom, rgba(0,0,0,0.65) 0%, rgba(0,0,0,0) 60%);
        }
        .gallery-text {
            top: 20px;
            left: 24px;
            writing-mode: horizontal-tb;
            transform: none;
        }
    }
</style>
