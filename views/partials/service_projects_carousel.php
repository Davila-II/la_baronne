<?php
$isEn = i18n::isEn();
$serviceProps = Database::fetchAll("SELECT id, title, category, type, image FROM properties ORDER BY is_featured DESC, id DESC LIMIT 6");
$carouselCatMap = [
    'Terrain' => __('filter_land'),
    'Urbanisme' => __('filter_urban'),
    'Topographie' => __('filter_topo'),
    'Bornage' => __('filter_bornage'),
    'Maison' => __('filter_house'),
    'Prestation' => __('filter_services'),
];
$carouselTypeLabel = function (string $t) use ($isEn): string {
    if (!$isEn) return $t;
    return match ($t) {
        'Vente' => 'For Sale',
        'En cours' => 'In Progress',
        'Projet réalisé' => 'Completed',
        default => $t,
    };
};
?>
<div class="grid-carousel-wrap fl-wrap">
    <div class="grid-carousel2 fl-wrap">
        <div class="swiper-container">
            <div class="swiper-wrapper">
                <?php foreach ($serviceProps as $sp): ?>
                    <div class="swiper-slide">
                        <div class="grid-item-holder">
                            <img src="<?= htmlspecialchars($sp['image']) ?>" alt="<?= htmlspecialchars($sp['title']) ?>">
                            <div class="grid-det">
                                <div class="grid-det_category">
                                    <a href="portfolio" class="ajax"><?= htmlspecialchars($carouselCatMap[$sp['category']] ?? $sp['category']) ?></a>
                                    <a href="portfolio" class="ajax"><?= htmlspecialchars($carouselTypeLabel($sp['type'])) ?></a>
                                </div>
                                <div class="grid-det-item">
                                    <a href="projetdetail?id=<?= (int)$sp['id'] ?>" class="ajax grid-det_link"><?= htmlspecialchars($sp['title']) ?></a>
                                </div>
                                <a href="<?= htmlspecialchars($sp['image']) ?>" class="grid-media-zoom image-popup"><i class="far fa-search"></i></a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="gc-slider-cont cc-next"><i class="fal fa-angle-right"></i></div>
    <div class="gc-slider-cont cc-prev"><i class="fal fa-angle-left"></i></div>
</div>
