# TODO — Corrections & Améliorations DjoKhouse

Source : [correction/mae saisie.pdf](correction/mae%20saisie.pdf) & [correction/WhatsApp Image 2026-12-11 at 12.30.51.jpeg](correction/WhatsApp%20Image%202026-12-11%20at%2012.30.51.jpeg)

---

## 1. Conseils Immobiliers (Prioritaire)
- [x] Refondre `views/conseils.php` selon la maquette (titre **CONSEILS IMMOBILIERS**, sous-titre *"Mieux comprendre l'immobilier pour investir en toute confiance."*, cartes numérotées `01.`, `02.`, `03.` avec vignette, titre, court résumé et lien *"Lire le conseil →"*).
- [x] Intégrer les 3 articles détaillés du PDF (avec titre accrocheur, intro courte, explications pratiques, encadré **Le Conseil DjoKhouse**, et bouton CTA *"Vous avez un projet immobilier ? Contactez notre équipe."*) :
  - `01.` Investir au Cameroun depuis l'étranger : quelles précautions prendre ?
  - `02.` Terrain en zone urbaine ou périurbaine : lequel choisir ?
  - `03.` Les 5 vérifications à effectuer avant de verser une avance pour un terrain
- [x] Corriger les coquilles rédactionnelles des textes issus du PDF.
- [x] Relier la section Conseils depuis la page d'accueil (`views/home.php`).

## 2. Suppression des textes de démonstration & coquilles
- [x] Supprimer les `Lorem ipsum` et faux profils d'équipe (`David Gray`, `Alica Limishko`, `Olivia Edminton`, `Kevin Brunt`, numéro `03.` dupliqué) dans `views/home.php` et `views/service.php`.
- [x] Supprimer les réalisations factices (`Theatre de Stoep`, `Architecture`, `Interior`, `portfolio-single.html`) dans `views/conseils.php`, `views/urbanisme.php`, `views/topographie.php`, `views/bornage.php`, `views/prestation.php` et les remplacer par des liens/projets réels.
- [x] Corriger les coquilles visibles (`Présentaion` → `Présentation`, `Conatctez-Nous` → `Contactez-nous`).

## 3. Visibilité réseaux sociaux, accès rapide contacts & RCCM
- [x] Remplacer les mentions textuelles `Fb`, `In`, `Wa` dans `views/footer.php` **et `views/header.php`** par les logos officiels cliquables (`images/social/`, issus de `logo reseaux/` : Facebook, Instagram, LinkedIn, WhatsApp) et corriger le contraste dans `css/light.css`.
- [x] Renseigner les liens officiels Facebook, Instagram, LinkedIn et le numéro WhatsApp (`+237 6 89 18 94 84`) dans `data/djokhouse.db`, `models/Database.php`, et `supabase_migration.sql`.
- [x] Ajouter un accès rapide aux coordonnées et au contact WhatsApp (`views/footer.php` / `views/contact.php` / pages services) + champ `whatsapp` éditable dans `views/admin.php`.
- [x] Ajouter le champ **numéro RCCM** et mentions légales d'immatriculation dans `site_settings` / `views/admin.php` et l'afficher dans `views/footer.php` (valeur exacte à renseigner par le client).

## 4. FAQ & Fiche détaillée des biens / terrains
- [x] Créer une page/section **Foire aux questions (FAQ)** (`views/faq.php` + route `faq` dans `index.php` + lien menu) couvrant : visite d'un terrain, documents à vérifier, étapes d'une acquisition, bornage et modalités de contact.
- [x] Enrichir la fiche détaillée des biens (`views/projetdetail.php` + `views/admin.php`) : référence du bien, localisation, superficie, prix & modalités de négociation, informations foncières vérifiées, galerie multi-photos et contact direct du responsable.
- [x] Sécuriser `views/admin.php` (échappement JSON dans `editProperty` / `editService` et suppression de l'indice mot de passe par défaut).

## 5. Compteurs, Services & Version anglaise
- [x] Masquer ou remplacer les compteurs non vérifiés (`25`, `145`, `357`, `1825` démarrant à `0`) dans `views/about.php`.
- [x] Détailler les prestations, étapes principales et contact du service compétent sur les pages services (`urbanisme.php`, `topographie.php`, `bornage.php`, `prestation.php`) et remplacer `views/service.php` (ex-Lorem Ipsum) par une vue bilingue réelle.
- [x] Nettoyer `views/home.php` (liens cassés `decoration`/`""`, vidéo démo Vimeo masquée, typo `Porfolio`, blocs traduits FR/EN), ajouter la clé manquante `sec_about_p4` (`langs/fr.php`, `langs/en.php`) et corriger l'accumulation `?lang=` dans le sélecteur de langue.
- [x] Créer `supabase_migration.sql` pour aligner le schéma PostgreSQL en production.

## 6. À valider / fournir par le client
- [x] Uniformiser la dénomination juridique en **DjoKhouse SARL** dans tout le code actif, la base locale (`data/djokhouse.db`) et `supabase_migration.sql`.
- [ ] Fournir le numéro **RCCM** officiel et les coordonnées exactes des responsables par service.
- [ ] Fournir les photographies réelles et fiches complètes des réalisations (nature, localisation, état d'avancement), la vidéo officielle de présentation, l'équipe réelle et les chiffres exacts pour les statistiques.
- [ ] Préciser le besoin : *"Au niveau de la documentation : classer certains titres par ordre topographique"*.
- [x] Exécuter `supabase_migration.sql` dans Supabase SQL Editor lors du déploiement et changer le mot de passe admin par défaut.

## 7. Constats du test local (visuel & UX à corriger)
> Testé sur `php -S 127.0.0.1:8765 router.php` : 15 routes HTTP 200, 37 assets locaux HTTP 200 (0 erreur 404).
- [ ] **Barre infos sur `views/projetdetail.php` (`.parallax-header`)** : les balises `<strong>` (Localisation, Superficie) sont en texte foncé sur fond `#35353A` → passer `.parallax-header strong` en `#ffffff` (ou passer la barre en thème clair).
- [ ] **Colonne fixe droite (`css/light.css` — `.fixed-column-wrap_bg`)** : les overrides `background: #ffffff !important` recouvrent partiellement l'image de fond sur les pages à colonne fixe (`projetdetail`, `conseils`, `faq`, `about`, services) → corriger `.fixed-column-wrap_bg` / `.fixed-column-wrap_title h2` pour garder l'image visible et le titre lisible.
- [ ] **Chiffre décoratif `.section-number` coupé (`U2.` au lieu de `02.`)** : `.section-number span:before` dans `css/style.css` masque la moitié supérieure du `0` → neutraliser ce pseudo-élément dans `css/light.css` pour afficher `01.`, `02.`, etc. proprement.
- [ ] **Préloader trop long (`js/scripts.js` — `firstLoad()`)** : l'animation enchaînée dure ~3,1s (`0.9s + 1.0s + 1.2s`) sur écran blanc avant d'afficher la page → raccourcir fortement (ou masquer dès le `DOMContentLoaded`).
- [ ] **Logo WhatsApp (`images/social/whatsapp.jpeg`)** : remplacer par une icône sans fond damier ni filigrane dès qu'un PNG/JPEG propre est fourni.
