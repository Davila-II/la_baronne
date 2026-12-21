<!DOCTYPE HTML>
<html lang="<?= i18n::lang() ?>">
<head>
        <!--=============== basic  ===============-->
        <meta charset="UTF-8">
        <title><?= !empty($page_title) ? htmlspecialchars($page_title) : __('site_title') ?></title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
        <meta name="robots" content="index, follow"/>
        <meta name="keywords" content="DjoKhouse, SARL, immobilier, terrain, Cameroun, topographie, urbanisme, land, real estate, Douala"/>
        <meta name="description" content="<?= __('meta_description') ?>"/>
        <!--=============== css  ===============-->
        <link type="text/css" rel="stylesheet" href="css/plugins.css">
        <link type="text/css" rel="stylesheet" href="css/style.css">
        <link type="text/css" rel="stylesheet" href="css/color.css">
        <link type="text/css" rel="stylesheet" href="css/light.css">
        <!--=============== favicons ===============-->
        <link rel="shortcut icon" href="images/favicon.ico">
    </head>
    <body>
        <!--loader-->
        <div class="loader-wrap">
            <div class="spinner">
                <div class="double-bounce1"></div>
                <div class="double-bounce2"></div>
            </div>
        </div>
        <!--loader end--> 
        <!-- main start  -->
        <div id="main">
            <!-- main-header-->
            <header class="main-header">
                <a href="home" class="logo-holder ajax"><img src="images/logo.png" style="height:75px !important; width:auto !important; padding:5px !important;" alt="logo DjoKhouse SARL"></a>
                <!-- nav-button-wrap-->
                <div class="nav-button but-hol">
                    <span class="nos"></span>
                    <span class="ncs"></span>
                    <span class="nbs"></span>
                    <div class="menu-button-text"><?= __('btn_menu') ?></div>
                </div>
                <!-- nav-button-wrap end-->

                <div class="progress-bar-wrap">
                    <div class="progress-bar color-bg"></div>
                </div>
                <?php
                global $site_settings;
                if (empty($site_settings)) {
                    $site_settings = Database::fetchOne("SELECT * FROM site_settings WHERE id = 1");
                }
                $hdrFb = $site_settings['facebook'] ?? 'https://www.facebook.com/profile.php?id=61596934201821&mibextid=rS40aB7S9Ucbxw6v';
                $hdrIg = $site_settings['instagram'] ?? 'https://www.instagram.com/djokhousesarl?cnvx=MW5sOHAzMmZpY2k0eQ==';
                $hdrIn = $site_settings['linkedin'] ?? 'https://www.linkedin.com/in/djokhouse-sarl-059209452?utm_source=share_via&utm_content=profile&utm_medium=member_android';
                $hdrWaRaw = !empty($site_settings['whatsapp']) ? $site_settings['whatsapp'] : ($site_settings['phone2'] ?? '+237 6 89 18 94 84');
                $hdrWaDigits = preg_replace('/[^0-9]/', '', $hdrWaRaw);
                ?>
                <div class="header_social">
                    <ul class="djok-social-list djok-social-vertical">
                        <?php if (!empty($hdrFb)): ?>
                            <li><a href="<?= htmlspecialchars($hdrFb) ?>" target="_blank" rel="noopener" title="Facebook" aria-label="Facebook"><img src="images/social/facebook.jpeg" alt="Facebook"></a></li>
                        <?php endif; ?>
                        <?php if (!empty($hdrIg)): ?>
                            <li><a href="<?= htmlspecialchars($hdrIg) ?>" target="_blank" rel="noopener" title="Instagram" aria-label="Instagram"><img src="images/social/instagram.jpeg" alt="Instagram"></a></li>
                        <?php endif; ?>
                        <?php if (!empty($hdrIn)): ?>
                            <li><a href="<?= htmlspecialchars($hdrIn) ?>" target="_blank" rel="noopener" title="LinkedIn" aria-label="LinkedIn"><img src="images/social/linkedin.jpeg" alt="LinkedIn"></a></li>
                        <?php endif; ?>
                        <?php if (!empty($hdrWaDigits)): ?>
                            <li><a href="https://wa.me/<?= $hdrWaDigits ?>" target="_blank" rel="noopener" title="WhatsApp" aria-label="WhatsApp"><img src="images/social/whatsapp.jpeg" alt="WhatsApp"></a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <!-- share-button -->
                <div class="folio-btn showshare">
                    <div class="folio-btn-item"></div>
                    <span class="folio-btn-tooltip"><?= __('btn_share') ?></span>
                </div>
                <!-- share-button end -->
            </header>
            <!-- main-header end-->
            <!-- top-header-->
            <div class="top-header top-header-half">
                <div class="page-subtitle">
                    <span></span>
                </div>
                <a href="contact" class="single-page-fixed-row-link ajax"><i class="fal fa-envelope"></i> <span><?= __('btn_contact_us') ?></span></a>			
            </div>
            <!-- top-header end-->
