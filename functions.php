<?php
/**
 * Al Cardinale — funzioni del tema
 *
 * @package AlCardinale
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ALCARDINALE_VERSION', '1.0.0' );

/**
 * Supporti del tema.
 */
function alcardinale_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	register_nav_menus(
		array(
			'primary' => __( 'Menu principale', 'alcardinale' ),
		)
	);
}
add_action( 'after_setup_theme', 'alcardinale_setup' );

/**
 * Caricamento di font, fogli di stile e script.
 */
function alcardinale_assets() {
	$uri = get_template_directory_uri();
	$ver = ALCARDINALE_VERSION;

	// Google Fonts.
	wp_enqueue_style(
		'alcardinale-fonts',
		'https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Lavishly+Yours&display=swap',
		array(),
		null
	);

	// CSS di base (sempre).
	wp_enqueue_style( 'alcardinale-base', $uri . '/assets/css/base.css', array( 'alcardinale-fonts' ), $ver );

	// Script condivisi (nav sticky + lingua).
	wp_enqueue_script( 'alcardinale-main', $uri . '/assets/js/main.js', array(), $ver, true );

	// Homepage.
	if ( is_front_page() ) {
		wp_enqueue_style( 'alcardinale-home', $uri . '/assets/css/home.css', array( 'alcardinale-base' ), $ver );
		wp_enqueue_script( 'alcardinale-home', $uri . '/assets/js/home.js', array(), $ver, true );
	}

	// Pagina Menù.
	if ( is_page_template( 'template-menu.php' ) ) {
		wp_enqueue_style( 'alcardinale-menu', $uri . '/assets/css/menu.css', array( 'alcardinale-base' ), $ver );
		wp_enqueue_script( 'alcardinale-menu', $uri . '/assets/js/menu.js', array(), $ver, true );
	}
}
add_action( 'wp_enqueue_scripts', 'alcardinale_assets' );

/**
 * URL della pagina Menù (fallback alla home se non ancora creata).
 */
function alcardinale_menu_url() {
	$page = get_page_by_path( 'menu' );
	if ( $page ) {
		return get_permalink( $page );
	}
	return home_url( '/menu/' );
}

/**
 * Setup eseguito all'attivazione del tema:
 * crea la pagina "Menù" con il template dedicato e aggiorna i permalink.
 */
function alcardinale_activate() {
	// Nome e sottotitolo del sito.
	if ( get_option( 'blogname' ) === 'local' || get_option( 'blogname' ) === '' ) {
		update_option( 'blogname', 'Al Cardinale' );
	}
	update_option( 'blogdescription', 'Cucina sincera & Gusto raffinato' );

	// Crea la pagina Menù se non esiste.
	$existing = get_page_by_path( 'menu' );
	if ( ! $existing ) {
		$page_id = wp_insert_post(
			array(
				'post_title'   => 'Menù',
				'post_name'    => 'menu',
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '',
			)
		);
		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', 'template-menu.php' );
		}
	}

	// Rigenera le regole di rewrite.
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'alcardinale_activate' );
