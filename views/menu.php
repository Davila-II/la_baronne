            <!-- wrapper -->   
            <div id="wrapper">
                <!-- content-holder -->    
                <div class="content-holder" data-pagetitle="<?= __('site_title') ?>">
                    <!-- nav-holder-->
                    <div class="nav-holder but-hol">
                        <div class="nav-scroll-bar-wrap fl-wrap">
                            <a href="home" class="ajax logo_menu"><img src="images/logo2.png" style="height:60px !important; width:auto !important; padding:4px !important;" alt="logo DjoKhouse SARL"></a>

                            <div class="nav-container fl-wrap">
                                <!-- nav -->
                                <nav class="nav-inner" id="menu">
                                    <ul>
                                        <li>
                                            <a href="home" class="act-link"><?= __('nav_home') ?></a>
                                        </li>
                                        <li><a href="about" class="ajax"><?= __('nav_about') ?></a></li>
                                        <li><a href="portfolio" class="ajax"><?= __('nav_portfolio') ?></a></li>
                                        <li>
                                            <a href="#"><?= __('nav_services') ?></a>
                                            <!--level 2 -->
                                            <ul>
                                                <li><a href="conseils" class="ajax"><?= __('nav_conseils') ?></a></li>
                                                <li><a href="urbanisme" class="ajax"><?= __('nav_urbanisme') ?></a></li>
                                                <li><a href="topographie" class="ajax"><?= __('nav_topographie') ?></a></li>
                                                <li><a href="bornage" class="ajax"><?= __('nav_bornage') ?></a></li>
                                                <li><a href="prestation" class="ajax"><?= __('nav_prestation') ?></a></li>
                                            </ul>
                                            <!--level 2 end -->
                                        </li>
                                        <li><a href="conseils" class="ajax"><?= __('nav_conseils') ?></a></li>
                                        <li><a href="faq" class="ajax"><?= __('nav_faq') ?></a></li>
                                        <li><a href="contact" class="ajax"><?= __('nav_contact') ?></a></li>
                                        <li><a href="index.php?page=admin" style="color:#008751; font-weight:700;"><i class="fal fa-user-shield"></i> <?= __('nav_admin') ?></a></li>
                                    </ul>
                                </nav>
                                <!-- nav end-->
                                <!-- Language Switcher — bas du menu -->
                                <div class="djok-menu-lang-wrap">
                                    <?= i18n::renderSwitcher() ?>
                                    <?php
                                    global $site_settings;
                                    if (empty($site_settings)) {
                                        $site_settings = Database::fetchOne("SELECT * FROM site_settings WHERE id = 1");
                                    }
                                    $mFb = $site_settings['facebook'] ?? 'https://www.facebook.com/profile.php?id=61596934201821&mibextid=rS40aB7S9Ucbxw6v';
                                    $mIg = $site_settings['instagram'] ?? 'https://www.instagram.com/djokhousesarl?cnvx=MW5sOHAzMmZpY2k0eQ==';
                                    $mIn = $site_settings['linkedin'] ?? 'https://www.linkedin.com/in/djokhouse-sarl-059209452?utm_source=share_via&utm_content=profile&utm_medium=member_android';
                                    $mWaRaw = !empty($site_settings['whatsapp']) ? $site_settings['whatsapp'] : ($site_settings['phone2'] ?? '+237 6 89 18 94 84');
                                    $mWaDigits = preg_replace('/[^0-9]/', '', $mWaRaw);
                                    $mTel = $site_settings['phone'] ?? '+237 6 87 01 75 33';
                                    ?>
                                    <div class="djok-menu-social-wrap">
                                        <ul class="djok-social-list djok-social-horizontal" style="justify-content:flex-start;">
                                            <?php if (!empty($mFb)): ?>
                                                <li><a href="<?= htmlspecialchars($mFb) ?>" target="_blank" rel="noopener" title="Facebook" aria-label="Facebook"><img src="images/social/facebook.jpeg" alt="Facebook"></a></li>
                                            <?php endif; ?>
                                            <?php if (!empty($mIg)): ?>
                                                <li><a href="<?= htmlspecialchars($mIg) ?>" target="_blank" rel="noopener" title="Instagram" aria-label="Instagram"><img src="images/social/instagram.jpeg" alt="Instagram"></a></li>
                                            <?php endif; ?>
                                            <?php if (!empty($mIn)): ?>
                                                <li><a href="<?= htmlspecialchars($mIn) ?>" target="_blank" rel="noopener" title="LinkedIn" aria-label="LinkedIn"><img src="images/social/linkedin.jpeg" alt="LinkedIn"></a></li>
                                            <?php endif; ?>
                                            <?php if (!empty($mWaDigits)): ?>
                                                <li><a href="https://wa.me/<?= $mWaDigits ?>" target="_blank" rel="noopener" title="WhatsApp" aria-label="WhatsApp"><img src="images/social/whatsapp.jpeg" alt="WhatsApp"></a></li>
                                            <?php endif; ?>
                                        </ul>
                                        <a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $mTel)) ?>" class="djok-menu-phone">
                                            <i class="fal fa-phone"></i> <?= htmlspecialchars($mTel) ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- nav-title-->
                        <div class="nav-holder-line"></div>
                        <div class="nav-title"><span><?= __('btn_menu') ?></span></div>
                        <!-- nav-title end-->
                    </div>
                    <div class="nav-holder-dec"></div>
                    <div class="nav-overlay"></div>
                    <!-- nav-holder end -->
