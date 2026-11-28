<?php

// 1. En-têtes de sécurité
header_remove("X-Powered-By"); // ne pas afficher la version de PHP
header("Content-Security-Policy: default-src 'self'; script-src 'none'; style-src 'self' https://fonts.googleapis.com; font-src https://fonts.gstatic.com; img-src 'self'; object-src 'none'; base-uri 'none'; form-action 'none'; frame-ancestors 'self'");
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: SAMEORIGIN");
header("Referrer-Policy: strict-origin-when-cross-origin");
header("Permissions-Policy: camera=(), microphone=(), geolocation=()");
// HSTS uniquement quand le site est servi en HTTPS
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    header("Strict-Transport-Security: max-age=31536000");
}

// 2. Numéro de téléphone du guide
$telephone = "212673243682";

// 3. Message WhatsApp
$message = urlencode(
    "Bonjour Abdellah, je souhaite avoir plus d'informations."
);

// 4. Création du lien WhatsApp
$whatsapp = "https://wa.me/" . $telephone . "?text=" . $message;

// 5. Protection du lien avant affichage HTML
$whatsappHtml = htmlspecialchars(
    $whatsapp,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Abdellah | Guide de randonnée au Maroc</title>

    <meta name="description"
    content="Découvrez le Moyen Atlas et les paysages du Maroc avec Abdellah, votre guide de randonnée.">

    <link rel="stylesheet" href="style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&amp;family=DM+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
</head>

<body>

<!-- NAVIGATION -->

<header>
    <a href="#accueil" class="logo">
        <span class="logo-icon">A↟</span>
        <span>
            <strong>ABDELLAH</strong>
            <small>GUIDE & NATURE</small>
        </span>
    </a>

    <nav>
        <a href="#experience">Présentation</a>
        <a href="#destinations">Destinations</a>
        <a href="#galerie">Galerie</a>
        <a href="#contact">Contact</a>
    </nav>

    <a href="<?= $whatsappHtml ?>" class="nav-button" target="_blank" rel="noopener noreferrer">
        Contactez-moi ↗
    </a>
</header>


<!-- ACCUEIL -->

<section class="hero" id="accueil">

    <div class="hero-overlay"></div>

    <div class="hero-content">

        <span class="eyebrow">MAROC · RANDONNÉE · NATURE</span>

        <h1>
            Le Maroc se vit
            <em>à chaque pas.</em>
        </h1>

        <p>
            Découvrez les merveilles du Moyen Atlas,
            les cascades et les paysages du Maroc
            avec Abdellah.
        </p>

        <div class="hero-buttons">

            <a href="<?= $whatsappHtml ?>" class="button-primary" target="_blank" rel="noopener noreferrer">
                Organiser une randonnée ↗
            </a>

            <a href="#galerie" class="button-secondary">
                Découvrir les photos ↓
            </a>

        </div>

    </div>

    <div class="hero-bottom">
        UNE AVENTURE AUTHENTIQUE AU CŒUR DU MAROC
    </div>

</section>


<!-- PRESENTATION -->

<section class="experience section" id="experience">

    <span class="section-label">01 — QUI SUIS-JE ?</span>

    <div class="experience-grid">

        <div>
            <h2>
                Plus qu'une randonnée,
                <em>une rencontre avec la nature.</em>
            </h2>
        </div>

        <div class="description">

            <p>
                Je suis Abdellah, guide passionné par la nature,
                les montagnes et les grands espaces.
            </p>

            <p>
                Je vous accompagne dans la découverte du
                Moyen Atlas et d'autres magnifiques destinations
                au Maroc.
            </p>

            <p>
                Que vous souhaitiez explorer des montagnes,
                admirer des cascades ou découvrir de nouveaux
                paysages, contactez-moi pour préparer votre aventure.
            </p>

            <a href="<?= $whatsappHtml ?>" class="text-link" target="_blank" rel="noopener noreferrer">
                Faire connaissance avec Abdellah ↗
            </a>

        </div>

    </div>

    <div class="features">

        <div>
            <strong>Montagnes</strong>
            <span>Des paysages exceptionnels</span>
        </div>

        <div>
            <strong>Nature</strong>
            <span>Lacs, forêts et cascades</span>
        </div>

        <div>
            <strong>Découverte</strong>
            <span>Des aventures à explorer</span>
        </div>

    </div>

</section>


<!-- DESTINATIONS -->

<section class="destinations section" id="destinations">

    <span class="section-label">02 — DESTINATIONS</span>

    <h2>Explorez de nouveaux horizons.</h2>

    <p class="section-description">
        Le Maroc regorge de paysages magnifiques.
        Découvrez quelques exemples des environnements
        que vous pourrez explorer.
    </p>

    <div class="destination-grid">

        <article class="destination-card">
            <img src="assets/randonnee-1.jpeg" alt="Paysage du Moyen Atlas" loading="lazy" decoding="async">

            <div class="destination-info">
                <span>01 — MONTAGNES</span>
                <h3>Le Moyen Atlas</h3>
                <p>Forêts, montagnes, lacs et panoramas.</p>
            </div>
        </article>


        <article class="destination-card">
            <img src="assets/randonnee-3.jpeg" alt="Cascade au Maroc" loading="lazy" decoding="async">

            <div class="destination-info">
                <span>02 — CASCADES</span>
                <h3>Cascades & vallées</h3>
                <p>Découvrez la beauté des paysages naturels.</p>
            </div>
        </article>


        <article class="destination-card other-card">

            <div class="other-content">
                <span>✳</span>
                <h3>D'autres destinations</h3>
                <p>
                    Vous avez une destination en tête ?
                    Contactez Abdellah pour en discuter.
                </p>

                <a href="<?= $whatsappHtml ?>" target="_blank" rel="noopener noreferrer">
                    Proposer une destination ↗
                </a>
            </div>

        </article>

    </div>

    <p class="small-note">
        Les destinations, tarifs et disponibilités sont à confirmer directement avec Abdellah.
    </p>

</section>


<!-- GALERIE -->

<section class="gallery section" id="galerie">

    <span class="section-label">03 — GALERIE PHOTOS</span>

    <h2>Quelques instants d'aventure.</h2>

    <p class="section-description">
        Découvrez quelques souvenirs de randonnées
        et de magnifiques paysages.
    </p>

    <div class="gallery-grid">

        <img src="assets/randonnee-1.jpeg" alt="Randonnée dans le Moyen Atlas" loading="lazy" decoding="async">

        <img src="assets/randonnee-2.jpeg" alt="Vue sur un lac" loading="lazy" decoding="async">

        <img src="assets/randonnee-3.jpeg" alt="Cascade" loading="lazy" decoding="async">

        <img src="assets/randonnee-4.jpeg" alt="Découverte d'une cascade" loading="lazy" decoding="async">

        <img src="assets/randonnee-5.jpeg" alt="Randonnée près de l'eau" loading="lazy" decoding="async">

        <img src="assets/randonnee-6.jpeg" alt="Paysage naturel" loading="lazy" decoding="async">

        <img src="assets/randonnee-7.jpeg" alt="Balade à cheval" loading="lazy" decoding="async">

        <img src="assets/randonnee-8.jpeg" alt="Panorama du Moyen Atlas" loading="lazy" decoding="async">

        <img src="assets/randonnee-9.jpeg" alt="Promenade en pleine nature" loading="lazy" decoding="async">

    </div>

</section>


<!-- CONTACT -->

<section class="contact section" id="contact">

    <span class="section-label">04 — CONTACT</span>

    <h2>
        Prêt pour votre prochaine
        <em>aventure ?</em>
    </h2>

    <p>
        Pour connaître les prochaines sorties, les destinations,
        les tarifs ou organiser une randonnée personnalisée,
        contactez directement Abdellah.
    </p>

    <a href="<?= $whatsappHtml ?>" class="whatsapp-button" target="_blank" rel="noopener noreferrer">

        <span>☏</span>

        Contacter Abdellah sur WhatsApp ↗

    </a>

    <div class="phone">
        Ou appelez directement :

        <a href="tel:+<?= $telephone ?>">
            +212 673-243682
        </a>
    </div>

</section>


<!-- FOOTER -->

<footer>

    <div class="footer-logo">
        ABDELLAH
        <small>GUIDE & NATURE</small>
    </div>

    <p>© <?= date("Y") ?> Abdellah — Guide au Maroc</p>

    <a href="#accueil">Retour en haut ↑</a>

</footer>


<!-- BOUTON WHATSAPP FLOTTANT -->

<a href="<?= $whatsappHtml ?>"
   class="floating-whatsapp"
   target="_blank" rel="noopener noreferrer"
   aria-label="Contacter Abdellah sur WhatsApp">

    ☏

</a>

</body>
</html>