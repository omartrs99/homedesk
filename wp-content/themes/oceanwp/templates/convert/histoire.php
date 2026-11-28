<?php
/**
 * Contenu de la page « histoire » (design product-page/notre-histoire.html).
 * Inclus par templates/convert/page.php : $hd_cv = URL de assets/convert/.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<!-- OUVERTURE -->
<section class="story-hero t-night pg-first">
  <img class="story-hero__img" src="<?php echo esc_url( $hd_cv . 'assets/img/histoire/douleur-nuit.webp' ); ?>" alt="Le fondateur de HomeDesk, tard le soir à son bureau, une main dans le bas du dos" width="927" height="1152" fetchpriority="high">
  <div class="wrap story-hero__txt">
    <span class="eyebrow">Notre histoire</span>
    <h1 class="h1">Tout a commencé par <span class="hand">un mal de dos.</span></h1>
    <p class="lead">Je suis développeur web. Voici comment une douleur, à force de revenir, a fini par devenir HomeDesk.</p>
    <a class="story-hero__go" href="#chapitre-1">Lire l'histoire <span aria-hidden="true">↓</span> <small>3 min</small></a>
  </div>
</section>

<!-- 01 · LE DÉCLIC -->
<section class="story-ch t-night" id="chapitre-1">
  <div class="wrap">
    <div class="story-g">
      <div class="story-txt rv">
        <span class="story-num">01</span>
        <h2 class="h2">Le déclic</h2>
        <p>Mon métier, c'est d'écrire du code. Des heures entières devant un écran, assis, sans vraiment bouger. Pendant longtemps, je n'y ai pas prêté attention.</p>
        <p>Puis la douleur est arrivée. D'abord en fin de journée. Ensuite dès le matin. Les lombaires, toujours au même endroit, et de plus en plus souvent.</p>
        <p>Un jour, j'ai passé une IRM. Le verdict tenait en quelques mots : <strong>un début de hernie discale.</strong></p>
      </div>
      <figure class="story-fig story-fig--irm rv">
        <img src="<?php echo esc_url( $hd_cv . 'assets/img/histoire/irm.webp' ); ?>" alt="IRM de la colonne lombaire du fondateur, avec un cercle rouge autour du début de hernie discale" width="1047" height="1200" loading="lazy">
        <figcaption>Mon IRM. Le cercle rouge, c'est là que tout a commencé.</figcaption>
      </figure>
    </div>
    <blockquote class="story-quote rv">« Mon corps me demandait de bouger. Mon bureau, lui, ne me laissait qu'une seule position. »</blockquote>
  </div>
</section>

<!-- 02 · TOUT ESSAYER -->
<section class="story-ch t-dusk" id="chapitre-2">
  <div class="wrap story-g story-g--rev">
    <div class="story-txt rv">
      <span class="story-num">02</span>
      <h2 class="h2">Tout essayer</h2>
      <p>Alors j'ai cherché. J'ai essayé de nombreux supports pour PC. J'ai travaillé dans toutes les positions possibles, même allongé sur mon lit, l'ordinateur posé sur un support pliable.</p>
      <p>Rien n'y faisait. Chaque solution réglait un détail et en créait un autre. Je ne trouvais rien qui me soulage vraiment.</p>
    </div>
    <div class="story-duo">
      <figure class="story-fig rv">
        <img src="<?php echo esc_url( $hd_cv . 'assets/img/histoire/lit.webp' ); ?>" alt="Le fondateur travaillant allongé sur son lit, l'ordinateur sur une petite table pliable" width="927" height="1152" loading="lazy">
        <figcaption>Le soir, sur le lit.</figcaption>
      </figure>
      <figure class="story-fig rv">
        <img src="<?php echo esc_url( $hd_cv . 'assets/img/histoire/support-pliable.webp' ); ?>" alt="Le fondateur penché sur son bureau, l'ordinateur sur un support pliable en aluminium" width="927" height="1152" loading="lazy">
        <figcaption>Le jour, le support pliable.</figcaption>
      </figure>
    </div>
  </div>
</section>

<!-- 03 · L'IDÉE -->
<section class="story-ch t-dawn" id="chapitre-3">
  <div class="wrap">
    <blockquote class="story-quote story-quote--big rv">« Et si je pouvais travailler assis… <em>et debout</em>, sur le même bureau ? »</blockquote>
    <div class="story-g">
      <div class="story-txt rv">
        <span class="story-num">03</span>
        <h2 class="h2">L'idée</h2>
        <p>C'est là que l'idée m'est venue. Pas un nouveau bureau. Pas un meuble électrique hors de prix. <strong>Un support pour PC qui se pose sur le bureau qu'on a déjà</strong>, et qui permet de passer d'une position à l'autre.</p>
        <p>J'ai commencé à le dessiner. Ergonomique, modulable, simple à utiliser. Un objet qui s'adapte à chacun, au lieu de demander à chacun de s'adapter.</p>
      </div>
      <figure class="story-fig rv">
        <img src="<?php echo esc_url( $hd_cv . 'assets/img/histoire/croquis.webp' ); ?>" alt="Le fondateur souriant, regardant son croquis du futur support HomeDesk" width="927" height="1152" loading="lazy">
        <figcaption>Les premiers croquis.</figcaption>
      </figure>
    </div>
  </div>
</section>

<!-- 04 · DU CROQUIS AU BOIS -->
<section class="story-ch t-cream" id="chapitre-4">
  <div class="wrap story-g story-g--rev">
    <div class="story-txt rv">
      <span class="story-num">04</span>
      <h2 class="h2">Du croquis au bois</h2>
      <p>Ensuite, il a fallu passer du papier à la réalité. J'ai passé des mois à concevoir, à tester, à refaire. J'ai travaillé avec des designers. J'ai mis les prototypes entre les mains de mes collègues et de mes amis, et j'ai écouté chacune de leurs remarques.</p>
      <p>Petit à petit, le support a trouvé sa forme : du bois de 18 mm découpé au millimètre, des pièces qui s'emboîtent sans outil, une étagère pour l'écran, une autre pour le clavier.</p>
      <ul class="story-facts">
        <li><b>18 mm</b><span>de MDF stratifié</span></li>
        <li><b>0</b><span>outil pour le monter</span></li>
        <li><b>5 sec</b><span>pour passer debout</span></li>
      </ul>
    </div>
    <div class="story-duo">
      <figure class="story-fig rv"><img src="<?php echo esc_url( $hd_cv . 'assets/img/detail-angle.webp' ); ?>" alt="Détail des encoches de réglage du HomeDesk" width="500" height="500" loading="lazy"></figure>
      <figure class="story-fig rv"><img src="<?php echo esc_url( $hd_cv . 'assets/img/detail-clavier.webp' ); ?>" alt="Clavier posé sur l'étagère du HomeDesk" width="500" height="500" loading="lazy"></figure>
      <p class="story-duo__cap">Le HomeDesk aujourd'hui : découpé à la CNC, fabriqué en Tunisie.</p>
    </div>
  </div>
</section>

<!-- 05 · LA NAISSANCE -->
<section class="story-ch t-light" id="chapitre-5">
  <div class="wrap">
    <figure class="story-fig story-wide rv">
      <img src="<?php echo esc_url( $hd_cv . 'assets/img/histoire/debout.webp' ); ?>" alt="Le fondateur travaillant debout, souriant, devant son HomeDesk posé sur une table en bois, dans une pièce ensoleillée" width="927" height="1152" loading="lazy">
    </figure>
    <div class="story-txt story-center rv">
      <span class="story-num">05</span>
      <h2 class="h2">Et voilà comment est né <span class="hand">HomeDesk.</span></h2>
      <p class="story-mission">Ma mission : proposer des produits <strong>ergonomiques et design</strong>, qui améliorent le quotidien de celles et ceux qui travaillent devant un écran, <strong>assis comme debout</strong>.</p>
    </div>
  </div>
</section>

<!-- ET VOUS ? -->
<section class="story-ch story-end t-teal">
  <div class="wrap story-g">
    <figure class="story-fig rv">
      <img src="<?php echo esc_url( $hd_cv . 'assets/img/histoire/fondateur.webp' ); ?>" alt="Le fondateur de HomeDesk souriant, assis à un bureau, un support HomeDesk derrière lui" width="927" height="1152" loading="lazy">
    </figure>
    <div class="story-txt rv">
      <h2 class="h2">Et vous ?</h2>
      <p>Si vous passez vos journées assis et que votre dos ou votre nuque vous le font sentir, vous n'êtes pas seul. C'est exactement pour ça que j'ai créé HomeDesk : pouvoir changer de position quand le corps le demande, sans changer de bureau.</p>
      <p class="story-sign">— Le fondateur de HomeDesk</p>
      <div class="story-btns">
        <a class="btn btn--light btn--xl" href="<?php echo esc_url( homedesk_cv_link( 'accueil', '' ) ); ?>">Découvrir HomeDesk <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
        <a class="btn btn--ghost-light btn--xl" href="<?php echo esc_url( homedesk_cv_link( 'accueil', '#commander' ) ); ?>">Voir la fiche produit</a>
      </div>
    </div>
  </div>
</section>
