<?php
$menuItemFooter = [
    '/yummy' => 'Yummy',
    '/history' => 'History',
    '/jazz' => 'Jazz',
    '/dance' => 'Dance',
    '/stories' => 'Story',
];

$agenda = [
    '/agenda/thursday' => 'Thursday',
    '/agenda/friday' => 'Friday',
    '/agenda/saturday' => 'Saturday',
    '/agenda/sunday' => 'Sunday',
];

?>
<footer class="site-footer">
    <div class="site-footer__inner">
        <a class="footer-brand" href="/" aria-label="Festival home">
            <div class="whole-logo">
                <div class="logo-background-bulb">
                    <div class="logo-area">
                        <img class="sword" src="/assets/media/logo.svg" alt="Festival logo">
                    </div>
                </div>
                <div class="logo-text">The Festival</div>
            </div>
        </a>

        <div class="footer-columns">
            <section class="footer-col" aria-label="Events">
                <h3 class="footer-col__title">EVENTS</h3>
                <div class="footer-col__links">
                    <?php foreach ($menuItemFooter as $link => $label): ?>
                        <a class="footer-link" href="<?= htmlspecialchars($link, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></a>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="footer-col" aria-label="Agenda">
                <h3 class="footer-col__title">AGENDA</h3>
                <div class="footer-col__links">
                    <?php foreach ($agenda as $link => $label): ?>
                        <a class="footer-link" href="<?= htmlspecialchars($link, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></a>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="footer-col" aria-label="Contact">
                <h3 class="footer-col__title">CONTACT</h3>
                <div class="footer-col__links">
                    <a class="footer-link" href="/contact/info">Info</a>
                    <a class="footer-link" href="/contact/press">Press</a>
                    <a class="footer-link" href="/contact/support">Support</a>
                </div>
            </section>
        </div>
    </div>

    <div class="site-footer__bottom">
        <div class="site-footer__bottom-inner">
            <div class="footer-rights__info">&copy; <?= date('Y') ?> Haarlem Festival. All rights reserved.</div>

            <div class="footer-legal">
                <a class="footer-legal__link" href="/privacy">Privacy Policy</a>
                <a class="footer-legal__link" href="/terms">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="/js/nav.js" defer></script>
<script src="/js/jazz.js" defer></script>
</div>
</body>
</html>
