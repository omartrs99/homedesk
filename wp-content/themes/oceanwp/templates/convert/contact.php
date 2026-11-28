<?php
/**
 * Contenu de la page « contact » (design product-page/contact.html).
 * Inclus par templates/convert/page.php : $hd_cv = URL de assets/convert/.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<section class="pg-hero pg-first">
  <div class="wrap">
    <span class="eyebrow">Une question ? Nous sommes là</span>
    <h1 class="h1">Contactez <span class="hand">HomeDesk</span></h1>
    <p class="lead">Une question sur le produit, votre commande, un retour ou un projet pour votre entreprise : écrivez-nous, notre équipe vous répond.</p>
  </div>
</section>

<section class="pg-sec pg-keys" aria-label="Comment nous joindre">
  <div class="wrap">
    <ul class="keys keys--4">
      <li><span aria-hidden="true">💬</span><b>Par WhatsApp</b>La réponse la plus rapide. <a href="https://wa.me/21656923420" target="_blank" rel="noopener">+216 56 923 420</a></li>
      <li><span aria-hidden="true">✉️</span><b>Par e-mail</b><a href="mailto:contact@homedesk.tn">contact@homedesk.tn</a></li>
      <li><span aria-hidden="true">🏢</span><b>Offre entreprise</b>Un devis personnalisé pour équiper vos équipes. <a href="<?php echo esc_url( homedesk_cv_link( 'entreprise', '' ) ); ?>">Découvrir l'offre</a></li>
      <li><span aria-hidden="true">↩️</span><b>Retour ou remboursement</b>3 jours pour essayer après la réception. <a href="<?php echo esc_url( homedesk_cv_link( 'retours', '' ) ); ?>">Voir les conditions</a></li>
    </ul>
  </div>
</section>

<section class="pg-sec" id="formulaire">
  <div class="wrap pg-grid">
    <div class="cform-card">
      <h2 class="cform-card__title">Écrivez-nous</h2>
      <p class="cform-card__sub">Pour équiper une équipe, demandez plutôt un devis sur la page <a href="<?php echo esc_url( homedesk_cv_link( 'entreprise', '#devis' ) ); ?>"><strong>Offre entreprise</strong></a>.</p>
      <?php echo homedesk_cv_page_form(); // phpcs:ignore -- formulaire Contact Form 7 ?>
    </div>
    <div>
      <h2 class="h2">Avant de nous écrire</h2>
      <div class="faq">
      <details><summary>Quelle taille choisir ?<i aria-hidden="true"></i></summary><div class="faq__body"><p>Medium si vous mesurez jusqu'à 1,87 m, Large au-delà. Toutes les dimensions sont sur la <a href="<?php echo esc_url( homedesk_cv_link( 'accueil', '#commander' ) ); ?>">page HomeDesk</a>.</p></div></details>
      <details><summary>Comment se passe le paiement ?<i aria-hidden="true"></i></summary><div class="faq__body"><p>Vous payez à la livraison, après avoir vu le produit. La livraison est gratuite partout en Tunisie. <a href="<?php echo esc_url( homedesk_cv_link( 'accueil', '#commander' ) ); ?>">Commander HomeDesk</a>.</p></div></details>
      <details><summary>Comment demander un retour ?<i aria-hidden="true"></i></summary><div class="faq__body"><p>Dans les 3 jours qui suivent la réception, écrivez-nous sur <a href="https://wa.me/21656923420" target="_blank" rel="noopener">WhatsApp au +216 56 923 420</a> ou à <a href="mailto:contact@homedesk.tn">contact@homedesk.tn</a>. Les étapes et les conditions sont détaillées sur la page <a href="<?php echo esc_url( homedesk_cv_link( 'retours', '' ) ); ?>">Retours et remboursement</a>.</p></div></details>
      <details><summary>D'autres questions sur HomeDesk ?<i aria-hidden="true"></i></summary><div class="faq__body"><p>Les réponses aux questions les plus fréquentes sont sur <a href="<?php echo esc_url( homedesk_cv_link( 'accueil', '#faq' ) ); ?>">notre page d'accueil</a>. Et pour savoir d'où vient HomeDesk, lisez <a href="<?php echo esc_url( homedesk_cv_link( 'histoire', '' ) ); ?>">notre histoire</a>.</p></div></details>
      </div>
    </div>
  </div>
</section>

<section class="sec sec--night fin">
  <div class="wrap">
    <h2 class="h2">Essayez-le <span class="hand">sans risque</span></h2>
    <p class="lead">Ajoutez la position debout à votre bureau. Vous payez à la livraison, et vous avez 3 jours pour l'essayer chez vous.</p>
    <div class="cta-row">
      <div class="story-btns" style="justify-content:center"><a class="btn btn--light btn--xl" href="<?php echo esc_url( homedesk_cv_link( 'accueil', '#commander' ) ); ?>">Je commande mon HomeDesk <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div>
      <ul class="badges"><li>↩️ 3 jours d'essai</li><li>💳 Paiement à la livraison</li><li>🚚 Livraison gratuite</li></ul>
    </div>
  </div>
</section>
