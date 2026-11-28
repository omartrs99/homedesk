<?php
/**
 * Contenu de la page « entreprise » (design product-page/offre-entreprise.html).
 * Inclus par templates/convert/page.php : $hd_cv = URL de assets/convert/.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<section class="b2b-hero pg-first">
  <div class="wrap b2b-hero__g">
    <div class="b2b-hero__txt">
      <span class="eyebrow">Offre entreprise</span>
      <h1 class="h1">Vos équipes travaillent <span class="hand">assis ou debout.</span> Sur les bureaux que vous avez déjà.</h1>
      <p class="lead">HomeDesk se pose sur chaque bureau, sans travaux et sans remplacer le mobilier. Dites-nous combien de postes équiper : nous vous envoyons un devis personnalisé.</p>
      <ul class="ticks b2b-ticks">
        <li>Sans outil, sans moteur, sans prise électrique</li>
        <li>Passage assis ↔ debout en 5 secondes</li>
        <li>Livraison gratuite partout en Tunisie</li>
      </ul>
      <div class="story-btns">
        <a class="btn btn--xl" href="#devis" data-cta="b2b-hero">Demander un devis <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <a class="btn btn--ghost btn--xl" href="https://wa.me/21656923420" target="_blank" rel="noopener">En parler sur WhatsApp</a>
      </div>
    </div>
    <figure class="b2b-hero__fig">
      <img src="<?php echo esc_url( $hd_cv . 'assets/img/client-4.webp' ); ?>" alt="Une salariée debout, casque sur les oreilles, travaille sur son portable posé sur HomeDesk dans un open space" width="480" height="853" fetchpriority="high">
      <figcaption class="b2b-hero__tag"><b>★ 4,9/5</b>+200 professionnels équipés</figcaption>
    </figure>
  </div>
</section>

<section class="pg-sec" aria-label="Pourquoi HomeDesk au bureau">
  <div class="wrap">
    <ul class="keys keys--4">
      <li><span aria-hidden="true">🗄️</span><b>Gardez vos bureaux</b>HomeDesk se pose dessus. Rien à jeter, rien à racheter.</li>
      <li><span aria-hidden="true">🔧</span><b>Prêt en quelques minutes</b>Montage sans outil. Pas de moteur, rien à brancher, rien qui tombe en panne.</li>
      <li><span aria-hidden="true">🎒</span><b>Il suit vos équipes</b>Démontable, il se range dans son sac : pratique pour le flex office et le télétravail.</li>
      <li><span aria-hidden="true">📏</span><b>2 tailles</b>Medium jusqu'à 1,87 m, Large au-delà. Écran PC jusqu'à 17 pouces.</li>
    </ul>
  </div>
</section>

<section class="pg-sec b2b-gal" aria-labelledby="b2b-photos-t">
  <div class="wrap">
    <h2 class="h2" id="b2b-photos-t">Déjà sur les bureaux de <span class="hand">+200 professionnels</span></h2>
    <p class="pg-intro">Open space, bureau partagé ou poste individuel : HomeDesk s'installe là où vos équipes travaillent déjà.</p>
    <div class="b2b-photos">
      <figure><img src="<?php echo esc_url( $hd_cv . 'assets/img/client-8.webp' ); ?>" alt="Un salarié debout devant son portable posé sur HomeDesk, dans un open space" width="480" height="853" loading="lazy"><figcaption>En open space</figcaption></figure>
      <figure><img src="<?php echo esc_url( $hd_cv . 'assets/img/client-2.webp' ); ?>" alt="Une femme travaille debout sur HomeDesk dans un bureau lumineux" width="480" height="853" loading="lazy"><figcaption>Debout pendant un appel</figcaption></figure>
      <figure><img src="<?php echo esc_url( $hd_cv . 'assets/img/client-5.webp' ); ?>" alt="Une femme souriante travaille debout sur HomeDesk au bureau" width="480" height="853" loading="lazy"><figcaption>Sur le bureau existant</figcaption></figure>
      <figure><img src="<?php echo esc_url( $hd_cv . 'assets/img/client-7.webp' ); ?>" alt="Une salariée travaille debout sur HomeDesk posé sur un bureau en bois" width="480" height="853" loading="lazy"><figcaption>Assis le matin, debout l'après-midi</figcaption></figure>
    </div>
  </div>
</section>

<section class="pg-sec b2b-devis" id="devis">
  <div class="wrap pg-grid">
    <div class="cform-card">
      <h2 class="cform-card__title">Demandez votre devis</h2>
      <p class="cform-card__sub">Quelques informations suffisent. Nous revenons vers vous avec une <strong>proposition adaptée</strong> à votre entreprise.</p>
      <?php echo homedesk_cv_devis_form(); // phpcs:ignore -- formulaire Contact Form 7 « Demande de devis entreprise » ?>
    </div>
    <div>
      <h2 class="h2">Questions fréquentes</h2>
      <div class="faq">
      <details><summary>Peut-on l'essayer avant d'équiper toute l'équipe ?<i aria-hidden="true"></i></summary><div class="faq__body"><p>Oui. Commandez un premier HomeDesk : vous payez à la livraison et vous avez 3 jours pour l'essayer. <a href="<?php echo esc_url( homedesk_cv_link( 'accueil', '#commander' ) ); ?>">Commander un HomeDesk</a>.</p></div></details>
      <details><summary>Quelle taille pour mes équipes ?<i aria-hidden="true"></i></summary><div class="faq__body"><p>Medium pour les personnes jusqu'à 1,87 m, Large au-delà. Vous pouvez mélanger les deux tailles dans un même devis.</p></div></details>
      <details><summary>Faut-il changer nos bureaux ?<i aria-hidden="true"></i></summary><div class="faq__body"><p>Non. HomeDesk se pose sur un bureau existant et accueille un PC portable jusqu'à 17 pouces, le clavier et la souris.</p></div></details>
      <details><summary>Le montage demande-t-il un technicien ?<i aria-hidden="true"></i></summary><div class="faq__body"><p>Non. Il se monte sans outil, en quelques minutes. Pas de moteur, rien à brancher.</p></div></details>
      </div>
    </div>
  </div>
</section>

<section class="sec sec--night fin">
  <div class="wrap">
    <h2 class="h2">Commencez par <span class="hand">un poste</span></h2>
    <p class="lead">Testez HomeDesk au bureau avant d'équiper toute l'équipe. Vous payez à la livraison, et vous avez 3 jours pour l'essayer.</p>
    <div class="cta-row">
      <div class="story-btns" style="justify-content:center"><a class="btn btn--light btn--xl" href="#devis">Demander un devis <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a><a class="btn btn--ghost-light btn--xl" href="<?php echo esc_url( homedesk_cv_link( 'accueil', '#commander' ) ); ?>">Commander un HomeDesk</a></div>
      <ul class="badges"><li>↩️ 3 jours d'essai</li><li>💳 Paiement à la livraison</li><li>🚚 Livraison gratuite</li></ul>
    </div>
  </div>
</section>
