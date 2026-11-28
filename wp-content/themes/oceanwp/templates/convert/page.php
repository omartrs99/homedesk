<?php
/**
 * Gabarit commun des pages au design product-page/lp-convert-c.html :
 * accueil, fiche produit principale, notre histoire, contact, offre entreprise, retours, politique.
 * Barre d'annonce + header + footer identiques sur toutes ces pages ; le contenu vient de templates/convert/{page}.php.
 * Appelé par homedesk_cv_render( $page ).
 *
 * @package OceanWP WordPress theme
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$hd_cv    = homedesk_cv_url();
$hd_order = homedesk_cv_has_order( $hd_page ); // accueil + fiche produit : sections de vente, ancres locales
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#318b82">
<?php if ( ! has_site_icon() ) : ?>
<link rel="icon" href="<?php echo esc_url( $hd_cv . 'shared/img/favicon.png' ); ?>">
<?php endif; ?>
<?php if ( 'accueil' === $hd_page ) : ?>
<link rel="preload" href="<?php echo esc_url( $hd_cv . 'assets/video/farah-poster.webp' ); ?>" as="image" fetchpriority="high">
<?php endif; ?>
<script>document.documentElement.className += ' js';</script>
<?php wp_head(); ?>
</head>
<body <?php body_class( 'hd-cv hd-cv--' . $hd_page ); ?> data-page="<?php echo esc_attr( 'accueil' === $hd_page ? 'c' : $hd_page ); ?>">
<?php wp_body_open(); ?>
<a class="sr-only" href="<?php echo $hd_order ? '#commander' : '#contenu'; ?>"><?php echo $hd_order ? 'Aller au formulaire de commande' : 'Aller au contenu'; ?></a>

<?php get_template_part( 'templates/convert/chrome-top', null, array( 'order' => $hd_order ) ); ?>

<main id="contenu">
<?php include __DIR__ . '/' . $hd_page . '.php'; ?>
</main>

<?php get_template_part( 'templates/convert/chrome-footer', null, array( 'page' => $hd_page ) ); ?>

<?php if ( $hd_order ) : ?>
<!-- CTA COLLANT MOBILE (après le hero, masqué quand le formulaire est à l'écran) -->
<div class="sticky-cta" id="buy" aria-hidden="true">
  <div><small>↩️ 3 jours d'essai</small><b>À partir de 169 DT</b></div>
  <a class="btn" href="#commander" tabindex="-1" data-cta="sticky">Commander</a>
</div>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
