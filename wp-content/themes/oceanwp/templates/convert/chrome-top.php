<?php
/**
 * Barre d'annonce + header pilule, communs à toutes les pages du site
 * (pages convert via page.php, autres pages WordPress via homedesk_light_header()).
 * $args['order'] : true sur l'accueil / la fiche produit (ancres locales).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$hd_order = ! empty( $args['order'] );
$hd_cv    = homedesk_cv_url();
$hd_home  = function ( $frag ) use ( $hd_order ) {
	return $hd_order ? $frag : home_url( '/' . $frag );
};
?>
<?php
// BARRE D'ANNONCE — contenu : Apparence > Personnaliser > Barre supérieure > Contenu (un message par ligne).
// Champ vide → pas de barre.
$hd_ann = homedesk_cv_announcements();
if ( $hd_ann ) :
	// Le défilement boucle sur deux copies identiques : on répète les messages pour remplir la largeur
	$hd_ann = array_merge( ...array_fill( 0, (int) ceil( 4 / count( $hd_ann ) ), $hd_ann ) );
	?>
<div class="ann" role="note" aria-label="Nos engagements">
  <div class="ann__t">
    <?php
    $hd_count = count( homedesk_cv_announcements() );
    for ( $hd_i = 0; $hd_i < 2; $hd_i++ ) {
        foreach ( $hd_ann as $hd_j => $hd_t ) {
            // Lecteurs d'écran : chaque message une seule fois
            $hd_hide = ( $hd_i || $hd_j >= $hd_count ) ? ' aria-hidden="true"' : '';
            echo '<span' . $hd_hide . '>' . $hd_t . '</span>'; // phpcs:ignore -- filtré par wp_kses_post
        }
    }
    ?>
  </div>
</div>
<?php endif; ?>

<!-- HEADER — mobile : barre minimale ; PC : pilule flottante avec liens -->
<header class="hd hd--pill">
  <div class="wrap">
    <a class="hd__logo" href="<?php echo esc_url( $hd_order ? '#top' : home_url( '/' ) ); ?>" aria-label="<?php echo $hd_order ? 'HomeDesk, retour en haut' : 'HomeDesk, page d\'accueil'; ?>"><img src="<?php echo esc_url( $hd_cv . 'assets/img/logo.webp' ); ?>" alt="HomeDesk" width="400" height="61"></a>
    <nav class="hd__nav" aria-label="Navigation">
      <ul>
        <li><a href="<?php echo esc_url( $hd_home( '#comparaison' ) ); ?>">Comparaison</a></li>
        <li><a href="<?php echo esc_url( $hd_home( '#modes' ) ); ?>">Assis / Debout</a></li>
        <li><a href="<?php echo esc_url( $hd_home( '#garantie' ) ); ?>">Garantie</a></li>
        <li><a href="<?php echo esc_url( $hd_home( '#faq' ) ); ?>">FAQ</a></li>
      </ul>
    </nav>
    <a class="btn" href="<?php echo esc_url( $hd_home( '#commander' ) ); ?>" data-cta="header">Commander</a>
  </div>
</header>
