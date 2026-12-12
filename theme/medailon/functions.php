<?php

const MEDAILON_AUTOR = '[Jméno Příjmení]';

function medailon_nastaveni() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_image_size( 'medailon-karta', 800, 450, true );
	register_nav_menus( array( 'hlavni' => 'Hlavní menu' ) );
}
add_action( 'after_setup_theme', 'medailon_nastaveni' );

function medailon_verze() {
	return wp_get_theme( get_template() )->get( 'Version' );
}

function medailon_styly_a_skripty() {
	$adresa = get_template_directory_uri();
	wp_enqueue_style( 'medailon', $adresa . '/assets/css/medailon.css', array(), medailon_verze() );
	wp_enqueue_script(
		'medailon',
		$adresa . '/assets/js/medailon.js',
		array(),
		medailon_verze(),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'medailon_styly_a_skripty' );

function medailon_predneseni_pisem() {
	$pisma = array( 'cinzel-variabilni.woff2', 'alegreya-sans-normalni.woff2' );
	foreach ( $pisma as $pismo ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_template_directory_uri() . '/assets/fonts/' . $pismo )
		);
	}
}
add_action( 'wp_head', 'medailon_predneseni_pisem', 2 );

function medailon_autor() {
	$autor = trim( (string) get_theme_mod( 'medailon_autor', MEDAILON_AUTOR ) );
	return '' === $autor ? MEDAILON_AUTOR : $autor;
}

function medailon_meta_autor() {
	printf( '<meta name="author" content="%s">' . "\n", esc_attr( medailon_autor() ) );
}
add_action( 'wp_head', 'medailon_meta_autor', 1 );

function medailon_prizpusobeni( $wp_customize ) {
	$wp_customize->add_section(
		'medailon_projekt',
		array(
			'title'    => 'Školní projekt',
			'priority' => 30,
		)
	);
	$wp_customize->add_setting(
		'medailon_autor',
		array(
			'default'           => MEDAILON_AUTOR,
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'medailon_autor',
		array(
			'label'   => 'Jméno a příjmení autora',
			'section' => 'medailon_projekt',
			'type'    => 'text',
		)
	);
}
add_action( 'customize_register', 'medailon_prizpusobeni' );

function medailon_je_hlavni_menu( $args ) {
	return isset( $args->menu_id ) && 'menu-hlavni' === $args->menu_id;
}

function medailon_je_externi( $polozka ) {
	return isset( $polozka->target ) && '_blank' === $polozka->target;
}

function medailon_atributy_odkazu( $atributy, $polozka ) {
	if ( medailon_je_externi( $polozka ) ) {
		$rel              = preg_split( '/\s+/', trim( ( $atributy['rel'] ?? '' ) . ' noopener' ) );
		$atributy['rel']  = implode( ' ', array_unique( array_filter( $rel ) ) );
	}
	return $atributy;
}
add_filter( 'nav_menu_link_attributes', 'medailon_atributy_odkazu', 10, 2 );

function medailon_titulek_polozky( $titulek, $polozka ) {
	if ( medailon_je_externi( $polozka ) ) {
		$titulek .= '<span class="externi" aria-hidden="true">↗</span><span class="screen-reader-text"> (otevře se v novém okně)</span>';
	}
	return $titulek;
}
add_filter( 'nav_menu_item_title', 'medailon_titulek_polozky', 10, 2 );

function medailon_prepinac_podmenu( $vystup, $polozka, $hloubka, $args ) {
	if ( medailon_je_hlavni_menu( $args ) && in_array( 'menu-item-has-children', (array) $polozka->classes, true ) ) {
		$vystup .= sprintf(
			'<button type="button" class="podmenu-prepinac" aria-expanded="false"><span class="screen-reader-text">Podmenu %s</span></button>',
			esc_html( wp_strip_all_tags( $polozka->title ) )
		);
	}
	return $vystup;
}
add_filter( 'walker_nav_menu_start_el', 'medailon_prepinac_podmenu', 10, 4 );

function medailon_id_polozky( $id, $polozka, $args ) {
	return medailon_je_hlavni_menu( $args ) ? $id : '';
}
add_filter( 'nav_menu_item_id', 'medailon_id_polozky', 10, 3 );

function medailon_konec_vytahu() {
	return '…';
}
add_filter( 'excerpt_more', 'medailon_konec_vytahu' );

function medailon_delka_vytahu() {
	return 28;
}
add_filter( 'excerpt_length', 'medailon_delka_vytahu' );

function medailon_predpona_archivu() {
	return '';
}
add_filter( 'get_the_archive_title_prefix', 'medailon_predpona_archivu' );

function medailon_bloky_stranky( $obsah ) {
	$bloky = array_values(
		array_filter(
			parse_blocks( $obsah ),
			function ( $blok ) {
				return ! empty( $blok['blockName'] ) || '' !== trim( $blok['innerHTML'] );
			}
		)
	);
	$uvod  = array();
	$zbyle = array();
	foreach ( $bloky as $blok ) {
		if ( empty( $zbyle ) && 'core/heading' !== $blok['blockName'] ) {
			$uvod[] = $blok;
		} else {
			$zbyle[] = $blok;
		}
	}
	$vykresli = function ( $seznam ) {
		return implode( "\n", array_map( 'render_block', $seznam ) );
	};
	return array( $vykresli( $uvod ), $vykresli( $zbyle ) );
}

function medailon_logo() {
	return '<svg class="logo__medailon" viewBox="0 0 64 64" width="48" height="48" aria-hidden="true" focusable="false">'
		. '<circle cx="32" cy="32" r="29" fill="none" stroke="currentColor" stroke-width="4"/>'
		. '<circle cx="32" cy="32" r="22" fill="none" stroke="currentColor" stroke-width="1.5"/>'
		. '<path d="M32 14 L48 42 H16 Z" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/>'
		. '<path d="M32 24 L40 38 H24 Z" fill="currentColor" opacity=".55"/>'
		. '<circle cx="32" cy="3.5" r="2.5" fill="currentColor"/>'
		. '</svg>';
}

function medailon_karty_dotazu() {
	if ( ! have_posts() ) {
		return false;
	}
	echo '<div class="seznam-karet">';
	while ( have_posts() ) {
		the_post();
		get_template_part( 'template-parts/karta-prispevku' );
	}
	echo '</div>';
	the_posts_pagination(
		array(
			'prev_text'          => '← Novější',
			'next_text'          => 'Starší →',
			'screen_reader_text' => 'Stránkování',
			'aria_label'         => 'Stránkování',
		)
	);
	return true;
}
