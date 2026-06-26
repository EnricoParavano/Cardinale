<?php
/**
 * Header del tema: <head> + barra di navigazione condivisa.
 *
 * @package AlCardinale
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$alc_uri = get_template_directory_uri();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- ═══════════════════════════════════════════════════════
     NAVIGATION (condivisa)
════════════════════════════════════════════════════════ -->
<nav id="nav">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-logo">
		<img src="<?php echo esc_url( $alc_uri . '/assets/logo.png' ); ?>" alt="Al Cardinale" />
	</a>
	<div class="nav-right">
		<div class="lang-toggle">
			<button class="active" onclick="setLang('it')">IT</button>
			<button onclick="setLang('en')">EN</button>
		</div>
		<div class="nav-social">
			<a href="#" aria-label="Instagram">
				<svg class="icon-instagram" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.5" fill="currentColor" stroke="none"/></svg>
			</a>
			<a href="#" aria-label="Facebook">
				<svg class="icon-facebook" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
			</a>
			<a href="#" aria-label="TripAdvisor">
				<svg class="icon-trip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="7" cy="13" r="3"/><circle cx="17" cy="13" r="3"/><path d="M2 10c0 0 2.5-4 10-4s10 4 10 4"/><path d="M12 6l-1 4"/></svg>
			</a>
		</div>
	</div>
</nav>
