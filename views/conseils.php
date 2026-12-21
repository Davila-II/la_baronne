<?php
$isEn = i18n::isEn();
$activeArticle = isset($_GET['article']) ? (int)$_GET['article'] : 0;

$articles = [
    1 => [
        'num' => '01',
        'image' => 'images/services/1.jpg',
        'title' => $isEn
            ? 'Investing in Cameroon from Abroad: What Precautions Should You Take?'
            : 'Investir au Cameroun depuis l’étranger : quelles précautions prendre ?',
        'excerpt' => $isEn
            ? 'Essential precautions to make your remote real estate investment a success.'
            : 'Les précautions à prendre pour réussir son investissement à distance.',
        'intro' => $isEn
            ? 'Investing in real estate in Cameroon while living abroad is entirely feasible. However, distance can make certain procedures more delicate. It is therefore essential to take a few precautions before committing.'
            : 'Investir dans l’immobilier au Cameroun lorsqu’on réside à l’étranger est tout à fait envisageable. Cependant, l’éloignement peut rendre certaines démarches plus délicates. Il est donc important de prendre quelques précautions avant de s’engager.',
        'points_title' => $isEn ? 'Key recommendations:' : 'Voici les principales recommandations :',
        'points' => $isEn ? [
            ['title' => 'Choose your contact carefully', 'text' => 'Work with an identifiable agency or professional with verifiable contact details who can provide accurate information on the property.'],
            ['title' => 'Request the land documents', 'text' => 'Require all documents identifying the land and verifying the seller’s rights. Have these documents reviewed by a qualified professional.'],
            ['title' => 'Demand concrete proof', 'text' => 'Ask for recent photographs, videos, and if possible an on-site visit by a trusted representative.'],
            ['title' => 'Secure your payments', 'text' => 'Avoid any money transfer without first verifying the seller, the documents, and the transaction terms. Always require written receipts.'],
            ['title' => 'Ensure regular follow-up', 'text' => 'Ask to be informed at every stage of the procedure and keep copies of all documents related to your acquisition.'],
        ] : [
            ['title' => 'Bien choisir son interlocuteur', 'text' => 'Privilégiez une agence ou un professionnel identifiable, disposant de coordonnées vérifiables et capable de vous fournir des informations précises sur le bien proposé.'],
            ['title' => 'Demander les documents du terrain', 'text' => 'Exigez les pièces permettant d’identifier le terrain et de vérifier les droits du vendeur. Faites examiner ces documents par un professionnel compétent.'],
            ['title' => 'Exiger des preuves concrètes', 'text' => 'Demandez des photographies récentes, des vidéos et, si possible, une visite du terrain par une personne de confiance.'],
            ['title' => 'Sécuriser les paiements', 'text' => 'Évitez tout transfert d’argent sans avoir préalablement vérifié le vendeur, les documents et les conditions de la transaction. Exigez systématiquement des justificatifs.'],
            ['title' => 'Assurer un suivi régulier', 'text' => 'Demandez à être informé de chaque étape de la procédure et conservez l’ensemble des documents relatifs à votre acquisition.'],
        ],
        'tip' => $isEn
            ? 'Distance should never be an obstacle to your real estate project. Thorough preparation, serious verification, and reliable support are key to investing with peace of mind.'
            : 'La distance ne doit pas être un obstacle à votre projet immobilier. Une bonne préparation, des vérifications sérieuses et un accompagnement fiable sont essentiels pour investir avec davantage de sérénité.',
    ],
    2 => [
        'num' => '02',
        'image' => 'images/services/2.jpg',
        'title' => $isEn
            ? 'Urban or Peri-Urban Land: Which One Should You Choose?'
            : 'Terrain en zone urbaine ou périurbaine : lequel choisir ?',
        'excerpt' => $isEn
            ? 'Understand the differences before making your decision.'
            : 'Comprendre les différences avant de prendre une décision.',
        'intro' => $isEn
            ? 'Choosing between land in an urban area and land in a peri-urban area depends mainly on your budget, your project, and your long-term goals.'
            : 'Le choix entre un terrain situé en zone urbaine et un terrain en zone périurbaine dépend principalement de votre budget, de votre projet et de vos objectifs à long terme.',
        'sections' => $isEn ? [
            [
                'heading' => 'A) Urban Land',
                'lead' => 'Located in an already developed area, it generally offers several advantages:',
                'bullets' => [
                    'Proximity to shops, schools, healthcare services, and transport.',
                    'Easier access to existing infrastructure (water, electricity, paved roads).',
                    'More immediate construction possibility, subject to the necessary checks.',
                ],
                'note' => 'On the other hand, its acquisition price can be higher.',
            ],
            [
                'heading' => 'B) Peri-Urban Land',
                'lead' => 'Located on the outskirts of a city or in a developing area, it can offer:',
                'bullets' => [
                    'More accessible acquisition prices.',
                    'Larger surface areas depending on available offers.',
                    'Strong appreciation potential as the area develops.',
                ],
                'note' => 'However, particular attention must be paid to accessibility, available infrastructure, planned urbanization, and land title status.',
            ],
            [
                'heading' => 'Which one to choose?',
                'lead' => 'If your goal is to build quickly near amenities, an urban area may be more suitable. If you have a more limited budget and are planning a medium- or long-term investment, a peri-urban area can also be very attractive.',
                'bullets' => [],
                'note' => '',
            ],
        ] : [
            [
                'heading' => 'A) Le terrain en zone urbaine',
                'lead' => 'Situé dans une zone déjà développée, il présente généralement plusieurs avantages :',
                'bullets' => [
                    'Une proximité avec les commerces, les écoles, les services de santé et les transports.',
                    'Un accès souvent plus facile aux infrastructures existantes.',
                    'Une possibilité de construction plus immédiate, sous réserve des vérifications nécessaires.',
                ],
                'note' => 'En contrepartie, son prix d’acquisition peut être plus élevé.',
            ],
            [
                'heading' => 'B) Le terrain en zone périurbaine',
                'lead' => 'Situé à la périphérie d’une ville ou dans une zone en développement, il peut offrir :',
                'bullets' => [
                    'Des prix d’acquisition parfois plus accessibles.',
                    'Des superficies plus importantes selon les offres disponibles.',
                    'Des perspectives de valorisation si la zone bénéficie d’un développement progressif.',
                ],
                'note' => 'Toutefois, il faut accorder une attention particulière à l’accessibilité, aux infrastructures disponibles, à l’urbanisation prévue et à la situation foncière.',
            ],
            [
                'heading' => 'Lequel choisir ?',
                'lead' => 'Si votre objectif est de construire rapidement à proximité des commodités, une zone urbaine peut être plus adaptée. Si vous disposez d’un budget limité et envisagez un investissement à moyen ou long terme, une zone périurbaine peut également être intéressante.',
                'bullets' => [],
                'note' => '',
            ],
        ],
        'tip' => $isEn
            ? 'Do not choose based solely on price or location. Make sure the land truly fits your project and that its land status has been verified.'
            : 'Ne choisissez pas uniquement en fonction du prix ou de la localisation. Assurez-vous que le terrain correspond réellement à votre projet et que sa situation foncière a été vérifiée.',
    ],
    3 => [
        'num' => '03',
        'image' => 'images/services/3.jpg',
        'title' => $isEn
            ? 'The 5 Checks to Make Before Paying a Deposit for Land'
            : 'Les 5 vérifications avant de verser une avance pour un terrain',
        'excerpt' => $isEn
            ? 'Essential precautions to avoid bad real estate transactions.'
            : 'Les précautions essentielles pour éviter les mauvaises transactions.',
        'intro' => $isEn
            ? 'Buying land represents a major financial commitment. Before paying any deposit, several checks are essential to limit the risk of a bad transaction.'
            : 'L’achat d’un terrain représente un engagement financier important. Avant de verser une avance, certaines vérifications sont indispensables pour limiter les risques de mauvaise transaction.',
        'points_title' => $isEn ? '5 essential steps:' : 'Les 5 vérifications indispensables :',
        'points' => $isEn ? [
            ['title' => '1) Verify the seller’s identity', 'text' => 'Make sure you know the identity of the person offering the land and verify that they are legally authorized to sell it.'],
            ['title' => '2) Examine the land documents', 'text' => 'Request all documents relating to the land and have their authenticity and legal status verified by qualified services or professionals.'],
            ['title' => '3) Check for known disputes', 'text' => 'Inquire about any possible contestation, competing claims, or other issues that could compromise your acquisition.'],
            ['title' => '4) Conduct a site visit', 'text' => 'Do not rely solely on photos: visit the site (or send a trusted expert) to verify location, boundaries, accessibility, and compliance with the information provided.'],
            ['title' => '5) Formalize the payment terms', 'text' => 'Before any payment, ensure the terms of the transaction are clearly established in writing (deposit amount, purpose, payment schedule, commitments of both parties) and always demand a receipt.'],
        ] : [
            ['title' => '1) Vérifier l’identité du vendeur', 'text' => 'Assurez-vous de connaître l’identité de la personne qui propose le terrain et de vérifier qu’elle est effectivement habilitée à le vendre.'],
            ['title' => '2) Examiner les documents fonciers', 'text' => 'Demandez les documents relatifs au terrain et faites vérifier leur authenticité ainsi que la situation juridique du bien auprès des services ou professionnels compétents.'],
            ['title' => '3) Vérifier l’absence de litiges connus', 'text' => 'Renseignez-vous sur l’existence éventuelle de contestations, de revendications concurrentes ou d’autres problèmes pouvant compromettre votre acquisition.'],
            ['title' => '4) Effectuer une visite du terrain', 'text' => 'Ne vous contentez pas des photographies : rendez-vous sur place afin de vérifier l’emplacement, les limites, l’accessibilité et la conformité du terrain avec les informations communiquées.'],
            ['title' => '5) Formaliser les conditions de paiement', 'text' => 'Avant tout versement, assurez-vous que les conditions de la transaction sont clairement établies par écrit (montant de l’avance, objet, modalités de paiement, engagements des parties) et exigez un reçu ou une preuve de paiement.'],
        ],
        'tip' => $isEn
            ? 'Never let haste guide your decision. Take the time to verify every element before committing financially. A successful purchase begins with a well-prepared transaction.'
            : 'Ne laissez jamais la précipitation guider votre décision. Prenez le temps de vérifier chaque élément avant de vous engager financièrement. Un achat immobilier réussi commence par une transaction bien préparée.',
    ],
];
?>
<style>
.djok-conseils-header { margin-bottom: 28px; }
.djok-conseils-kicker {
    color: #008751;
    font-size: 13px;
    font-weight: 800;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    margin-bottom: 6px;
}
.djok-conseils-lead {
    color: #4b5563;
    font-size: 16px;
    line-height: 1.6;
    max-width: 680px;
}
.djok-conseil-list {
    clear: both;
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 18px;
    margin-top: 24px;
}
.djok-conseil-card {
    display: flex;
    align-items: center;
    gap: 22px;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 18px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
}
.djok-conseil-card:hover {
    border-color: #008751;
    box-shadow: 0 10px 28px rgba(0, 135, 81, 0.08);
    transform: translateY(-2px);
}
.djok-conseil-thumb {
    flex: 0 0 150px;
    height: 120px;
    border-radius: 10px;
    overflow: hidden;
    background: #f3f4f6;
}
.djok-conseil-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.djok-conseil-body {
    flex: 1;
    text-align: left;
}
.djok-conseil-body h3 {
    font-size: 19px;
    font-weight: 700;
    color: #111827;
    margin: 0 0 8px 0;
    line-height: 1.35;
}
.djok-conseil-body p {
    font-size: 14.5px;
    color: #4b5563;
    margin: 0 0 12px 0;
    line-height: 1.55;
}
.djok-conseil-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #008751;
    font-weight: 700;
    font-size: 14px;
    text-decoration: none;
}
.djok-conseil-link:hover {
    text-decoration: underline;
}
.djok-article-detail {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 28px;
    margin-top: 24px;
    text-align: left;
}
.djok-article-back {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #008751;
    font-weight: 700;
    font-size: 13px;
    margin-bottom: 16px;
    text-decoration: none;
}
.djok-article-detail h3 {
    font-size: 24px;
    font-weight: 800;
    color: #111827;
    margin-bottom: 14px;
    line-height: 1.3;
}
.djok-article-intro {
    font-size: 15.5px;
    color: #374151;
    line-height: 1.75;
    margin-bottom: 20px;
}
.djok-article-points {
    list-style: none;
    padding: 0;
    margin: 16px 0 22px 0;
}
.djok-article-points li {
    background: #f9fafb;
    border-left: 3px solid #008751;
    padding: 12px 16px;
    margin-bottom: 10px;
    border-radius: 0 8px 8px 0;
    font-size: 14.5px;
    line-height: 1.65;
    color: #374151;
}
.djok-article-section {
    margin-bottom: 20px;
}
.djok-article-section h4 {
    font-size: 17px;
    font-weight: 700;
    color: #111827;
    margin-bottom: 8px;
}
.djok-article-section ul {
    padding-left: 20px;
    margin: 8px 0;
}
.djok-article-section ul li {
    margin-bottom: 6px;
    color: #374151;
    font-size: 14.5px;
    line-height: 1.6;
}
.djok-tip-box {
    background: rgba(0, 135, 81, 0.08);
    border: 1px solid rgba(0, 135, 81, 0.25);
    border-left: 4px solid #008751;
    border-radius: 8px;
    padding: 18px 20px;
    margin: 24px 0;
}
.djok-tip-box strong {
    display: block;
    color: #008751;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    margin-bottom: 6px;
}
.djok-tip-box p {
    margin: 0;
    color: #1f2937;
    font-size: 15px;
    line-height: 1.65;
}
.djok-article-cta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    background: #111827;
    color: #ffffff;
    padding: 20px 24px;
    border-radius: 10px;
    margin-top: 24px;
}
.djok-article-cta span {
    font-size: 15.5px;
    font-weight: 600;
}
.djok-article-cta a {
    background: #008751;
    color: #ffffff;
    padding: 12px 22px;
    border-radius: 6px;
    font-weight: 700;
    font-size: 14px;
    text-decoration: none;
    white-space: nowrap;
}
.djok-article-cta a:hover {
    background: #006f42;
}
@media (max-width: 640px) {
    .djok-conseil-card { flex-direction: column; align-items: stretch; }
    .djok-conseil-thumb { flex: none; width: 100%; height: 170px; }
}
</style>

