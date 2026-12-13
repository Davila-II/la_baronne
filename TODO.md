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
- [ ] Supprimer les `Lorem ipsum` et faux profils d'équipe (`David Gray`, `Alica Limishko`, `Olivia Edminton`, `Kevin Brunt`, numéro `03.` dupliqué) dans `views/home.php` et `views/service.php`.
- [ ] Supprimer les réalisations factices (`Theatre de Stoep`, `Architecture`, `Interior`, `portfolio-single.html`) dans `views/conseils.php`, `views/urbanisme.php`, `views/topographie.php`, `views/bornage.php`, `views/prestation.php` et les remplacer par des liens/projets réels.
- [ ] Corriger les coquilles visibles (`Présentaion` → `Présentation`, `Conatctez-Nous` → `Contactez-nous`).

## 3. Visibilité réseaux sociaux, accès rapide contacts & RCCM
- [ ] Remplacer les mentions textuelles `Fb`, `In`, `Wa` dans `views/footer.php` par de vrais logos/icônes cliquables (Facebook, Instagram, LinkedIn, WhatsApp).
- [ ] Ajouter un accès rapide aux coordonnées et au contact WhatsApp (`views/header.php` / `views/footer.php` / `views/contact.php`) orientant vers le bon interlocuteur.
- [ ] Ajouter le champ **numéro RCCM** et mentions légales d'immatriculation dans `site_settings` / `views/admin.php` et l'afficher dans `views/footer.php` (valeur exacte à renseigner par le client).

## 4. FAQ & Fiche détaillée des biens / terrains
- [ ] Créer une page/section **Foire aux questions (FAQ)** (`views/faq.php` + route `faq` dans `index.php` + lien menu) couvrant : visite d'un terrain, documents à vérifier, étapes d'une acquisition, bornage et modalités de contact.
- [ ] Enrichir la fiche détaillée des biens (`views/projetdetail.php` + `views/admin.php`) : référence du bien, localisation, superficie, prix & modalités de négociation, informations foncières vérifiées, et contact direct du responsable.

## 5. Compteurs, Services & Version anglaise
- [ ] Masquer ou remplacer les compteurs non vérifiés (`25`, `145`, `357`, `1825` démarrant à `0`) dans `views/about.php`.
- [ ] Détailler les prestations, étapes principales et contact du service compétent sur les pages services (`urbanisme.php`, `topographie.php`, `bornage.php`, `prestation.php`).
- [ ] Harmoniser et compléter `langs/fr.php` et `langs/en.php` (notamment pour Conseils Immobiliers, FAQ, et labels des biens).

## 6. À valider / fournir par le client
- [ ] Confirmer la dénomination juridique officielle (**SCI** vs **SARL**) avant uniformisation globale.
- [ ] Fournir le numéro **RCCM** officiel et les coordonnées exactes des responsables par service.
- [ ] Fournir les photographies réelles et fiches complètes des réalisations (nature, localisation, état d'avancement) et les chiffres exacts pour les statistiques.
- [ ] Préciser le besoin : *"Au niveau de la documentation : classer certains titres par ordre topographique"*.
