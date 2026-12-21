<?php
$isEn = i18n::isEn();

$documents = [];
try {
    $documents = Database::fetchAll("SELECT * FROM documents ORDER BY category ASC, id DESC");
} catch (Throwable $e) {
    $documents = [];
}

$categories = [];
foreach ($documents as $doc) {
    $cat = trim($doc['category'] ?? '');
    if ($cat !== '' && !in_array($cat, $categories, true)) {
        $categories[] = $cat;
    }
}
?>
<style>
.djok-doc-filters {
    clear: both;
    width: 100%;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin: 20px 0 26px;
}
.djok-doc-filter-btn {
    background: #f3f4f6;
    color: #374151;
    border: 1px solid #e5e7eb;
    padding: 8px 16px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}
.djok-doc-filter-btn:hover {
    border-color: #008751;
    color: #008751;
}
.djok-doc-filter-btn.active {
    background: #008751;
    color: #ffffff;
    border-color: #008751;
}
.djok-doc-grid {
    clear: both;
    width: 100%;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
    gap: 18px;
    text-align: left;
}
.djok-doc-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 20px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 14px;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.djok-doc-card:hover {
    border-color: #008751;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
}
.djok-doc-head {
    display: flex;
    align-items: flex-start;
    gap: 14px;
}
.djok-doc-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    background: rgba(220, 38, 38, 0.1);
    color: #dc2626;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}
.djok-doc-cat {
    display: inline-block;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #008751;
    background: rgba(0, 135, 81, 0.1);
    padding: 3px 10px;
    border-radius: 999px;
    margin-bottom: 6px;
}
.djok-doc-title {
    font-size: 15.5px;
    font-weight: 700;
    color: #111827;
    margin: 0 0 6px;
    line-height: 1.35;
}
.djok-doc-desc {
    font-size: 13.5px;
    color: #4b5563;
    line-height: 1.55;
    margin: 0;
}
.djok-doc-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding-top: 12px;
    border-top: 1px solid #f3f4f6;
}
.djok-doc-size {
    font-size: 12px;
    color: #6b7280;
    font-weight: 600;
}
.djok-doc-btns {
    display: flex;
    gap: 8px;
}
.djok-doc-btn-view {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 12px;
    border-radius: 6px;
    font-size: 12.5px;
    font-weight: 600;
    color: #111827;
    background: #f3f4f6;
    text-decoration: none;
}
.djok-doc-btn-view:hover {
    background: #e5e7eb;
}
.djok-doc-btn-dl {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 12px;
    border-radius: 6px;
    font-size: 12.5px;
    font-weight: 600;
    color: #ffffff;
    background: #008751;
    text-decoration: none;
}
.djok-doc-btn-dl:hover {
    background: #006b40;
}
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
                <h2><span><?= $isEn ? 'Documentation' : 'Documentation' ?></span></h2>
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
                        <h2><?= $isEn ? 'PDF Documentation & Resources' : 'Documentation & Fichiers PDF' ?></h2>
                        <p><?= $isEn
                            ? 'Browse and download our official guides, land procedure documents, and forms organized by category.'
                            : 'Consultez et téléchargez nos guides officiels, fiches techniques, formulaires et documents fonciers classés par catégorie.' ?></p>
                        <div class="sec-title_dec"></div>
                    </div>

                    <?php if (!empty($categories)): ?>
                        <div class="djok-doc-filters" id="docCategoryFilters">
                            <button type="button" class="djok-doc-filter-btn active" data-cat="all">
                                <?= $isEn ? 'All categories' : 'Toutes les catégories' ?> (<?= count($documents) ?>)
                            </button>
                            <?php foreach ($categories as $cat): ?>
                                <button type="button" class="djok-doc-filter-btn" data-cat="<?= htmlspecialchars($cat) ?>">
                                    <?= htmlspecialchars($cat) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (empty($documents)): ?>
                        <div style="background:#f9fafb; border:1px dashed #d1d5db; border-radius:10px; padding:32px 24px; text-align:center;">
                            <i class="fal fa-file-pdf" style="font-size:36px; color:#008751; margin-bottom:12px; display:block;"></i>
                            <h3 style="font-size:17px; color:#111827; margin-bottom:8px;">
                                <?= $isEn ? 'Documentation library coming soon' : 'Bibliothèque documentaire en cours de mise à jour' ?>
                            </h3>
                            <p style="font-size:14px; color:#4b5563; max-width:520px; margin:0 auto;">
                                <?= $isEn
                                    ? 'Official PDF guides, forms, and land procedure documents will be published here by category. Need a specific document right now? Contact our team.'
                                    : 'Nos guides PDF, formulaires et documents de procédures foncières seront disponibles ici par catégorie. Besoin d’un document précis dès maintenant ? Contactez notre équipe.' ?>
                            </p>
                        </div>
                    <?php else: ?>
                        <div class="djok-doc-grid" id="docGrid">
                            <?php foreach ($documents as $doc): ?>
                                <div class="djok-doc-card" data-category="<?= htmlspecialchars($doc['category']) ?>">
                                    <div>
                                        <div class="djok-doc-head">
                                            <div class="djok-doc-icon"><i class="fal fa-file-pdf"></i></div>
                                            <div>
                                                <span class="djok-doc-cat"><?= htmlspecialchars($doc['category']) ?></span>
                                                <h3 class="djok-doc-title"><?= htmlspecialchars($doc['title']) ?></h3>
                                            </div>
                                        </div>
                                        <?php if (!empty($doc['description'])): ?>
                                            <p class="djok-doc-desc" style="margin-top:10px;"><?= htmlspecialchars($doc['description']) ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="djok-doc-actions">
                                        <span class="djok-doc-size">
                                            <i class="fal fa-file"></i> PDF<?= !empty($doc['file_size']) ? ' • ' . htmlspecialchars($doc['file_size']) : '' ?>
                                        </span>
                                        <div class="djok-doc-btns">
                                            <a href="<?= htmlspecialchars($doc['file_url']) ?>" target="_blank" rel="noopener" class="djok-doc-btn-view">
                                                <i class="fal fa-eye"></i> <?= $isEn ? 'View' : 'Ouvrir' ?>
                                            </a>
                                            <a href="<?= htmlspecialchars($doc['file_url']) ?>" download class="djok-doc-btn-dl">
                                                <i class="fal fa-download"></i> <?= $isEn ? 'Download' : 'Télécharger' ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div style="margin-top:30px; background:#111827; color:#fff; padding:22px 24px; border-radius:10px; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:16px;">
                        <span style="font-size:15.5px; font-weight:600;"><?= $isEn ? 'Need assistance with land documents or procedures?' : 'Besoin d’un accompagnement sur vos documents fonciers ?' ?></span>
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

<script>
(function () {
    var filters = document.getElementById('docCategoryFilters');
    if (!filters) return;
    filters.addEventListener('click', function (e) {
        var btn = e.target.closest('.djok-doc-filter-btn');
        if (!btn) return;
        filters.querySelectorAll('.djok-doc-filter-btn').forEach(function (b) {
            b.classList.remove('active');
        });
        btn.classList.add('active');
        var cat = btn.dataset.cat;
        document.querySelectorAll('#docGrid .djok-doc-card').forEach(function (card) {
            card.style.display = (cat === 'all' || card.dataset.category === cat) ? 'flex' : 'none';
        });
    });
})();
</script>