<!-- content-->
<div class="content">
    <!--fixed-column-wrap-->
    <div class="fixed-column-wrap init_fx-column">
        <!--fixed-column-wrap-content-->
        <div class="fixed-column-wrap-content">
            <div class="fixed-column-wrap_bg">
                <div class="bg" data-bg="images/bg/3.jpg"></div>
                <div class="overlay"></div>
                <div class="hero-scroll-down-notifer">
                    <div class="scroll-down-wrap">
                        <div class="mousey">
                            <div class="scroller"></div>
                        </div>
                    </div>
                </div>
                <div class="fixed-column-dec"></div>
            </div>
            <!--fixed-column-wrap_title-->
            <div class="fixed-column-wrap_title">
                <h2><span><?= $isEn ? 'Real Estate Advisory' : 'Conseils Immobiliers' ?></span></h2>
            </div>
            <!--fixed-column-wrap_title end-->
            <div class="scroll-notifer"><?= __('scroll_down') ?></div>
            <div class="fwc-dec fwc-dec_top"></div>
            <div class="fwc-dec fwc-dec_right"></div>
            <div class="fixed-column-wrap_dec"></div>
        </div>
        <!--fixed-column-wrap-content end-->
    </div>
    <!--fixed-column-wrap end-->

    <!--column-wrap-->
    <div class="column-wrap">
        <!--column-wrap-container -->
        <div class="column-wrap-container white-bg fl-wrap single_cwc">
            <div class="col-wc_dec"></div>
            <!--section-->
            <section id="sec1" class="scroll-con-sec">
                <div class="container">
                    <div class="section-title fl-wrap djok-conseils-header">
                        <div class="djok-conseils-kicker"><?= $isEn ? 'REAL ESTATE ADVISORY' : 'CONSEILS IMMOBILIERS' ?></div>
                        <h2><?= $isEn ? 'Understanding real estate to invest with confidence' : 'Mieux comprendre l’immobilier pour investir en toute confiance.' ?></h2>
                        <p class="djok-conseils-lead">
                            <?= $isEn
                                ? 'Practical support, follow-up, and technical guidance on land and real estate procedures in Cameroon.'
                                : 'Accompagnement, traitement, suivi et conseils pratiques et techniques dans les procédures foncières et immobilières au Cameroun.' ?>
                        </p>
                        <div class="sec-title_dec"></div>
                    </div>

                    <?php if ($activeArticle && isset($articles[$activeArticle])): $art = $articles[$activeArticle]; ?>
                        <div class="djok-article-detail">
                            <a href="conseils" class="djok-article-back ajax">← <?= $isEn ? 'Back to all guides' : 'Retour à la liste des conseils' ?></a>
                            <h3><?= $art['num'] ?>. <?= htmlspecialchars($art['title']) ?></h3>
                            <p class="djok-article-intro"><?= htmlspecialchars($art['intro']) ?></p>

                            <?php if (!empty($art['points'])): ?>
                                <p style="font-weight:700; color:#111827; margin-bottom:10px;"><?= htmlspecialchars($art['points_title']) ?></p>
                                <ul class="djok-article-points">
                                    <?php foreach ($art['points'] as $pt): ?>
                                        <li><strong><?= htmlspecialchars($pt['title']) ?> :</strong> <?= htmlspecialchars($pt['text']) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>

                            <?php if (!empty($art['sections'])): ?>
                                <?php foreach ($art['sections'] as $sec): ?>
                                    <div class="djok-article-section">
                                        <h4><?= htmlspecialchars($sec['heading']) ?></h4>
                                        <p style="color:#374151; font-size:14.5px; line-height:1.65;"><?= htmlspecialchars($sec['lead']) ?></p>
                                        <?php if (!empty($sec['bullets'])): ?>
                                            <ul>
                                                <?php foreach ($sec['bullets'] as $b): ?>
                                                    <li><?= htmlspecialchars($b) ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php endif; ?>
                                        <?php if (!empty($sec['note'])): ?>
                                            <p style="color:#b45309; font-weight:600; font-size:14px; margin-top:6px;"><?= htmlspecialchars($sec['note']) ?></p>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <div class="djok-tip-box">
                                <strong><?= $isEn ? 'The DjoKhouse Tip' : 'Le Conseil DjoKhouse' ?></strong>
                                <p><?= htmlspecialchars($art['tip']) ?></p>
                            </div>

                            <div class="djok-article-cta">
                                <span><?= $isEn ? 'Do you have a real estate project?' : 'Vous avez un projet immobilier ?' ?></span>
                                <a href="contact" class="ajax"><?= $isEn ? 'Contact our team' : 'Contactez notre équipe' ?></a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="djok-conseil-list">
                        <?php foreach ($articles as $id => $art): ?>
                            <?php if ($activeArticle === $id) continue; ?>
                            <article class="djok-conseil-card">
                                <div class="djok-conseil-thumb">
                                    <img src="<?= htmlspecialchars($art['image']) ?>" alt="<?= htmlspecialchars($art['title']) ?>">
                                </div>
                                <div class="djok-conseil-body">
                                    <h3><?= $art['num'] ?>. <?= htmlspecialchars($art['title']) ?></h3>
                                    <p><?= htmlspecialchars($art['excerpt']) ?></p>
                                    <a href="conseils?article=<?= $id ?>" class="djok-conseil-link ajax">
                                        <?= $isEn ? 'Read guide' : 'Lire le conseil' ?> →
                                    </a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <div class="djok-article-cta" style="margin-top:32px;">
                        <span><?= $isEn ? 'Do you have a real estate project or need legal land advice?' : 'Vous avez un projet immobilier ou besoin d’un avis foncier ?' ?></span>
                        <a href="contact" class="ajax"><?= $isEn ? 'Contact our team' : 'Contactez notre équipe' ?></a>
                    </div>
                </div>
                <div class="clearfix"></div>
                <div class="section-number">
                    <span>0</span>1<strong>.</strong>
                </div>
            </section>
            <!--section end-->
        </div>
        <!--column-wrap-container end-->

        <div class="scroll-fixed-column-content sn_wrap fl-wrap">
            <div class="container">
                <!--page-scroll-nav-->
                <div class="services-nav">
                    <ul>
                        <li><a href="conseils" class="ajax"><?= __('nav_conseils') ?></a></li>
                        <li><a href="urbanisme" class="ajax"><?= __('nav_urbanisme') ?></a></li>
                        <li><a href="topographie" class="ajax"><?= __('nav_topographie') ?></a></li>
                        <li><a href="bornage" class="ajax"><?= __('nav_bornage') ?></a></li>
                        <li><a href="prestation" class="ajax"><?= __('nav_prestation') ?></a></li>
                    </ul>
                </div>
                <!--page-scroll-nav end-->
            </div>
        </div>
    </div>
    <!--column-wrap end-->
    <div class="limit-box fl-wrap"></div>
</div>
<!-- content end  -->
