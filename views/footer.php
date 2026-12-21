<?php
global $site_settings;
if (empty($site_settings)) {
    $site_settings = Database::fetchOne("SELECT * FROM site_settings WHERE id = 1");
}
$isEn = i18n::isEn();
$sloganDisplay = $isEn ? __('slogan') : ($site_settings['slogan'] ?? 'Un Camerounais, un terrain');
$aboutDisplay = $isEn ? __('sec_about_text') : ($site_settings['about_summary'] ?? 'DjoKhouse SARL — Un Camerounais, un terrain. Votre partenaire pour la sécurisation foncière, le bornage et l’urbanisme.');
?>
  <!-- footer -->
                    <div class="height-emulator fl-wrap"></div>
                    <footer class="main-footer">
                        <div class="container">
                            <div class="footer-decor">
                                <canvas id="bg-animation"></canvas>
                            </div>
                            <!-- footer-inner -->
                            <div class="footer-inner fl-wrap">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="footer-logo">
                                            <img src="images/logo2.png" style="max-height:80px; width:auto;" alt="logo DjoKhouse SARL">
                                        </div>
                                        <div class="footer_text footer-box fl-wrap">
                                            <p><?= htmlspecialchars($aboutDisplay) ?></p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="footer-header fl-wrap"><?= __('footer_contact_header') ?></div>
                                        <!-- footer-contacts-->
                                        <div class="footer-contacts footer-box fl-wrap">
                                            <ul>
                                                <li><span><?= __('contact_tel_lbl') ?> :</span><a href="tel:<?= htmlspecialchars($site_settings['phone']) ?>"><?= htmlspecialchars($site_settings['phone']) ?></a></li>
                                                <?php if (!empty($site_settings['phone2'])): ?>
                                                    <li><span><?= __('contact_wa_lbl') ?> :</span><a href="tel:<?= htmlspecialchars($site_settings['phone2']) ?>"><?= htmlspecialchars($site_settings['phone2']) ?></a></li>
                                                <?php endif; ?>
                                                <li><span><?= __('contact_email_lbl') ?> :</span><a href="mailto:<?= htmlspecialchars($site_settings['email']) ?>"><?= htmlspecialchars($site_settings['email']) ?></a></li>
                                                <li><span><?= __('contact_addr_lbl') ?> :</span><a href="#"><?= htmlspecialchars($site_settings['address']) ?></a></li>
                                            </ul>
                                        </div>
                                        <!-- footer contacts end -->
                                        <a href="contact" class="ajax fc_button btn float-btn"><?= __('btn_contact_us') ?></a>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="footer-header fl-wrap"><?= __('footer_news_header') ?></div>
                                        <div class="footer-box fl-wrap">
                                            <p><?= __('footer_news_desc') ?></p>
                                            <div class="subcribe-form fl-wrap">
                                                <form id="subscribe-form" class="fl-wrap" onsubmit="handleNewsletter(event)">
                                                    <input class="enteremail" name="email" id="subscribe-email" placeholder="<?= __('footer_news_ph') ?>" spellcheck="false" type="email" required>
                                                    <button type="submit" id="subscribe-button" class="subscribe-button"><?= __('btn_send') ?></button>
                                                    <div id="newsletter-feedback" style="margin-top:10px; font-size:12px; font-weight:600;"></div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- footer-inner end -->
                            <!-- subbfooter -->
                            <div class="subbfooter fl-wrap">
                                <div class="policy-box">
                                    <span> &#169; <?= date('Y') ?> <?= htmlspecialchars($site_settings['site_name']) ?> &bull; <?= htmlspecialchars($sloganDisplay) ?><?php if (!empty($site_settings['rccm'])): ?> &bull; RCCM : <?= htmlspecialchars($site_settings['rccm']) ?><?php endif; ?>. <?= __('footer_rights') ?> &bull; <a href="index.php?page=admin" style="opacity:0.6; text-decoration:underline;"><?= __('footer_admin_link') ?></a></span>
                                </div>
                                <div class="footer-solcial">
                                    <?php
                                    $ftrFb = $site_settings['facebook'] ?? 'https://www.facebook.com/profile.php?id=61596934201821&mibextid=rS40aB7S9Ucbxw6v';
                                    $ftrIg = $site_settings['instagram'] ?? 'https://www.instagram.com/djokhousesarl?cnvx=MW5sOHAzMmZpY2k0eQ==';
                                    $ftrIn = $site_settings['linkedin'] ?? 'https://www.linkedin.com/in/djokhouse-sarl-059209452?utm_source=share_via&utm_content=profile&utm_medium=member_android';
                                    $waNumber = !empty($site_settings['whatsapp']) ? $site_settings['whatsapp'] : ($site_settings['phone2'] ?? '+237 6 89 18 94 84');
                                    $waDigits = preg_replace('/[^0-9]/', '', $waNumber);
                                    ?>
                                    <ul class="djok-social-list djok-social-horizontal">
                                        <?php if (!empty($ftrFb)): ?>
                                            <li><a href="<?= htmlspecialchars($ftrFb) ?>" target="_blank" rel="noopener" title="Facebook" aria-label="Facebook"><img src="images/social/facebook.jpeg" alt="Facebook"></a></li>
                                        <?php endif; ?>
                                        <?php if (!empty($ftrIg)): ?>
                                            <li><a href="<?= htmlspecialchars($ftrIg) ?>" target="_blank" rel="noopener" title="Instagram" aria-label="Instagram"><img src="images/social/instagram.jpeg" alt="Instagram"></a></li>
                                        <?php endif; ?>
                                        <?php if (!empty($ftrIn)): ?>
                                            <li><a href="<?= htmlspecialchars($ftrIn) ?>" target="_blank" rel="noopener" title="LinkedIn" aria-label="LinkedIn"><img src="images/social/linkedin.jpeg" alt="LinkedIn"></a></li>
                                        <?php endif; ?>
                                        <?php if (!empty($waDigits)): ?>
                                            <li><a href="https://wa.me/<?= $waDigits ?>" target="_blank" rel="noopener" title="WhatsApp" aria-label="WhatsApp"><img src="images/social/whatsapp.jpeg" alt="WhatsApp"></a></li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                                <div class="to-top-btn to-top"><i class="fal fa-long-arrow-up"></i></div>
                            </div>
                            <!-- subbfooter end -->
                        </div>
                    </footer>
                    <!-- footer end -->
                </div>
                <!-- content-holder end -->
                <!-- share-wrapper-->
                <div class="share-wrapper">
                    <div class="close-share-btn"><i class="fal fa-times"></i></div>
                    <div class="share-container fl-wrap isShare"></div>
                </div>
                <!-- share-wrapper end -->
            </div>
            <!-- wrapper end -->
            <!-- cursor-->
            <div class="element">
                <div class="element-item"></div>
            </div>
            <!-- cursor end-->
        </div>
        <!-- Main end -->
        <?php
        $quickWa = !empty($site_settings['whatsapp']) ? $site_settings['whatsapp'] : ($site_settings['phone2'] ?? '+237 6 89 18 94 84');
        $quickWaDigits = preg_replace('/[^0-9]/', '', $quickWa);
        ?>
        <div class="djok-floating-actions" style="position:fixed; right:20px; bottom:20px; z-index:9999; display:flex; flex-direction:column; gap:10px; align-items:flex-end;">
            <?php if (!empty($quickWaDigits)): ?>
                <a href="https://wa.me/<?= $quickWaDigits ?>" target="_blank" rel="noopener"
                   title="<?= $isEn ? 'Chat on WhatsApp' : 'Discuter sur WhatsApp' ?>"
                   style="display:inline-flex; align-items:center; gap:8px; background:#25d366; color:#fff; padding:8px 14px 8px 8px; border-radius:999px; font-weight:700; font-size:13px; text-decoration:none; box-shadow:0 8px 20px rgba(0,0,0,0.22);">
                    <img src="images/social/whatsapp.jpeg" alt="WhatsApp" style="width:24px; height:24px; border-radius:50%; object-fit:cover; background:#fff; display:block;">
                    <span>WhatsApp</span>
                </a>
            <?php endif; ?>
            <a href="contact" class="ajax"
               title="<?= __('btn_contact_us') ?>"
               style="display:inline-flex; align-items:center; gap:8px; background:#008751; color:#fff; padding:9px 15px; border-radius:999px; font-weight:700; font-size:12.5px; text-decoration:none; box-shadow:0 8px 20px rgba(0,0,0,0.22);">
                <i class="fal fa-envelope"></i>
                <span><?= __('btn_contact_us') ?></span>
            </a>
        </div>
        <!--=============== scripts ===============-->
        <script src="js/jquery.min.js"></script>
        <script src="js/plugins.js"></script>
        <script src="js/scripts.js"></script>
        <script>
            function handleNewsletter(e) {
                e.preventDefault();
                var emailInput = document.getElementById('subscribe-email');
                var feedback = document.getElementById('newsletter-feedback');
                var btn = document.getElementById('subscribe-button');

                btn.disabled = true;
                btn.innerText = '...';

                $.ajax({
                    type: 'POST',
                    url: 'index.php?page=newsletter',
                    data: { email: emailInput.value },
                    dataType: 'json',
                    success: function(res) {
                        btn.disabled = false;
                        btn.innerText = '<?= __('btn_send') ?>';
                        if (res.status === 'success') {
                            feedback.style.color = '#008751';
                            feedback.innerText = res.message;
                            emailInput.value = '';
                        } else {
                            feedback.style.color = '#b91c1c';
                            feedback.innerText = res.message;
                        }
                    },
                    error: function() {
                        btn.disabled = false;
                        btn.innerText = '<?= __('btn_send') ?>';
                        feedback.style.color = '#b91c1c';
                        feedback.innerText = "Error. Please try again.";
                    }
                });
            }
        </script>

        <!-- ===== DjoKhouse — Language Switcher instantané (sans rechargement) ===== -->
        <script>
        (function () {
            // Langue initiale envoyée par PHP
            var CURRENT_LANG = '<?= i18n::lang() ?>';

            /**
             * Applique la langue : met à jour les boutons actifs,
             * sauvegarde en session via fetch, puis recharge le contenu
             * via le mécanisme AJAX existant du site (sans full browser reload).
             */
            function switchLang(lang) {
                if (lang === CURRENT_LANG) return;

                // 1. Mettre à jour l'état visuel des boutons immédiatement
                document.querySelectorAll('.djok-switch-lang').forEach(function (btn) {
                    if (btn.dataset.lang === lang) {
                        btn.classList.add('active');
                    } else {
                        btn.classList.remove('active');
                    }
                });

                // 2. Sauvegarder le choix en session via AJAX (léger, sans reload)
                fetch('index.php?page=set_lang&lang=' + lang, { method: 'GET' })
                    .then(function () {
                        CURRENT_LANG = lang;

                        // 3. Recharger le contenu via l'AJAX interne du site
                        //    Le site utilise $.fn.load() pour les liens .ajax
                        //    On déclenche le rechargement de la page courante sans changer l'URL
                        var nextUrl;
                        try {
                            var urlObj = new URL(window.location.href);
                            urlObj.searchParams.set('lang', lang);
                            nextUrl = urlObj.toString();
                        } catch (err) {
                            var cleanHref = window.location.href.replace(/([?&])lang=[^&]*(&|$)/, function (_, p1, p2) {
                                return p2 ? p1 : '';
                            }).replace(/[?&]$/, '');
                            var sep = cleanHref.indexOf('?') !== -1 ? '&' : '?';
                            nextUrl = cleanHref + sep + 'lang=' + lang;
                        }
                        window.location.replace(nextUrl);
                    })
                    .catch(function () {
                        var fallbackUrl = window.location.href.replace(/([?&])lang=[^&]*(&|$)/, function (_, p1, p2) {
                            return p2 ? p1 : '';
                        }).replace(/[?&]$/, '');
                        var sep = fallbackUrl.indexOf('?') !== -1 ? '&' : '?';
                        window.location.href = fallbackUrl + sep + 'lang=' + lang;
                    });
            }

            // Délégation d'événement : capture les clics sur tous les boutons switcher
            document.addEventListener('click', function (e) {
                var btn = e.target.closest('.djok-switch-lang');
                if (!btn) return;
                e.preventDefault();
                switchLang(btn.dataset.lang);
            });
        })();
        </script>
    </body>
</html>
