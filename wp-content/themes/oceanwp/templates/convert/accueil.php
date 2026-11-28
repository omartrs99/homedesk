<?php
/**
 * Contenu de la page « accueil » (design product-page/lp-convert-c.html).
 * Inclus par templates/convert/page.php : $hd_cv = URL de assets/convert/.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<!-- HERO — promesse + preuve + prix + garantie dans le 1er écran mobile -->
<section class="hero" id="top">
  <div class="wrap hero__g">
    <div class="hero__txt">
      <span class="eyebrow hero__eb">Pour ceux qui passent des heures sur PC</span>
      <h1 class="h1" id="hdH1">Fatigué d'être assis toute la journée ? <span class="hand">Passez debout</span> en 5 secondes.</h1>
      <p class="hero__sub" id="hdSub">HomeDesk se pose sur votre bureau et vous passez debout pour soulager votre dos.</p>
      <div class="hero__row">
        <div class="hero__vid" id="heroVid" style="background-image:url(<?php echo esc_url( $hd_cv . 'assets/video/farah-poster.webp' ); ?>)">
          <video src="<?php echo esc_url( $hd_cv . 'assets/video/farah-hero-loop.mp4' ); ?>" poster="<?php echo esc_url( $hd_cv . 'assets/video/farah-poster.webp' ); ?>" muted loop playsinline autoplay preload="auto" width="540" height="960" aria-label="Farah passe de la position assise à debout avec HomeDesk"></video>
          <button class="hero__play" type="button" data-full="<?php echo esc_url( $hd_cv . 'assets/video/farah-full-doux.mp4' ); ?>"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 4.5v15l12-7.5z"/></svg>Voir la vidéo avec le son</button>
        </div>
        <ul class="checks">
          <li>Assis ↔ debout en 5 secondes</li>
          <li>Se pose sur votre bureau actuel</li>
          <li>Montage & démontage faciles</li>
          <li>Se range dans son sac</li>
        </ul>
      </div>
      <div class="hero__cta">
        <a class="btn btn--xl" href="#commander" data-cta="hero">Je commande mon HomeDesk <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <div class="guar"><i class="guar__3" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.8 4.5 5.6v5.6c0 4.7 3.1 8.6 7.5 10 4.4-1.4 7.5-5.3 7.5-10V5.6z"/><path d="m8.6 12.2 2.4 2.4 4.6-4.9"/></svg></i><span>Vous n'avez rien à perdre ! <b>Essayez le pendant 3 jours.</b> Si vous n'êtes pas satisfait, nous vous remboursons.</span></div>
        <p class="hero__price">À partir de <b>169 DT</b> · Paiement à la livraison    </p>
      </div>
    </div>
  </div>
</section>

<!-- MINI MUR D'AVIS (version C) — fond teal-night, photos + avis sur une même ligne (desktop) -->
<section class="wall-night" aria-labelledby="t-wall">
  <div class="wrap">
    <div class="wall-night__hd">
      <h2 class="h2" id="t-wall">Ils travaillent déjà <span class="hand">assis et debout</span></h2>
    </div>
    <div class="wall-night__g">
      <ul class="ugc" aria-label="Photos de clients">
        <li><img src="<?php echo esc_url( $hd_cv . 'assets/img/client-10.webp' ); ?>" alt="Cliente avec son HomeDesk" width="480" height="853" loading="lazy"></li>
        <li><img src="<?php echo esc_url( $hd_cv . 'assets/img/client-2.webp' ); ?>" alt="Cliente travaillant debout" width="480" height="853" loading="lazy"></li>
        <li><img src="<?php echo esc_url( $hd_cv . 'assets/img/client-4.webp' ); ?>" alt="Cliente au bureau avec HomeDesk" width="480" height="853" loading="lazy"></li>
        <li><img src="<?php echo esc_url( $hd_cv . 'assets/img/client-5.webp' ); ?>" alt="Cliente souriante devant HomeDesk" width="480" height="853" loading="lazy"></li>
        <li><img src="<?php echo esc_url( $hd_cv . 'assets/img/client-7.webp' ); ?>" alt="Cliente travaillant avec HomeDesk" width="480" height="853" loading="lazy"></li>
        <li><img src="<?php echo esc_url( $hd_cv . 'assets/img/client-8.webp' ); ?>" alt="Client debout avec HomeDesk" width="480" height="853" loading="lazy"></li>
      </ul>
      <!-- Avis réel (commentaire client publié) -->
      <figure class="quote" data-temoignage="reel">
        <img src="<?php echo esc_url( $hd_cv . 'assets/img/avis-soulayma.webp' ); ?>" alt="Le HomeDesk de Soulayma sur son bureau" width="571" height="826" loading="lazy">
        <div>
          <span class="quote__tag">Avis client vérifié</span>
          <blockquote>« Très satisfaite »</blockquote>
          <figcaption><span class="stars" aria-label="5 sur 5">★★★★★</span> <b>Soulayma B.</b> · cliente HomeDesk</figcaption>
        </div>
      </figure>
    </div>
  </div>
</section>

<!-- OFFRE + VERSIONS + FORMULAIRE COD (version C : image des 2 tailles, porte-clés offert dans les 2 versions) -->
<section class="sec ord" id="commander" aria-labelledby="t-ord">
  <div class="wrap">
    <div class="head head--c">
      <span class="eyebrow">Commande en 1 minute</span>
      <h2 class="h2" id="t-ord">Commandez maintenant, <span class="hand">Vous avez 3 jours pour l'essayer chez vous</span></h2>
      <p class="lead">Pour soulager votre dos, commencez par changer de position, pas votre bureau ou votre chaise.</p>
    </div>
    <div class="ord__g">
      <!-- Pile de valeur (Hormozi) : ce que vous recevez + ancrage prix -->
      <aside class="stack" aria-label="Ce que vous recevez">
        <div class="stack__hd">
          <img src="<?php echo esc_url( $hd_cv . 'shared/img/support-34.webp' ); ?>" alt="Support HomeDesk blanc avec ses deux étagères" width="640" height="815" loading="lazy">
          <div><b>Tout ce que vous recevez</b><small id="stackSub">Version avec sac · la plus choisie</small></div>
        </div>
        <ul id="stackList">
          <li><span>Support HomeDesk <span data-size-name>Medium</span></span><em>inclus</em></li>
          <li data-bag-only><span>Sac de transport</span><em><s>85 DT</s> offert</em></li>
          <li><span>Porte-clés HomeDesk</span><em>offert</em></li>
          <li><span>Livraison partout en Tunisie</span><em>gratuite</em></li>
          <li><span>3 jours pour essayer</span><em>inclus</em></li>
        </ul>
        <div class="stack__anchor">
          <div>Un bureau électrique<b>dès 1 200 DT</b></div>
          <div>HomeDesk<b>à partir de 169 DT</b></div>
        </div>
        <figure class="stack__sizes">
          <img src="<?php echo esc_url( $hd_cv . 'assets/img/tailles-comparatif.webp' ); ?>" alt="HomeDesk Large (plus de 1,87 m : base 45 cm, étagères 40 × 27 cm et 54 × 27 cm) et Medium (jusqu'à 1,87 m : base 36 cm, étagères 40 × 27 cm et 54 × 22 cm)" width="700" height="700" loading="lazy">
          <figcaption><b>Medium</b> jusqu'à 1,87 m · H 55 cm · 5 kg<br><b>Large</b> plus de 1,87 m · H 68 cm · 7 kg</figcaption>
        </figure>
        <div class="stack__pics stack__pics--c" aria-hidden="true">
          <img src="<?php echo esc_url( $hd_cv . 'assets/img/sac-4.webp' ); ?>" alt="" width="600" height="600" loading="lazy">
          <img src="<?php echo esc_url( $hd_cv . 'assets/img/sac-1.webp' ); ?>" alt="" width="600" height="600" loading="lazy">
        </div>
      </aside>

      <div class="cod cod--opc" id="cod">
        <?php echo homedesk_cv_order_form(); // phpcs:ignore -- formulaire du plugin ?>
      </div>
    </div>
  </div>
</section>

<!-- COMPARAISON : bureau assis-debout électrique vs HomeDesk (prix relevés en Tunisie, sans marque) -->
<section class="sec" id="comparaison" aria-labelledby="t-vs">
  <div class="wrap">
    <div class="head head--c">
      <span class="eyebrow">Le bon calcul</span>
      <h2 class="h2" id="t-vs">Le même résultat qu'un bureau électrique. <span class="hand">7 fois moins cher.</span></h2>
      <p class="lead">Travailler debout ne veut pas dire acheter un nouveau bureau.</p>
    </div>
    <div class="vs">
      <article class="vs__c vs__c--el">
        <!-- Photo fournie par HomeDesk (assets/img/standing-desk-2.webp, banque d'images libre), version 800 px -->
        <div class="vs__img"><img src="<?php echo esc_url( $hd_cv . 'assets/img/standing-desk-2-800.webp' ); ?>" alt="Bureau assis-debout électrique classique" width="800" height="800" loading="lazy"><span class="vs__tag">Bureau électrique</span></div>
        <p class="vs__price">De<b>1 200 à 2 500 DT</b></p>
        <ul>
          <li>Il faut remplacer votre bureau</li>
          <li>Montage lourd + prise électrique</li>
          <li>Il reste à la même place</li>
          <li>Prend la place d'un bureau entier</li>
        </ul>
      </article>
      <article class="vs__c vs__c--hd">
        <div class="vs__img"><img src="<?php echo esc_url( $hd_cv . 'assets/img/hero-homme-pc.webp' ); ?>" alt="Un homme travaille debout, son PC posé sur HomeDesk" width="1100" height="1100" loading="lazy"><span class="vs__tag">HomeDesk</span></div>
        <p class="vs__price">À partir de<b>169 DT</b></p>
        <ul>
          <li>Vous gardez votre bureau</li>
          <li>Se pose sur votre bureau</li>
          <li>Se range dans son sac</li>
          <li>Montage facile et rapide</li>
        </ul>
      </article>
    </div>
    <div class="cta-row">
      <a class="btn btn--xl" href="#commander" data-cta="comparaison">Je passe debout pour 169 DT</a>
      <ul class="badges"><li>↩️ 3 jours d'essai</li><li>💳 Paiement à la livraison</li><li>🚚 Livraison gratuite</li></ul>
    </div>
  </div>
</section>

<!-- ASSIS / DEBOUT (version C : toggle qui pulse + CTA) — PC : 3D interactive (iframe convert/toggle-3d.html, chargée en différé) ; mobile : boucle animée -->
<section class="sec sec--cream modes--c" id="modes" aria-labelledby="t-modes">
  <div class="wrap modes__g">
    <div class="modes__txt">
      <span class="eyebrow">Deux positions</span>
      <h2 class="h2" id="t-modes">Assis, puis debout. <span class="hand"> En 5 secondes</span></h2>
      <p class="lead">Un geste suffit : vous montez les étagères, et vous voilà debout. Pas de moteur, pas de bouton.</p>
      <div class="toggle toggle--pulse" role="radiogroup" aria-label="Position" data-active="debout">
        <button type="button" role="radio" aria-checked="false" data-mode="assis">Assis</button>
        <button type="button" role="radio" aria-checked="true" data-mode="debout">Debout</button>
        <i aria-hidden="true"></i>
      </div>
      <p class="mode-desc" data-mode-desc>Deux étagères : le PC en haut, le clavier et la souris juste en dessous.</p>
      <div class="cta-row cta-row--start modes__cta">
        <a class="btn btn--xl" href="#commander" data-cta="modes">Je passe debout dès 169 DT <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <ul class="badges"><li>↩️ 3 jours d'essai</li><li>💳 Paiement à la livraison</li><li>🚚 Livraison gratuite</li></ul>
      </div>
    </div>
    <div class="modes__media" id="modesMedia" data-3d="<?php echo esc_url( $hd_cv . 'convert/toggle-3d.html' ); ?>">
      <video src="<?php echo esc_url( $hd_cv . 'assets/video/toggle-loop.mp4' ); ?>" poster="<?php echo esc_url( $hd_cv . 'assets/img/toggle-poster.webp' ); ?>" muted loop playsinline preload="none" width="480" height="480" aria-label="Animation : HomeDesk passe de la position debout à assise, puis revient debout"></video>
    </div>
  </div>
</section>

<!-- GARANTIE 3 JOURS + AVANT / APRÈS (version C : une seule section) -->
<section class="sec" id="garantie" aria-labelledby="t-gar">
  <div class="wrap gba">
    <div class="bab" id="bab">
      <img src="<?php echo esc_url( $hd_cv . 'assets/img/apres-mobile.webp' ); ?>" alt="Après : travail en alternant assis et debout avec HomeDesk" width="800" height="800" loading="lazy">
      <img class="bab__a" src="<?php echo esc_url( $hd_cv . 'assets/img/avant-mobile.webp' ); ?>" alt="Avant : travail assis toute la journée" width="800" height="800" loading="lazy">
      <span class="bab__l bab__l--a">AVANT</span><span class="bab__l bab__l--b">AVEC HOMEDESK</span>
      <div class="bab__h" aria-hidden="true"></div>
      <input type="range" min="0" max="100" value="50" aria-label="Comparer avant et après HomeDesk">
    </div>
    <div class="gba__txt">
      <div class="gba__top">
        <div class="gar__badge gba__badge gba__badge--ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.8 4.5 5.6v5.6c0 4.7 3.1 8.6 7.5 10 4.4-1.4 7.5-5.3 7.5-10V5.6z"/><path d="m8.6 12.2 2.4 2.4 4.6-4.9"/></svg></div>
        <h2 class="h2" id="t-gar">Testez-le 3 jours, <span class="hand">Ensuite, vous décidez.</span></h2>
      </div>
      <p class="lead">Installez-le sur votre bureau et comparez votre journée, avant et après. Il ne vous plaît pas ? Vous le retournez et vous êtes remboursé.</p>
      <div class="ba__cols">
        <div class="ba__c ba__c--a"><h3>Avant</h3><ul><li>Assis 8 heures d'affilée</li><li>L'écran trop bas</li><li>Fatigué en fin de journée</li></ul></div>
        <div class="ba__c ba__c--b"><h3>Avec HomeDesk</h3><ul><li>Vous alternez assis et debout</li><li>L'écran à hauteur des yeux</li><li>Vous bougez plus</li></ul></div>
      </div>
      <details class="gba__cond">
        <summary>Voir les conditions de remboursement</summary>
        <p>Retournez le produit complet, dans son état d'origine : sans cassure. Après vérification, vous êtes remboursé intégralement sous 7 jours ouvrables.</p>
      </details>
      <div class="cta-row cta-row--start">
        <a class="btn btn--xl" href="#commander" data-cta="garantie">J'essaie HomeDesk 3 jours</a>
        <ul class="badges"><li>↩️ 3 jours d'essai</li><li>💳 Paiement à la livraison</li><li>🚚 Livraison gratuite</li></ul>
      </div>
    </div>
  </div>
</section>

<!-- FAQ (details/summary : fonctionne sans JS) -->
<section class="sec sec--cream" id="faq" aria-labelledby="t-faq">
  <div class="wrap">
    <div class="head head--c">
      <span class="eyebrow">Questions fréquentes</span>
      <h2 class="h2" id="t-faq">Tout savoir <span class="hand">avant de commander</span></h2>
    </div>
    <div class="faq">
      <details open><summary>Quelle taille choisir ?<i aria-hidden="true"></i></summary><div class="faq__body"><p>Recommandation : Medium si vous mesurez jusqu'à 1,87 m, Large au-delà. </br> Version Large ajoute aussi une petite étagère pour le téléphone ou la tablette.</p></div></details>
      <!--<details><summary>Et si ça ne me plaît pas ?<i aria-hidden="true"></i></summary><div class="faq__body"><p>Vous avez 3 jours pour l'essayer chez vous. Il ne vous plaît pas ? Retournez-le complet, dans son état d'origine (sans cassure). </br> Après vérification, vous êtes remboursé intégralement sous 7 jours ouvrables.</p></div></details>-->
      <details><summary>Comment suis-je remboursé ?<i aria-hidden="true"></i></summary><div class="faq__body"><p>Demandez votre retour dans les 3 jours sur <a href="https://wa.me/21656923420" target="_blank" rel="noopener">WhatsApp</a> ou par e-mail. Vous choisissez comment recevoir votre argent : virement bancaire, Wafacash ou izi. </br> Vous récupérez la totalité du montant payé. <a href="<?php echo esc_url( homedesk_cv_link( 'retours' ) ); ?>">Voir les conditions de retour</a>.</p></div></details>
      <!-- <details><summary>Comment je paie ?<i aria-hidden="true"></i></summary><div class="faq__body"><p>À la livraison, en espèces. Rien à payer en ligne, pas d'acompte.</p></div></details> -->
      <!-- <details><summary>Pourquoi pas un bureau électrique ?<i aria-hidden="true"></i></summary><div class="faq__body"><p>Un bureau assis-debout électrique coûte de 1 200 à 2 500 DT, remplace votre bureau et reste à la même place. HomeDesk se pose sur votre bureau actuel, sans moteur ni prise, se range dans son sac, et coûte à partir de 169 DT.</p></div></details> -->
      <details><summary>Est-ce solide ? Est-ce compliqué à monter ?<i aria-hidden="true"></i></summary><div class="faq__body"><p>Il est solide : panneau de 18 mm découpé à la machine. Et il se monte sans outil, en quelques minutes.</p></div></details>
      <!-- <details><summary>Avec ou sans sac, quelle différence ?<i aria-hidden="true"></i></summary><div class="faq__body"><p>Le support est le même. La version avec sac ajoute le sac de transport : Medium 199 DT (169 DT sans sac), Large 209 DT (179 DT sans sac). Le porte-clés HomeDesk est offert dans les deux versions.</p></div></details> -->
      <details><summary>Est-ce que ça aide si j'ai mal au dos ?<i aria-hidden="true"></i></summary><div class="faq__body"><p>HomeDesk vous permet d'alterner entre assis et debout, ce qui aide à réduire l'inconfort lié à la position assise prolongée. </br> <b>HomeDesk n'est pas un dispositif médical :</b> en cas de douleur persistante, consultez un professionnel de santé.</p></div></details>
    </div>
  </div>
</section>

<!-- CTA FINAL -->
<section class="sec sec--night fin" aria-labelledby="t-fin">
  <div class="wrap">
    <span class="eyebrow">Votre prochaine journée de travail</span>
    <h2 class="h2" id="t-fin" style="margin-top:12px">Demain, Alternez <span class="hand">Assis & Debout.</span></h2>
    <p class="lead">À partir de 169 DT. Vous payez à la livraison, et vous avez 3 jours pour l'essayer chez vous.</p>
    <div class="cta-row">
      <a class="btn btn--light btn--xl" href="#commander" data-cta="final">Je commande mon HomeDesk</a>
      <ul class="badges"><li>↩️ 3 jours d'essai</li><li>💳 Paiement à la livraison</li><li>🚚 Livraison gratuite</li></ul>
    </div>
  </div>
</section>
