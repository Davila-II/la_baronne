<?php
$isEn = i18n::isEn();

$faqs = $isEn ? [
    [
        'q' => 'How can I organize a land visit (in person or from abroad)?',
        'a' => 'You can schedule a site visit via our Contact page or WhatsApp. If you live abroad, our team arranges a filmed visit with geolocation, recent photos, and a detailed technical report, or welcomes a trusted representative of your choice on site.',
    ],
    [
        'q' => 'What documents must be verified before buying land in Cameroon?',
        'a' => 'Always verify the land title (Titre Foncier) or certificate of ownership, the seller’s identity and legal capacity to sell, the site plan / cadastral extract, the urban planning certificate, and confirm there are no ongoing disputes or mortgages.',
    ],
    [
        'q' => 'What are the key steps of a secure land acquisition?',
        'a' => '1) Identify the plot and verify its legal and cadastral status. 2) Conduct an on-site visit and boundary check. 3) Formalize payment terms in writing before any deposit and demand a receipt. 4) Sign the deed of sale before a notary and complete the land title transfer.',
    ],
    [
        'q' => 'Why is land demarcation (bornage) important?',
        'a' => 'Demarcation physically sets the exact boundaries of your plot using certified survey markers. It prevents neighborhood encroachments, clarifies exact surface area, and is an essential step before building or subdividing.',
    ],
    [
        'q' => 'How can I contact DjoKhouse and reach the right advisor?',
        'a' => 'You can reach our team directly by phone, WhatsApp (via the quick-access button at the bottom right), email, or through the online contact form. Specify your need (Land Advisory, Topography, Demarcation, Urban Planning, or Property Offer) and you will be directed to the dedicated specialist.',
    ],
] : [
    [
        'q' => 'Comment organiser la visite d’un terrain (sur place ou depuis l’étranger) ?',
        'a' => 'Vous pouvez planifier une visite via notre page Contact ou par WhatsApp. Si vous résidez à l’étranger, notre équipe organise une visite filmée géolocalisée avec photos récentes et compte-rendu technique, ou accueille sur place une personne de confiance de votre choix.',
    ],
    [
        'q' => 'Quels documents faut-il vérifier avant d’acheter un terrain ?',
        'a' => 'Il est indispensable de vérifier le Titre Foncier (ou pièce justifiant les droits du vendeur), l’identité et l’habilitation du vendeur, le plan de situation / extrait cadastral, le certificat d’urbanisme, ainsi que l’absence de litiges, d’oppositions ou d’hypothèques.',
    ],
    [
        'q' => 'Quelles sont les principales étapes d’une acquisition foncière sécurisée ?',
        'a' => '1) Identification du terrain et vérification des documents fonciers. 2) Visite sur place et contrôle des limites. 3) Formalisation écrite des conditions de paiement avant toute avance, avec reçu systématique. 4) Signature de l’acte devant notaire et suivi de la mutation ou du morcellement.',
    ],
    [
        'q' => 'Pourquoi faire un bornage et quand le réaliser ?',
        'a' => 'Le bornage matérialise officiellement les limites exactes de votre parcelle grâce à des bornes posées par un géomètre/topographe. Il évite les empiètements de voisinage, confirme la superficie réelle et sécurise tout projet de construction ou de lotissement.',
    ],
    [
        'q' => 'Comment contacter DjoKhouse et joindre le bon interlocuteur ?',
        'a' => 'Vous pouvez nous joindre par téléphone, par WhatsApp (bouton d’accès rapide en bas à droite), par email ou via le formulaire de contact en précisant votre besoin (Conseil immobilier, Topographie, Bornage, Urbanisme ou Achat de terrain) afin d’être orienté vers le responsable compétent.',
    ],
];
?>
<style>
.djok-faq-list { clear: both; width: 100%; margin-top: 24px; display: flex; flex-direction: column; gap: 14px; text-align: left; }
.djok-faq-item {
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    background: #ffffff;
    overflow: hidden;
    transition: border-color 0.2s ease;
}
.djok-faq-item.open { border-color: #008751; }
.djok-faq-q {
    width: 100%;
    text-align: left;
    background: none;
    border: none;
    padding: 18px 20px;
    font-size: 16px;
    font-weight: 700;
    color: #111827;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 14px;
}
.djok-faq-q i { color: #008751; transition: transform 0.2s ease; }
.djok-faq-item.open .djok-faq-q i { transform: rotate(45deg); }
.djok-faq-a {
    display: none;
    padding: 0 20px 18px 20px;
    color: #4b5563;
    font-size: 14.5px;
    line-height: 1.7;
}
.djok-faq-item.open .djok-faq-a { display: block; }
</style>

<div class="content">
    <div class="fixed-column-wrap init_fx-column">
        <div class="fixed-column-wrap-content">
            <div class="fixed-column-wrap_bg">
                <div class="bg" data-bg="images/bg/3.jpg"></div>
                <div class="overlay"></div>
                <div class="fixed-column-dec"></div>
            </div>
            <div class="fixed-column-wrap_title">
                <h2><span><?= $isEn ? 'FAQ' : 'Foire aux Questions' ?></span></h2>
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
                        <h2><?= $isEn ? 'Frequently Asked Questions' : 'Foire aux questions (FAQ)' ?></h2>
                        <p><?= $isEn
                            ? 'Clear answers about land visits, document checks, acquisition steps, demarcation, and contacting our team.'
                            : 'Réponses aux questions courantes sur la visite d’un terrain, les documents à vérifier, les étapes d’acquisition, le bornage et nos modalités de contact.' ?></p>
                        <div class="sec-title_dec"></div>
                    </div>

                    <div class="djok-faq-list">
                        <?php foreach ($faqs as $idx => $item): ?>
                            <div class="djok-faq-item <?= $idx === 0 ? 'open' : '' ?>">
                                <button type="button" class="djok-faq-q" onclick="this.parentElement.classList.toggle('open')">
                                    <span><?= htmlspecialchars($item['q']) ?></span>
                                    <i class="fal fa-plus"></i>
                                </button>
                                <div class="djok-faq-a">
                                    <?= htmlspecialchars($item['a']) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div style="margin-top:30px; background:#111827; color:#fff; padding:22px 24px; border-radius:10px; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:16px;">
                        <span style="font-size:15.5px; font-weight:600;"><?= $isEn ? 'Still have a question or a specific project?' : 'Vous avez une autre question ou un projet immobilier ?' ?></span>
                        <a href="contact" class="ajax" style="background:#008751; color:#fff; padding:12px 22px; border-radius:6px; font-weight:700; text-decoration:none;"><?= $isEn ? 'Contact our team' : 'Contactez notre équipe' ?></a>
                    </div>
                </div>
                <div class="clearfix"></div>
                <div class="section-number"><span>0</span>1<strong>.</strong></div>
            </section>
        </div>
    </div>
    <div class="limit-box fl-wrap"></div>
</div>
