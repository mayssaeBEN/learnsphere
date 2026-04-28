<?php
/**
 * Shortcode [contact_form] et traitement du formulaire de contact.
 * Logique centralisée dans le plugin, affichage dans le thème.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_shortcode( 'contact_form', 'learnsphere_shortcode_contact' );

// ─── Traitement POST ──────────────────────────────────────────────────────
add_action( 'init', 'learnsphere_handle_contact_form' );

function learnsphere_handle_contact_form() {
    if ( ! isset( $_POST['learnsphere_contact_nonce'] ) ) {
        return;
    }

    if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['learnsphere_contact_nonce'] ) ), 'learnsphere_contact_action' ) ) {
        wp_die( 'Requête invalide.' );
    }

    // Honeypot anti-spam
    if ( ! empty( $_POST['ls_hp_contact'] ) ) {
        wp_safe_redirect( add_query_arg( 'contact', 'succes', wp_get_referer() ) );
        exit;
    }

    $nom     = isset( $_POST['contact_nom'] )     ? sanitize_text_field( wp_unslash( $_POST['contact_nom'] ) )         : '';
    $email   = isset( $_POST['contact_email'] )   ? sanitize_email( wp_unslash( $_POST['contact_email'] ) )             : '';
    $message = isset( $_POST['contact_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['contact_message'] ) ) : '';

    if ( ! $nom || ! is_email( $email ) || ! $message ) {
        wp_safe_redirect( add_query_arg( 'contact', 'erreur', wp_get_referer() ) );
        exit;
    }

    $destinataire = get_option( 'admin_email' );
    $sujet        = sprintf( '[LearnSphere] Message de %s', $nom );
    $corps        = sprintf(
        "Nouveau message via LearnSphere.\n\nNom : %s\nEmail : %s\n\nMessage :\n%s",
        $nom, $email, $message
    );
    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        sprintf( 'Reply-To: %s <%s>', $nom, $email ),
    ];

    $envoye = wp_mail( $destinataire, $sujet, $corps, $headers );

    wp_safe_redirect( add_query_arg( 'contact', $envoye ? 'succes' : 'erreur-envoi', wp_get_referer() ) );
    exit;
}

// ─── Shortcode [contact_form] ─────────────────────────────────────────────
function learnsphere_shortcode_contact() {
    $statut = isset( $_GET['contact'] ) ? sanitize_text_field( $_GET['contact'] ) : '';

    ob_start();

    if ( $statut === 'succes' ) : ?>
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

        <!-- Honeypot anti-spam -->
        <div style="position:absolute;left:-9999px;opacity:0;height:0;overflow:hidden" aria-hidden="true">
            <input type="text" name="ls_hp_contact" value="" tabindex="-1" autocomplete="off">
        </div>

        <div class="ls-contact-form__field">
            <label for="contact-nom">Nom <span aria-hidden="true">*</span></label>
            <input type="text" id="contact-nom" name="contact_nom"
                   placeholder="Votre nom" required autocomplete="name">
        </div>

        <div class="ls-contact-form__field">
            <label for="contact-email">Adresse email <span aria-hidden="true">*</span></label>
            <input type="email" id="contact-email" name="contact_email"
                   placeholder="votre@email.com" required autocomplete="email">
        </div>

        <div class="ls-contact-form__field">
            <label for="contact-message">Message <span aria-hidden="true">*</span></label>
            <textarea id="contact-message" name="contact_message"
                      rows="6" placeholder="Votre message…" required></textarea>
        </div>

        <button type="submit" class="ls-contact-form__submit">Envoyer le message</button>
    </form>
    <?php
    return ob_get_clean();
}
