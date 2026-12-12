<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Medailon_Instalator {

	const VOLBA_STAV   = 'medailon_setup_stav';
	const VOLBA_ZPRAVY = 'medailon_setup_zpravy';
	const META_ZDROJ   = '_medailon_setup_zdroj';

	const KROKY = array(
		'nastaveni'  => 'Nastavení webu a trvalých odkazů',
		'kategorie'  => 'Kategorie',
		'obrazky'    => 'Obrázky do knihovny médií',
		'formulare'  => 'Kontaktní formulář a anketa (Forminator)',
		'stranky'    => 'Stránky',
		'prispevky'  => 'Novinky (příspěvky)',
		'uvodni'     => 'Úvodní stránka, stránka novinek a ochrana údajů',
		'menu'       => 'Hlavní menu',
		'doplneni'   => 'Doplnění formuláře a ankety do stránky Kontakt',
		'uklid'      => 'Úklid ukázkového obsahu',
		'dokonceni'  => 'Obnovení trvalých odkazů',
	);

	private static $konec = 0.0;

	public static function pri_aktivaci() {
		update_option(
			self::VOLBA_STAV,
			array(
				'hotovo' => array(),
				'ceka'   => array(),
			),
			false
		);
		update_option( self::VOLBA_ZPRAVY, array(), false );
		self::spust();
	}

	public static function pokracuj_v_administraci() {
		if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( ! self::je_hotovo() ) {
			self::spust();
		}
	}

	public static function akce_z_administrace() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Na tuto akci nemáte oprávnění.', 403 );
		}
		check_admin_referer( 'medailon_setup' );
		self::pri_aktivaci();
		wp_safe_redirect( admin_url( 'index.php?medailon_setup=1' ) );
		exit;
	}

	public static function je_hotovo() {
		$stav = self::stav();
		return count( $stav['hotovo'] ) === count( self::KROKY ) && empty( $stav['ceka'] );
	}

	public static function stav() {
		$stav = get_option( self::VOLBA_STAV );
		if ( ! is_array( $stav ) ) {
			$stav = array(
				'hotovo' => array(),
				'ceka'   => array(),
			);
		}
		$stav['hotovo'] = (array) ( $stav['hotovo'] ?? array() );
		$stav['ceka']   = (array) ( $stav['ceka'] ?? array() );
		return $stav;
	}

	public static function spust() {
		self::$konec = microtime( true ) + self::casovy_limit();
		$stav        = self::stav();
		kses_remove_filters();
		foreach ( array_keys( self::KROKY ) as $krok ) {
			$je_hotovy = in_array( $krok, $stav['hotovo'], true );
			$ceka      = in_array( $krok, $stav['ceka'], true );
			if ( $je_hotovy && ! $ceka ) {
				continue;
			}
			if ( self::dochazi_cas() ) {
				break;
			}
			$vysledek = call_user_func( array( __CLASS__, 'krok_' . $krok ) );
			if ( 'pozdeji' === $vysledek ) {
				break;
			}
			$stav['hotovo'] = array_values( array_unique( array_merge( $stav['hotovo'], array( $krok ) ) ) );
			$stav['ceka']   = array_values( array_diff( $stav['ceka'], array( $krok ) ) );
			if ( 'ceka' === $vysledek ) {
				$stav['ceka'][] = $krok;
			}
			update_option( self::VOLBA_STAV, $stav, false );
		}
		kses_init_filters();
		update_option( self::VOLBA_STAV, $stav, false );
	}

	private static function casovy_limit() {
		$limit = (int) ini_get( 'max_execution_time' );
		if ( $limit <= 0 ) {
			return 20.0;
		}
		return max( 3.0, min( 20.0, $limit - 3.0 ) );
	}

	private static function dochazi_cas() {
		return microtime( true ) >= self::$konec;
	}

	private static function zprava( $text ) {
		$zpravy   = (array) get_option( self::VOLBA_ZPRAVY, array() );
		$zpravy[] = $text;
		update_option( self::VOLBA_ZPRAVY, array_slice( array_unique( $zpravy ), -40 ), false );
	}

	public static function oznameni() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$stav   = self::stav();
		$hotovo = self::je_hotovo();
		$trida  = $hotovo ? 'notice-success' : 'notice-warning';
		$odkaz  = wp_nonce_url( admin_url( 'admin-post.php?action=medailon_setup' ), 'medailon_setup' );
		echo '<div class="notice ' . esc_attr( $trida ) . '"><p><strong>Medailon – instalace obsahu:</strong> ';
		if ( $hotovo ) {
			echo 'hotovo. Obsah webu je připravený. Plugin teď můžete deaktivovat (obsah zůstane).';
		} else {
			echo 'probíhá po částech, aby nepřekročila časový limit hostingu. Stačí znovu načíst administraci nebo kliknout na tlačítko.';
		}
		echo '</p><ul style="list-style:disc;padding-left:1.5em">';
		foreach ( self::KROKY as $krok => $nazev ) {
			if ( in_array( $krok, $stav['ceka'], true ) ) {
				$znacka = 'čeká';
			} elseif ( in_array( $krok, $stav['hotovo'], true ) ) {
				$znacka = 'hotovo';
			} else {
				$znacka = 'zatím ne';
			}
			echo '<li>' . esc_html( $nazev . ': ' . $znacka ) . '</li>';
		}
		echo '</ul>';
		foreach ( (array) get_option( self::VOLBA_ZPRAVY, array() ) as $zprava ) {
			echo '<p>' . esc_html( $zprava ) . '</p>';
		}
		echo '<p><a class="button button-primary" href="' . esc_url( $odkaz ) . '">' . esc_html( $hotovo ? 'Spustit instalaci znovu (nic se nezdvojí)' : 'Pokračovat v instalaci' ) . '</a></p></div>';
	}

	private static function obsah() {
		static $obsah = null;
		if ( null === $obsah ) {
			$obsah = json_decode( (string) file_get_contents( MEDAILON_SETUP_SLOZKA . 'content/obsah.json' ), true );
		}
		return $obsah;
	}

	private static function zdroje_obrazku() {
		static $zdroje = null;
		if ( null === $zdroje ) {
			$zdroje = json_decode( (string) file_get_contents( MEDAILON_SETUP_SLOZKA . 'content/sources.json' ), true );
		}
		return $zdroje;
	}

	private static function najdi( $slug, $typ ) {
		$nalezene = get_posts(
			array(
				'name'             => $slug,
				'post_type'        => $typ,
				'post_status'      => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'numberposts'      => 1,
				'suppress_filters' => true,
			)
		);
		return $nalezene ? (int) $nalezene[0]->ID : 0;
	}

	public static function krok_nastaveni() {
		update_option( 'permalink_structure', '/%postname%/' );
		update_option( 'date_format', 'j. n. Y' );
		update_option( 'time_format', 'G:i' );
		update_option( 'start_of_week', 1 );
		update_option( 'default_comment_status', 'closed' );
		update_option( 'default_ping_status', 'closed' );
		update_option( 'posts_per_page', 9 );
		if ( ! get_option( 'timezone_string' ) ) {
			update_option( 'timezone_string', 'Europe/Prague' );
		}
		return 'ok';
	}

	public static function krok_kategorie() {
		foreach ( self::obsah()['kategorie'] as $kategorie ) {
			$existujici = get_term_by( 'slug', $kategorie['slug'], 'category' );
			if ( ! $existujici ) {
				wp_insert_term(
					$kategorie['nazev'],
					'category',
					array(
						'slug'        => $kategorie['slug'],
						'description' => $kategorie['popis'],
					)
				);
			}
		}
		return 'ok';
	}

	public static function id_obrazku( $soubor ) {
		$nalezene = get_posts(
			array(
				'post_type'   => 'attachment',
				'post_status' => 'inherit',
				'numberposts' => 1,
				'fields'      => 'ids',
				'meta_key'    => self::META_ZDROJ,
				'meta_value'  => $soubor,
			)
		);
		return $nalezene ? (int) $nalezene[0] : 0;
	}

	public static function omez_velikosti( $velikosti ) {
		return array_intersect_key( $velikosti, array_flip( array( 'medium', 'large', 'medailon-karta' ) ) );
	}

	public static function krok_obrazky() {
		require_once ABSPATH . 'wp-admin/includes/image.php';
		add_filter( 'intermediate_image_sizes_advanced', array( __CLASS__, 'omez_velikosti' ) );
		add_filter( 'big_image_size_threshold', '__return_false' );
		$vysledek = 'ok';
		foreach ( self::zdroje_obrazku()['obrazky'] as $obrazek ) {
			if ( self::id_obrazku( $obrazek['soubor'] ) ) {
				continue;
			}
			if ( self::dochazi_cas() ) {
				$vysledek = 'pozdeji';
				break;
			}
			$cesta = MEDAILON_SETUP_SLOZKA . 'content/gallery/' . $obrazek['soubor'];
			if ( ! is_readable( $cesta ) ) {
				self::zprava( 'Chybí soubor obrázku ' . $obrazek['soubor'] . '.' );
				continue;
			}
			$nahrany = wp_upload_bits( $obrazek['soubor'], null, (string) file_get_contents( $cesta ) );
			if ( ! empty( $nahrany['error'] ) ) {
				self::zprava( 'Obrázek ' . $obrazek['soubor'] . ' se nepodařilo nahrát: ' . $nahrany['error'] );
				continue;
			}
			$id = wp_insert_attachment(
				array(
					'post_title'     => $obrazek['popisek'],
					'post_excerpt'   => $obrazek['popisek'],
					'post_content'   => $obrazek['zdroj'],
					'post_mime_type' => 'image/webp',
					'post_status'    => 'inherit',
				),
				$nahrany['file']
			);
			if ( is_wp_error( $id ) || ! $id ) {
				continue;
			}
			update_post_meta( $id, '_wp_attachment_image_alt', $obrazek['alt'] );
			update_post_meta( $id, self::META_ZDROJ, $obrazek['soubor'] );
			wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $nahrany['file'] ) );
		}
		remove_filter( 'intermediate_image_sizes_advanced', array( __CLASS__, 'omez_velikosti' ) );
		remove_filter( 'big_image_size_threshold', '__return_false' );
		return $vysledek;
	}

	private static function forminator_je_aktivni() {
		return class_exists( 'Forminator_API' );
	}

	private static function existuje_modul( $volba, $metoda ) {
		$id = (int) get_option( $volba );
		if ( ! $id ) {
			return 0;
		}
		$model = call_user_func( array( 'Forminator_API', $metoda ), $id );
		return ( is_wp_error( $model ) || empty( $model ) ) ? 0 : $id;
	}

	public static function krok_formulare() {
		if ( ! self::forminator_je_aktivni() ) {
			self::zprava( 'Plugin Forminator není aktivní. Nainstalujte a aktivujte ho (Pluginy → Instalace pluginů → Forminator); formulář a anketa se pak doplní samy při dalším načtení administrace.' );
			return 'ceka';
		}
		self::vytvor_formular();
		self::vytvor_anketu();
		return 'ok';
	}

	private static function vytvor_formular() {
		if ( self::existuje_modul( 'medailon_setup_formular', 'get_form' ) ) {
			return;
		}
		$nastaveni = self::obsah()['formular'];
		$moznosti  = array();
		foreach ( $nastaveni['predmety'] as $poradi => $predmet ) {
			$moznosti[] = array(
				'label' => $predmet,
				'value' => $predmet,
				'limit' => '',
				'key'   => 'predmet-' . ( $poradi + 1 ),
			);
		}
		$souhlas = sprintf(
			'Souhlasím se zpracováním osobních údajů podle <a href="%s">zásad ochrany osobních údajů</a>.',
			esc_url( home_url( '/zdroje/#ochrana-udaju' ) )
		);
		$pole    = array(
			array(
				'element_id'  => 'name-1',
				'type'        => 'name',
				'cols'        => '12',
				'required'    => 'true',
				'field_label' => 'Jméno',
				'placeholder' => 'Např. Jan Novák',
				'required_message' => 'Vyplňte prosím jméno.',
			),
			array(
				'element_id'  => 'email-1',
				'type'        => 'email',
				'cols'        => '12',
				'required'    => 'true',
				'validation'  => true,
				'field_label' => 'E-mail',
				'placeholder' => 'jmeno@example.cz',
				'required_message'   => 'Vyplňte prosím e-mail.',
				'validation_message' => 'Zadejte platnou e-mailovou adresu.',
			),
			array(
				'element_id'  => 'select-1',
				'type'        => 'select',
				'cols'        => '12',
				'required'    => 'true',
				'value_type'  => 'single',
				'field_label' => 'Předmět',
				'placeholder' => 'Vyberte předmět',
				'search_placeholder' => 'Hledat předmět',
				'options'     => $moznosti,
				'required_message' => 'Vyberte prosím předmět.',
			),
			array(
				'element_id'  => 'textarea-1',
				'type'        => 'textarea',
				'cols'        => '12',
				'required'    => 'true',
				'input_type'  => 'paragraph',
				'field_label' => 'Zpráva',
				'placeholder' => 'Co nám chcete napsat?',
				'required_message' => 'Napište prosím zprávu.',
			),
			array(
				'element_id'       => 'gdprcheckbox-1',
				'type'             => 'gdprcheckbox',
				'cols'             => '12',
				'required'         => 'true',
				'field_label'      => 'Souhlas',
				'gdpr_description' => $souhlas,
				'required_message' => 'Bez souhlasu nemůžeme zprávu přijmout.',
			),
		);
		$obaly   = array();
		foreach ( $pole as $poradi => $jedno_pole ) {
			$obaly[] = array(
				'wrapper_id' => 'wrapper-' . ( 1000 + $poradi ) . '-medailon',
				'fields'     => array( $jedno_pole ),
			);
		}
		$id = Forminator_API::add_form(
			$nastaveni['nazev'],
			$obaly,
			array(
				'formName'             => $nastaveni['nazev'],
				'form-style'           => 'none',
				'honeypot'             => 'true',
				'custom_sequence_enabled' => false,
				'enable-ajax'          => 'true',
				'store_submissions'    => '1',
				'submission-behaviour' => 'behaviour-thankyou',
				'thankyou-message'     => $nastaveni['dekujeme'],
				'autoclose'            => '',
				'use-custom-submit'    => 'true',
				'custom-submit-text'   => 'Odeslat zprávu',
				'submitData'           => array( 'custom-submit-text' => 'Odeslat zprávu' ),
				'validation-inline'    => '1',
			)
		);
		if ( is_wp_error( $id ) ) {
			self::zprava( 'Formulář se nepodařilo vytvořit: ' . $id->get_error_message() );
			return;
		}
		update_option( 'medailon_setup_formular', (int) $id, false );
	}

	private static function vytvor_anketu() {
		if ( self::existuje_modul( 'medailon_setup_anketa', 'get_poll' ) ) {
			return;
		}
		$nastaveni = self::obsah()['anketa'];
		$odpovedi  = array();
		foreach ( $nastaveni['odpovedi'] as $poradi => $odpoved ) {
			$odpovedi[] = array(
				'element_id' => 'answer-' . ( $poradi + 1 ),
				'title'      => $odpoved,
			);
		}
		$id = Forminator_API::add_poll(
			$nastaveni['nazev'],
			$odpovedi,
			array(
				'formName'               => $nastaveni['nazev'],
				'poll-question'          => $nastaveni['otazka'],
				'poll-description'       => '',
				'poll-button-label'      => 'Hlasovat',
				'results-behav'          => 'show_after',
				'results-style'          => 'bar',
				'show-votes-count'       => 'true',
				'enable-ajax'            => 'true',
				'forminator-poll-design' => 'none',
				'enable-votes-limit'     => '',
			)
		);
		if ( is_wp_error( $id ) ) {
			self::zprava( 'Anketu se nepodařilo vytvořit: ' . $id->get_error_message() );
			return;
		}
		update_option( 'medailon_setup_anketa', (int) $id, false );
	}

	private static function blok_galerie( $skupina ) {
		$obrazky = array();
		foreach ( self::zdroje_obrazku()['obrazky'] as $obrazek ) {
			if ( $obrazek['skupina'] !== $skupina ) {
				continue;
			}
			$id = self::id_obrazku( $obrazek['soubor'] );
			if ( ! $id ) {
				continue;
			}
			$adresa    = wp_get_attachment_image_url( $id, 'large' );
			$atributy  = array(
				'lightbox'        => array( 'enabled' => true ),
				'id'              => $id,
				'sizeSlug'        => 'large',
				'linkDestination' => 'none',
			);
			$obrazky[] = '<!-- wp:image ' . wp_json_encode( $atributy, JSON_UNESCAPED_SLASHES ) . " -->\n"
				. '<figure class="wp-block-image size-large"><img src="' . esc_url( $adresa ) . '" alt="' . esc_attr( $obrazek['alt'] ) . '" class="wp-image-' . $id . '"/>'
				. '<figcaption class="wp-element-caption">' . esc_html( $obrazek['popisek'] ) . '</figcaption></figure>' . "\n"
				. '<!-- /wp:image -->';
		}
		if ( ! $obrazky ) {
			return '';
		}
		return '<!-- wp:gallery {"linkTo":"none"} -->' . "\n"
			. '<figure class="wp-block-gallery has-nested-images columns-default is-cropped">'
			. implode( "\n\n", $obrazky )
			. '</figure>' . "\n" . '<!-- /wp:gallery -->';
	}

	private static function blok_shortcode( $kod ) {
		return "<!-- wp:shortcode -->\n" . $kod . "\n<!-- /wp:shortcode -->";
	}

	private static function blok_ceka( $text, $trida ) {
		return '<!-- wp:paragraph {"className":"' . $trida . '"} -->' . "\n"
			. '<p class="' . $trida . '">' . esc_html( $text ) . '</p>' . "\n"
			. '<!-- /wp:paragraph -->';
	}

	private static function blok_formulare() {
		$id = (int) get_option( 'medailon_setup_formular' );
		if ( $id ) {
			return self::blok_shortcode( '[forminator_form id="' . $id . '"]' );
		}
		return self::blok_ceka( 'Sem patří kontaktní formulář. Doplní se automaticky po aktivaci pluginu Forminator.', 'medailon-ceka-formular' );
	}

	private static function blok_ankety() {
		$id = (int) get_option( 'medailon_setup_anketa' );
		if ( $id ) {
			return self::blok_shortcode( '[forminator_poll id="' . $id . '"]' );
		}
		return self::blok_ceka( 'Sem patří anketa. Doplní se automaticky po aktivaci pluginu Forminator.', 'medailon-ceka-anketa' );
	}

	public static function priprav_obsah( $soubor ) {
		$html  = (string) file_get_contents( MEDAILON_SETUP_SLOZKA . 'content/' . $soubor );
		$token = '/<!-- wp:paragraph -->\s*<p>\{\{(galerie|formular|anketa):([a-z0-9-]+)\}\}<\/p>\s*<!-- \/wp:paragraph -->/';
		$html  = preg_replace_callback(
			$token,
			function ( $shoda ) {
				if ( 'galerie' === $shoda[1] ) {
					return self::blok_galerie( $shoda[2] );
				}
				return 'formular' === $shoda[1] ? self::blok_formulare() : self::blok_ankety();
			},
			$html
		);
		$cesta = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
		if ( '' !== $cesta && '/' !== $cesta ) {
			$html = str_replace( 'href="/', 'href="' . trailingslashit( $cesta ), $html );
		}
		return trim( $html );
	}

	public static function krok_stranky() {
		foreach ( self::obsah()['stranky'] as $stranka ) {
			if ( self::najdi( $stranka['slug'], 'page' ) ) {
				continue;
			}
			if ( self::dochazi_cas() ) {
				return 'pozdeji';
			}
			$id = wp_insert_post(
				array(
					'post_type'      => 'page',
					'post_status'    => 'publish',
					'post_title'     => $stranka['nazev'],
					'post_name'      => $stranka['slug'],
					'post_content'   => wp_slash( self::priprav_obsah( $stranka['soubor'] ) ),
					'menu_order'     => (int) $stranka['poradi'],
					'comment_status' => 'closed',
					'ping_status'    => 'closed',
				),
				true
			);
			if ( is_wp_error( $id ) ) {
				self::zprava( 'Stránku ' . $stranka['nazev'] . ' se nepodařilo vytvořit: ' . $id->get_error_message() );
				continue;
			}
			update_post_meta( $id, self::META_ZDROJ, $stranka['soubor'] );
		}
		return 'ok';
	}

	public static function krok_prispevky() {
		foreach ( self::obsah()['prispevky'] as $prispevek ) {
			if ( self::najdi( $prispevek['slug'], 'post' ) ) {
				continue;
			}
			if ( self::dochazi_cas() ) {
				return 'pozdeji';
			}
			$kategorie = array();
			foreach ( $prispevek['kategorie'] as $slug ) {
				$termin = get_term_by( 'slug', $slug, 'category' );
				if ( $termin ) {
					$kategorie[] = (int) $termin->term_id;
				}
			}
			$id = wp_insert_post(
				array(
					'post_type'      => 'post',
					'post_status'    => 'publish',
					'post_title'     => $prispevek['nazev'],
					'post_name'      => $prispevek['slug'],
					'post_date'      => $prispevek['datum'],
					'post_content'   => wp_slash( self::priprav_obsah( $prispevek['soubor'] ) ),
					'post_category'  => $kategorie,
					'tags_input'     => $prispevek['stitky'],
					'comment_status' => 'closed',
					'ping_status'    => 'closed',
				),
				true
			);
			if ( is_wp_error( $id ) ) {
				self::zprava( 'Novinku ' . $prispevek['nazev'] . ' se nepodařilo vytvořit: ' . $id->get_error_message() );
				continue;
			}
			update_post_meta( $id, self::META_ZDROJ, $prispevek['soubor'] );
			$obrazek = self::id_obrazku( $prispevek['obrazek'] . '.webp' );
			if ( $obrazek ) {
				set_post_thumbnail( $id, $obrazek );
			}
		}
		return 'ok';
	}

	public static function krok_uvodni() {
		foreach ( self::obsah()['stranky'] as $stranka ) {
			$id = self::najdi( $stranka['slug'], 'page' );
			if ( ! $id ) {
				continue;
			}
			if ( ! empty( $stranka['uvodni'] ) ) {
				update_option( 'show_on_front', 'page' );
				update_option( 'page_on_front', $id );
			}
			if ( ! empty( $stranka['prispevky'] ) ) {
				update_option( 'page_for_posts', $id );
			}
			if ( ! empty( $stranka['ochrana_udaju'] ) ) {
				$puvodni = (int) get_option( 'wp_page_for_privacy_policy' );
				if ( $puvodni && $puvodni !== $id && 'draft' === get_post_status( $puvodni ) && ! get_post_meta( $puvodni, self::META_ZDROJ, true ) ) {
					wp_trash_post( $puvodni );
				}
				update_option( 'wp_page_for_privacy_policy', $id );
			}
		}
		return 'ok';
	}

	private static function pridej_polozku( $menu, $polozka, $rodic, $poradi ) {
		$data = array(
			'menu-item-title'     => $polozka['titulek'],
			'menu-item-status'    => 'publish',
			'menu-item-parent-id' => $rodic,
			'menu-item-position'  => $poradi,
		);
		if ( ! empty( $polozka['stranka'] ) ) {
			$data['menu-item-type']      = 'post_type';
			$data['menu-item-object']    = 'page';
			$data['menu-item-object-id'] = self::najdi( $polozka['stranka'], 'page' );
		} elseif ( ! empty( $polozka['externi'] ) ) {
			$data['menu-item-type']   = 'custom';
			$data['menu-item-url']    = $polozka['externi'];
			$data['menu-item-target'] = '_blank';
			$data['menu-item-xfn']    = 'noopener';
		} else {
			$data['menu-item-type'] = 'custom';
			$data['menu-item-url']  = home_url( $polozka['odkaz'] );
		}
		return (int) wp_update_nav_menu_item( $menu, 0, $data );
	}

	public static function krok_menu() {
		$nastaveni = self::obsah()['menu'];
		$menu      = wp_get_nav_menu_object( $nastaveni['nazev'] );
		$menu_id   = $menu ? (int) $menu->term_id : (int) wp_create_nav_menu( $nastaveni['nazev'] );
		if ( ! $menu_id ) {
			self::zprava( 'Menu se nepodařilo vytvořit.' );
			return 'ok';
		}
		if ( ! wp_get_nav_menu_items( $menu_id ) ) {
			$poradi = 1;
			foreach ( $nastaveni['polozky'] as $polozka ) {
				$rodic = self::pridej_polozku( $menu_id, $polozka, 0, $poradi++ );
				foreach ( $polozka['podpolozky'] ?? array() as $podpolozka ) {
					self::pridej_polozku( $menu_id, $podpolozka, $rodic, $poradi++ );
				}
			}
		}
		$umisteni                            = (array) get_theme_mod( 'nav_menu_locations', array() );
		$umisteni[ $nastaveni['umisteni'] ] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $umisteni );
		if ( 'medailon' !== get_stylesheet() ) {
			$mody                                          = (array) get_option( 'theme_mods_medailon', array() );
			$mody['nav_menu_locations']                    = (array) ( $mody['nav_menu_locations'] ?? array() );
			$mody['nav_menu_locations'][ $nastaveni['umisteni'] ] = $menu_id;
			update_option( 'theme_mods_medailon', $mody );
		}
		return 'ok';
	}

	public static function krok_doplneni() {
		$stranka = self::najdi( 'kontakt', 'page' );
		if ( ! $stranka ) {
			return 'ok';
		}
		$obsah = (string) get_post_field( 'post_content', $stranka );
		$puvodni = $obsah;
		$vzor  = '/<!-- wp:paragraph \{"className":"medailon-ceka-(formular|anketa)"\} -->.*?<!-- \/wp:paragraph -->/s';
		$obsah = preg_replace_callback(
			$vzor,
			function ( $shoda ) {
				return 'formular' === $shoda[1] ? self::blok_formulare() : self::blok_ankety();
			},
			$obsah
		);
		if ( $obsah !== $puvodni ) {
			wp_update_post(
				array(
					'ID'           => $stranka,
					'post_content' => wp_slash( $obsah ),
				)
			);
		}
		return false === strpos( $obsah, 'medailon-ceka-' ) ? 'ok' : 'ceka';
	}

	public static function krok_uklid() {
		$ukazky = array(
			array( 'ahoj-vsichni', 'post' ),
			array( 'ahoj-svete', 'post' ),
			array( 'hello-world', 'post' ),
			array( 'zkusebni-stranka', 'page' ),
			array( 'ukazkova-stranka', 'page' ),
			array( 'sample-page', 'page' ),
		);
		foreach ( $ukazky as $ukazka ) {
			$id = self::najdi( $ukazka[0], $ukazka[1] );
			if ( $id && ! get_post_meta( $id, self::META_ZDROJ, true ) ) {
				wp_trash_post( $id );
			}
		}
		return 'ok';
	}

	public static function krok_dokonceni() {
		flush_rewrite_rules( false );
		return 'ok';
	}
}
