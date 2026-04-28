<?php
/**
 * Template Name: Contact
 * Template Post Type: page
 *
 * Page de contact : formulaire (Nom, Email, Message) + carte OpenStreetMap.
 */
get_header();

$statut = isset( $_GET['contact'] ) ? sanitize_text_field( $_GET['contact'] ) : '';
?>

<main class="ls-contact-page">

    <!-- En-tête -->
    <div class="ls-archive__hero">
        <div class="ls-archive__hero-inner">
            <h1 class="ls-archive__title">Contactez-nous</h1>
            <p class="ls-archive__desc">Une question ? Nous vous répondons dans les plus brefs délais.</p>
        </div>
    </div>

    <div class="ls-contact__container">
        <div class="ls-contact__grid">

            <!-- ── Formulaire ─────────────────────────────────────── -->
            <div class="ls-contact__form-wrap">
                <h2 class="ls-contact__section-title">Envoyer un message</h2>

                <!-- Messages de retour -->
                <?php if ( $statut === 'succes' ) : ?>
                    <div class="ls-contact-msg ls-contact-msg--succes" role="alert">
                        ✓ Votre message a bien été envoyé. Nous vous répondrons rapidement.
                    </div>
                <?php elseif ( $statut === 'erreur-envoi' ) : ?>
                    <div class="ls-contact-msg ls-contact-msg--erreur" role="alert">
                        Une erreur est survenue lors de l'envoi. Veuillez réessayer.
                    </div>
                <?php elseif ( $statut === 'erreur' ) : ?>
                    <div class="ls-contact-msg ls-contact-msg--erreur" role="alert">
                        Veuillez remplir tous les champs correctement.
                    </div>
                <?php endif; ?>

                <form class="ls-contact-form" method="post" action="" novalidate>
                    <?php wp_nonce_field( 'learnsphere_contact_action', 'learnsphere_contact_nonce' ); ?>

                    <!-- Honeypot anti-spam : champ invisible pour les humains, rempli par les bots -->
                    <div class="ls-hp" aria-hidden="true">
                        <label for="ls-website">Ne pas remplir</label>
                        <input type="text" id="ls-website" name="ls_website" value="" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="ls-contact-form__field">
                        <label for="contact-nom">Nom <span aria-hidden="true">*</span></label>
                        <input
                            type="text"
                            id="contact-nom"
                            name="contact_nom"
                            placeholder="Votre nom"
                            required
                            autocomplete="name"
                        >
                    </div>

                    <div class="ls-contact-form__field">
                        <label for="contact-email">Adresse email <span aria-hidden="true">*</span></label>
                        <input
                            type="email"
                            id="contact-email"
                            name="contact_email"
                            placeholder="votre@email.com"
                            required
                            autocomplete="email"
                        >
                    </div>

                    <div class="ls-contact-form__field">
                        <label for="contact-message">Message <span aria-hidden="true">*</span></label>
                        <textarea
                            id="contact-message"
                            name="contact_message"
                            rows="6"
                            placeholder="Votre message…"
                            required
                        ></textarea>
                    </div>

                    <button type="submit" class="ls-contact-form__submit">
                        Envoyer le message
                    </button>
                </form>
            </div>

            <!-- ── Carte + infos ──────────────────────────────────── -->
            <div class="ls-contact__info-wrap">
                <h2 class="ls-contact__section-title">Nous trouver</h2>

                <!-- Carte OpenStreetMap via Leaflet.js -->
                <div id="ls-contact-map" class="ls-contact__map" aria-label="Carte de localisation LearnSphere"></div>

                <!-- Informations pratiques -->
                <ul class="ls-contact__infos">
                    <li>
                        <span class="ls-contact__info-icon">📍</span>
                        <span>1 Rue d'Alsace, 92300 Levallois-Perret, France</span>
                    </li>
                    <li>
                        <span class="ls-contact__info-icon">✉️</span>
                        <span><?php echo esc_html( get_option( 'admin_email' ) ); ?></span>
                    </li>
                    <li>
                        <span class="ls-contact__info-icon">🕒</span>
                        <span>Lundi – Vendredi, 9h – 18h</span>
                    </li>
                </ul>
            </div>

        </div><!-- /.ls-contact__grid -->
    </div><!-- /.ls-contact__container -->

</main>

<?php get_footer(); ?>
