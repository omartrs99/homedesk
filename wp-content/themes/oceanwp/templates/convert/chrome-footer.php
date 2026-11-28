<?php
/**
 * Footer commun à toutes les pages du site. $args['page'] : clé de la page convert courante (lien actif).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$hd_page = isset( $args['page'] ) ? $args['page'] : '';
$hd_cv   = homedesk_cv_url();
?>
<!-- FOOTER — identique sur toutes les pages -->
<footer class="ft">
  <div class="wrap">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="HomeDesk, page d'accueil"><img src="<?php echo esc_url( $hd_cv . 'assets/img/logo.webp' ); ?>" alt="HomeDesk" width="400" height="61" loading="lazy"></a>
    <nav aria-label="Informations">
      <?php foreach ( homedesk_footer_links() as $hd_link ) : ?>
      <a href="<?php echo esc_url( $hd_link[0] ); ?>"<?php echo ( isset( $hd_link[2] ) && $hd_link[2] === $hd_page ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $hd_link[1] ); ?></a>
      <?php endforeach; ?>
    </nav>
    <ul class="ft__social" aria-label="HomeDesk sur les réseaux sociaux">
      <?php foreach ( homedesk_social_links() as $hd_s ) : ?>
      <li><a href="<?php echo esc_url( $hd_s[0] ); ?>" target="_blank" rel="noopener" aria-label="HomeDesk sur <?php echo esc_attr( $hd_s[1] ); ?>"><?php echo $hd_s[2]; // phpcs:ignore -- SVG statique ?></a></li>
      <?php endforeach; ?>
    </ul>
    <span>© <span id="yr"><?php echo esc_html( gmdate( 'Y' ) ); ?></span> HomeDesk</span>
  </div>
</footer>
