<?php

/** @var \App\ViewModels\Admin\Jazz\JazzLandingPageAdminViewModel $viewModel */
/** @var string $csrfToken */

$css = '/css/admin/cms-text-editor.css';
$input = $viewModel->state->input;

require_once __DIR__ . '/../../partials/head.php';
require_once __DIR__ . '/../../partials/navbar.php';
require_once __DIR__ . '/../../shared/alerts.php';
?>

<div class="container py-4">
      <div class="d-flex flex-column flex-lg-row justify-content-lg-between align-items-lg-center gap-3 mb-4">
            <div>
                  <h1 class="mb-1">Edit Jazz Landing Page</h1>
                  <div class="text-muted"><?= htmlspecialchars($viewModel->pageTitle) ?>
                        /<?= htmlspecialchars($viewModel->slug) ?></div>
            </div>

            <div class="d-flex gap-2">
                  <a href="<?= htmlspecialchars($viewModel->backUrl) ?>" class="btn btn-outline-secondary">Back to
                        Dashboard</a>
            </div>
      </div>

      <?php if ($viewModel->formError !== ''): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($viewModel->formError) ?></div>
      <?php endif; ?>

      <form method="post" action="<?= htmlspecialchars($viewModel->formAction) ?>" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrfToken) ?>">

            <section class="card shadow-sm mb-4">
                  <div class="card-body">
                        <h2 class="h5 mb-3">Hero Banner</h2>
                        <div class="row g-3">
                              <div class="col-12 col-lg-4"><label class="form-label">Eyebrow</label><input type="text"
                                          name="hero_eyebrow" value="<?= htmlspecialchars($input->hero->eyebrow) ?>"
                                          class="form-control"></div>
                              <div class="col-12 col-lg-8"><label class="form-label">Main Title</label><input
                                          type="text" name="hero_title"
                                          value="<?= htmlspecialchars($input->hero->title) ?>" class="form-control">
                              </div>
                              <div class="col-12"><label class="form-label">Tagline</label><textarea name="hero_tagline"
                                          rows="4" class="form-control"
                                          data-cms-text><?= htmlspecialchars($input->hero->tagline) ?></textarea></div>
                              <div class="col-12 col-lg-6"><label class="form-label">Button Text</label><input
                                          type="text" name="hero_button_text"
                                          value="<?= htmlspecialchars($input->hero->buttonText) ?>"
                                          class="form-control"></div>
                              <div class="col-12 col-lg-6"><label class="form-label">Background Image</label><input
                                          type="text" name="hero_background_image"
                                          value="<?= htmlspecialchars($input->hero->backgroundImage) ?>"
                                          class="form-control"></div>
                              <div class="col-12 col-lg-6"><label class="form-label">Upload New Background
                                          Image</label><input type="file" name="hero_background_upload"
                                          class="form-control"
                                          accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                              <?php if ($input->hero->backgroundImage !== ''): ?><div class="col-12"><img
                                          src="<?= htmlspecialchars($viewModel->preview($input->hero->backgroundImage)) ?>"
                                          alt="Jazz hero preview"
                                          class="img-fluid rounded border admin-cms-preview-image"></div><?php endif; ?>
                        </div>
                  </div>
            </section>

            <section class="card shadow-sm mb-4">
                  <div class="card-body">
                        <h2 class="h5 mb-3">About Section</h2>
                        <div class="row g-3">
                              <div class="col-12 col-lg-4"><label class="form-label">Eyebrow</label><input type="text"
                                          name="about_eyebrow" value="<?= htmlspecialchars($input->about->eyebrow) ?>"
                                          class="form-control"></div>
                              <div class="col-12 col-lg-8"><label class="form-label">Section Heading</label><input
                                          type="text" name="about_title"
                                          value="<?= htmlspecialchars($input->about->title) ?>" class="form-control">
                              </div>
                              <div class="col-12"><label class="form-label">Body</label><textarea name="about_body"
                                          rows="6" class="form-control"
                                          data-cms-text><?= htmlspecialchars($input->about->body) ?></textarea></div>
                              <div class="col-12 col-lg-6"><label class="form-label">Image Card Title</label><input
                                          type="text" name="about_image_card_title"
                                          value="<?= htmlspecialchars($input->about->imageCardTitle) ?>"
                                          class="form-control"></div>
                              <div class="col-12 col-lg-6"><label class="form-label">Image Card Label</label><input
                                          type="text" name="about_image_card_label"
                                          value="<?= htmlspecialchars($input->about->imageCardLabel) ?>"
                                          class="form-control"></div>
                              <div class="col-12 col-lg-6"><label class="form-label">Section Image</label><input
                                          type="text" name="about_image_url"
                                          value="<?= htmlspecialchars($input->about->imageUrl) ?>" class="form-control">
                              </div>
                              <div class="col-12 col-lg-6"><label class="form-label">Upload New Section
                                          Image</label><input type="file" name="about_image_upload" class="form-control"
                                          accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                              <?php if ($input->about->imageUrl !== ''): ?><div class="col-12"><img
                                          src="<?= htmlspecialchars($viewModel->preview($input->about->imageUrl)) ?>"
                                          alt="Jazz about preview"
                                          class="img-fluid rounded border admin-cms-preview-image"></div><?php endif; ?>
                        </div>
                  </div>
            </section>

            <section class="card shadow-sm mb-4">
                  <div class="card-body">
                        <h2 class="h5 mb-3">Artist Overview</h2>
                        <div class="row g-3">
                              <div class="col-12"><label class="form-label">Intro Text</label><textarea
                                          name="artist_overview_intro_text" rows="4" class="form-control"
                                          data-cms-text><?= htmlspecialchars($input->artistOverview->introText) ?></textarea>
                              </div>
                              <div class="col-12 col-lg-4"><label class="form-label">All Filter Label</label><input
                                          type="text" name="artist_overview_all_filter_label"
                                          value="<?= htmlspecialchars($input->artistOverview->allFilterLabel) ?>"
                                          class="form-control"></div>
                              <div class="col-12 col-lg-4"><label class="form-label">Thursday Filter Label</label><input
                                          type="text" name="artist_overview_thursday_filter_label"
                                          value="<?= htmlspecialchars($input->artistOverview->thursdayFilterLabel) ?>"
                                          class="form-control"></div>
                              <div class="col-12 col-lg-4"><label class="form-label">Friday Filter Label</label><input
                                          type="text" name="artist_overview_friday_filter_label"
                                          value="<?= htmlspecialchars($input->artistOverview->fridayFilterLabel) ?>"
                                          class="form-control"></div>
                              <div class="col-12 col-lg-6"><label class="form-label">Saturday Filter Label</label><input
                                          type="text" name="artist_overview_saturday_filter_label"
                                          value="<?= htmlspecialchars($input->artistOverview->saturdayFilterLabel) ?>"
                                          class="form-control"></div>
                              <div class="col-12 col-lg-6"><label class="form-label">Sunday Filter Label</label><input
                                          type="text" name="artist_overview_sunday_filter_label"
                                          value="<?= htmlspecialchars($input->artistOverview->sundayFilterLabel) ?>"
                                          class="form-control"></div>
                              <div class="col-12"><label class="form-label">Card Button Label</label><input type="text"
                                          name="artist_overview_button_label"
                                          value="<?= htmlspecialchars($input->artistOverview->cardButtonLabel) ?>"
                                          class="form-control"></div>
                        </div>
                  </div>
            </section>

            <section class="card shadow-sm mb-4">
                  <div class="card-body">
                        <h2 class="h5 mb-3">Festival Passes</h2>
                        <div class="row g-3">
                              <div class="col-12"><label class="form-label">Section Heading</label><input type="text"
                                          name="passes_title" value="<?= htmlspecialchars($input->passes->title) ?>"
                                          class="form-control"></div>
                              <div class="col-12"><label class="form-label">Intro Text</label><textarea
                                          name="passes_intro_text" rows="5" class="form-control"
                                          data-cms-text><?= htmlspecialchars($input->passes->introText) ?></textarea>
                              </div>
                              <div class="col-12"><label class="form-label">Empty State Text</label><input type="text"
                                          name="passes_empty_text"
                                          value="<?= htmlspecialchars($input->passes->emptyText) ?>"
                                          class="form-control"></div>
                        </div>

                        <?php foreach ($input->passes->items as $pass): ?>
                        <?php $prefix = 'pass_' . $pass->id; ?>
                        <div class="border rounded p-3 mt-4">
                              <h3 class="h6 mb-3">Pass <?= (int) $pass->sortOrder ?></h3>
                              <div class="row g-3">
                                    <div class="col-12 col-lg-6"><label class="form-label">Title</label><input
                                                type="text" name="<?= htmlspecialchars($prefix) ?>_title"
                                                value="<?= htmlspecialchars($pass->title) ?>" class="form-control">
                                    </div>
                                    <div class="col-12 col-lg-6"><label class="form-label">Subtitle</label><input
                                                type="text" name="<?= htmlspecialchars($prefix) ?>_subtitle"
                                                value="<?= htmlspecialchars($pass->subtitle) ?>" class="form-control">
                                    </div>
                                    <div class="col-12 col-lg-4"><label class="form-label">Price</label><input
                                                type="text" name="<?= htmlspecialchars($prefix) ?>_price"
                                                value="<?= htmlspecialchars($pass->price) ?>" class="form-control">
                                    </div>
                                    <div class="col-12 col-lg-4"><label class="form-label">Badge</label><input
                                                type="text" name="<?= htmlspecialchars($prefix) ?>_badge_text"
                                                value="<?= htmlspecialchars($pass->badgeText) ?>" class="form-control">
                                    </div>
                                    <div class="col-12 col-lg-4"><label class="form-label">Button Label</label><input
                                                type="text" name="<?= htmlspecialchars($prefix) ?>_button_text"
                                                value="<?= htmlspecialchars($pass->buttonText) ?>" class="form-control">
                                    </div>
                                    <div class="col-12"><label class="form-label">Disclaimer</label><textarea
                                                name="<?= htmlspecialchars($prefix) ?>_disclaimer" rows="3"
                                                class="form-control"><?= htmlspecialchars($pass->disclaimer) ?></textarea>
                                    </div>
                                    <div class="col-12 col-lg-6"><label class="form-label">Image URL</label><input
                                                type="text" name="<?= htmlspecialchars($prefix) ?>_image_url"
                                                value="<?= htmlspecialchars($pass->imageUrl) ?>" class="form-control">
                                    </div>
                                    <div class="col-12 col-lg-6"><label class="form-label">Upload New
                                                Image</label><input type="file"
                                                name="<?= htmlspecialchars($prefix) ?>_image_upload"
                                                class="form-control"
                                                accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml"></div>
                                    <?php if ($pass->imageUrl !== ''): ?><div class="col-12"><img
                                                src="<?= htmlspecialchars($viewModel->preview($pass->imageUrl)) ?>"
                                                alt="Jazz pass preview"
                                                class="img-fluid rounded border admin-cms-preview-image"></div>
                                    <?php endif; ?>
                              </div>
                        </div>
                        <?php endforeach; ?>
                  </div>
            </section>

            <div class="d-flex gap-2 mt-4">
                  <button type="submit" class="btn btn-primary">Save Jazz Landing Page</button>
                  <a href="<?= htmlspecialchars($viewModel->backUrl) ?>" class="btn btn-outline-secondary">Cancel</a>
            </div>
      </form>
</div>

<script src="/js/cms-text-editor.js"></script>
<?php require __DIR__ . '/../../partials/footer.php'; ?>