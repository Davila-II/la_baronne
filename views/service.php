<?php
$isEn = i18n::isEn();
$servicesList = [
    [
        'num' => '01',
        'href' => 'conseils',
        'image' => 'images/services/1.jpg',
        'title' => __('nav_conseils'),
        'desc' => $isEn
            ? 'Practical guides and technical support to invest safely in Cameroon from abroad or locally.'
            : 'Guides pratiques et accompagnement technique pour investir sereinement au Cameroun.',
    ],
    [
        'num' => '02',
        'href' => 'urbanisme',
        'image' => 'images/services/2.jpg',
        'title' => __('nav_urbanisme'),
        'desc' => $isEn
            ? 'Subdivisions, urban and rural land development, urban planning certificates, and building permit files.'
            : 'Création de lotissements, aménagements urbains/ruraux, certificats d’urbanisme et permis de construire.',
    ],
    [
        'num' => '03',
        'href' => 'topographie',
        'image' => 'images/services/3.jpg',
        'title' => __('nav_topographie'),
        'desc' => $isEn
            ? 'Topographical surveys, leveling, plot division, civil engineering plans, and site supervision.'
            : 'Levés topographiques, nivellement, division de parcelles, plans de génie civil et contrôle des travaux.',
    ],
    [
        'num' => '04',
        'href' => 'bornage',
        'image' => 'images/services/6.jpg',
        'title' => __('nav_bornage'),
        'desc' => $isEn
            ? 'Amicable demarcation, boundary verification, and complete administrative processing of land files.'
            : 'Bornage à l’amiable, délimitation de propriété et traitement complet des dossiers fonciers.',
    ],
    [
        'num' => '05',
        'href' => 'prestation',
        'image' => 'images/services/4.jpg',
        'title' => __('nav_prestation'),
        'desc' => $isEn
            ? 'Civil works (BTP), interior design, site supervision, and coordination of vetted contractors.'
            : 'Travaux BTP, design intérieur, suivi des gros et moyens œuvres et coordination de prestataires.',
    ],
];
?>
<div class="content">
    <div class="fixed-column-wrap init_fx-column">
        <div class="fixed-column-wrap-content">
            <div class="fixed-column-wrap_bg">
                <div class="bg" data-bg="images/bg/3.jpg"></div>
                <div class="overlay"></div>
                <div class="fixed-column-dec"></div>
            </div>
            <div class="fixed-column-wrap_title">
                <h2><span><?= __('nav_services') ?></span></h2>
            </div>
            <div class="scroll-notifer"><?= __('scroll_down') ?></div>
            <div class="fwc-dec fwc-dec_top"></div>
            <div class="fwc-dec fwc-dec_right"></div>
            <div class="fixed-column-wrap_dec"></div>
        </div>
    </div>

    <div class="column-wrap">
        <div class="column-wrap-container white-bg fl-wrap single_cwc">
            <div class="col-wc_dec"></div>
            <section id="sec1" class="scroll-con-sec">
                <div class="container">
                    <div class="section-title fl-wrap">
                        <h2><?= __('sec_services_title') ?></h2>
                        <p><?= __('sec_services_subtitle') ?></p>
                        <div class="sec-title_dec"></div>
                    </div>

                    <div class="row" style="text-align:left;">
                        <?php foreach ($servicesList as $srv): ?>
                            <div class="col-md-6" style="margin-bottom:24px;">
                                <div style="border:1px solid #e5e7eb; border-radius:10px; overflow:hidden; background:#fff; height:100%; display:flex; flex-direction:column;">
                                    <div style="height:170px; overflow:hidden; position:relative;">
                                        <img src="<?= htmlspecialchars($srv['image']) ?>" alt="<?= htmlspecialchars($srv['title']) ?>" style="width:100%; height:100%; object-fit:cover; display:block;">
                                        <span style="position:absolute; top:12px; left:12px; background:#008751; color:#fff; font-weight:800; font-size:12px; padding:4px 9px; border-radius:4px;"><?= $srv['num'] ?>.</span>
                                    </div>
                                    <div style="padding:18px; flex:1; display:flex; flex-direction:column;">
                                        <h3 style="font-size:18px; font-weight:700; margin:0 0 8px 0;">
                                            <a href="<?= htmlspecialchars($srv['href']) ?>" class="ajax" style="color:#111827; text-decoration:none;"><?= htmlspecialchars($srv['title']) ?></a>
                                        </h3>
                                        <p style="font-size:14px; color:#4b5563; line-height:1.6; margin:0 0 14px 0; flex:1;"><?= htmlspecialchars($srv['desc']) ?></p>
                                        <a href="<?= htmlspecialchars($srv['href']) ?>" class="ajax" style="color:#008751; font-weight:700; font-size:13.5px; text-decoration:none;">
                                            <?= __('btn_details') ?> →
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div style="margin-top:20px; background:#111827; color:#fff; padding:22px 24px; border-radius:10px; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:14px;">
                        <span style="font-size:15.5px; font-weight:600;">
                            <?= $isEn ? 'Need guidance or a tailored quote?' : 'Besoin d’un accompagnement ou d’un devis personnalisé ?' ?>
                        </span>
                        <a href="contact" class="ajax" style="background:#008751; color:#fff; padding:11px 22px; border-radius:6px; font-weight:700; text-decoration:none;">
                            <?= __('btn_contact_us') ?>
                        </a>
                    </div>
                </div>
                <div class="clearfix"></div>
                <div class="section-number"><span>0</span>1<strong>.</strong></div>
            </section>
        </div>
    </div>
    <div class="limit-box fl-wrap"></div>
</div>
