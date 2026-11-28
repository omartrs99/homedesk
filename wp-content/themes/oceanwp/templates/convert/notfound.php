<?php
/**
 * Contenu de la page 404 (même design que les pages annexes : pg-hero + cartes).
 * Inclus par templates/convert/page.php.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<section class="pg-hero pg-first pg-404">
  <div class="wrap">
    <span class="eyebrow">Erreur 404</span>
    <h1 class="h1">Cette page <span class="hand">n'existe pas.</span></h1>
    <p class="lead">Le lien est peut-être ancien, ou l'adresse contient une faute. Pas de souci : tout HomeDesk est à un clic.</p>
    <div class="story-btns" style="justify-content:center">
      <a class="btn btn--xl" href="<?php echo esc_url( home_url( '/' ) ); ?>">Retour à l'accueil <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
      <a class="btn btn--ghost btn--xl" href="<?php echo esc_url( home_url( '/#commander' ) ); ?>">Commander HomeDesk</a>
    </div>
  </div>
</section>

<section class="pg-sec" aria-label="Pages utiles">
  <div class="wrap">
    <ul class="keys keys--3">
      <li><span aria-hidden="true">📖</span><b>Notre histoire</b>Comment un mal de dos est devenu HomeDesk. <a href="<?php echo esc_url( homedesk_cv_link( 'histoire' ) ); ?>">Lire l'histoire</a></li>
      <li><span aria-hidden="true">🏢</span><b>Offre entreprise</b>Un devis personnalisé pour équiper vos équipes. <a href="<?php echo esc_url( homedesk_cv_link( 'entreprise' ) ); ?>">Découvrir l'offre</a></li>
      <li><span aria-hidden="true">💬</span><b>Une question ?</b>Notre équipe vous répond sur WhatsApp ou par e-mail. <a href="<?php echo esc_url( homedesk_cv_link( 'contact' ) ); ?>">Nous contacter</a></li>
    </ul>
  </div>
</section>
