<?php
/**
 * Contenu de la page « politique » (design product-page/politique-et-confidentialite.html).
 * Inclus par templates/convert/page.php : $hd_cv = URL de assets/convert/.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<section class="pg-hero pg-first">
  <div class="wrap">
    <span class="eyebrow">Informations légales</span>
    <h1 class="h1"><?php echo homedesk_cv_title( get_the_title() ); // phpcs:ignore -- échappé ?></h1>
    <p class="pg-updated">Dernière mise à jour : <?php echo esc_html( get_the_modified_date() ); ?></p>
  </div>
</section>

<section class="pg-sec">
  <article class="wrap prose">
    <?php the_content(); ?>
  </article>
</section>

<section class="sec sec--night fin">
  <div class="wrap">
    <h2 class="h2">Une <span class="hand">question ?</span></h2>
    <p class="lead">Notre équipe vous répond. Et si vous découvrez HomeDesk, vous avez 3 jours pour l'essayer chez vous.</p>
    <div class="cta-row">
      <div class="story-btns" style="justify-content:center"><a class="btn btn--light btn--xl" href="<?php echo esc_url( homedesk_cv_link( 'contact', '' ) ); ?>">Nous contacter <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a><a class="btn btn--ghost-light btn--xl" href="<?php echo esc_url( homedesk_cv_link( 'retours', '' ) ); ?>">Retours et remboursement</a></div>
      <ul class="badges"><li>↩️ 3 jours d'essai</li><li>💳 Paiement à la livraison</li><li>🚚 Livraison gratuite</li></ul>
    </div>
  </div>
</section>
