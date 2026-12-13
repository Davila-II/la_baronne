<?php
global $site_settings;
if (empty($site_settings)) {
    $site_settings = Database::fetchOne("SELECT * FROM site_settings WHERE id = 1");
}
$isEn = i18n::isEn();
$serviceLabel = $serviceLabel ?? ($isEn ? 'our dedicated team' : 'notre service dédié');
$phoneRaw = $site_settings['phone'] ?? '(+237) 696 052 390';
$waRaw = !empty($site_settings['whatsapp']) ? $site_settings['whatsapp'] : ($site_settings['phone2'] ?? $phoneRaw);
$waDigits = preg_replace('/[^0-9]/', '', $waRaw);
$steps = $isEn ? [
    ['num' => '01', 'title' => 'Request & Initial Assessment', 'desc' => 'Review of your project, location, existing documents, and preparation of a clear quote.'],
    ['num' => '02', 'title' => 'Field Visit & Technical Survey', 'desc' => 'On-site intervention by our surveyors, topographers, or urban planners with verified measurements.'],
    ['num' => '03', 'title' => 'Processing & Compliance', 'desc' => 'Technical, cadastral, and regulatory processing in compliance with Cameroonian standards.'],
    ['num' => '04', 'title' => 'Delivery & Follow-up', 'desc' => 'Handover of official plans, reports, or files, plus ongoing support until completion.'],
] : [
    ['num' => '01', 'title' => 'Analyse du besoin & Devis', 'desc' => 'Étude de votre demande, de la localisation et des pièces disponibles, puis établissement d’un devis clair.'],
    ['num' => '02', 'title' => 'Descente sur site & Relevés', 'desc' => 'Intervention sur le terrain par nos topographes, géomètres ou urbanistes pour des vérifications précises.'],
    ['num' => '03', 'title' => 'Traitement technique & conformité', 'desc' => 'Montage et vérification des dossiers techniques, cadastraux et réglementaires selon les normes en vigueur.'],
    ['num' => '04', 'title' => 'Remise des livrables & Suivi', 'desc' => 'Livraison des plans, rapports ou dossiers complets avec accompagnement jusqu’à l’aboutissement du projet.'],
];
?>
<div style="margin: 28px 0 24px 0; text-align:left;">
    <h4 style="font-size:18px; font-weight:700; color:#111827; margin-bottom:14px;">
        <?= $isEn ? 'Key Intervention Steps' : 'Les principales étapes de notre intervention' ?>
    </h4>
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(210px, 1fr)); gap:14px;">
        <?php foreach ($steps as $st): ?>
            <div style="background:#f9fafb; border:1px solid #e5e7eb; border-top:3px solid #008751; border-radius:8px; padding:14px 16px;">
                <div style="font-size:12px; font-weight:800; color:#008751; margin-bottom:4px;"><?= $st['num'] ?>.</div>
                <div style="font-size:14.5px; font-weight:700; color:#111827; margin-bottom:6px;"><?= htmlspecialchars($st['title']) ?></div>
                <p style="font-size:13px; color:#4b5563; line-height:1.55; margin:0;"><?= htmlspecialchars($st['desc']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div style="background:#111827; color:#ffffff; border-radius:10px; padding:20px 22px; margin: 20px 0 28px 0; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:14px; text-align:left;">
    <div>
        <div style="font-size:12px; text-transform:uppercase; letter-spacing:0.8px; color:#34d399; font-weight:700;">
            <?= $isEn ? 'Reach the Dedicated Department' : 'Joindre le service compétent' ?>
        </div>
        <div style="font-size:15.5px; font-weight:700; margin-top:4px;">
            <?= htmlspecialchars($serviceLabel) ?> — <a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $phoneRaw)) ?>" style="color:#ffffff; text-decoration:underline;"><?= htmlspecialchars($phoneRaw) ?></a>
        </div>
    </div>
    <div style="display:flex; flex-wrap:wrap; gap:10px;">
        <?php if (!empty($waDigits)): ?>
            <a href="https://wa.me/<?= $waDigits ?>" target="_blank" rel="noopener" style="background:#25d366; color:#fff; padding:10px 16px; border-radius:6px; font-weight:700; font-size:13px; text-decoration:none;">
                <i class="fab fa-whatsapp"></i> WhatsApp
            </a>
        <?php endif; ?>
        <a href="contact" class="ajax" style="background:#008751; color:#fff; padding:10px 16px; border-radius:6px; font-weight:700; font-size:13px; text-decoration:none;">
            <?= $isEn ? 'Request a Quote' : 'Demander un devis' ?>
        </a>
    </div>
</div>
