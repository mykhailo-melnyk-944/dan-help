<?php

require_once '/wordpress/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/export.php';

const SASA_SLOZKA     = '/sasa/';
const SASA_SABLONA    = 'twentytwentyfive';
const SASA_ADRESA_OBR = 'https://raw.githubusercontent.com/mykhailo-melnyk-944/dan-help/main/sasa/obsah/obrazky';

final class Sestaveni_Webu {

	private $web;
	private $obrazky   = array();
	private $stranky   = array();
	private $formular  = 0;
	private $anketa    = 0;

	public function __construct() {
		$this->web = json_decode( file_get_contents( SASA_SLOZKA . 'obsah/web.json' ), true );
	}

	public function spust( $vystup ) {
		wp_set_current_user( 1 );
		$this->priprav_web();
		$this->nahraj_obrazky();
		$this->vytvor_formulare();
		$this->vytvor_stranky();
		$this->vytvor_prispevky();
		$this->vytvor_sablonu();
		$this->nastav_styly();
		$this->nastav_cteni();
		flush_rewrite_rules();
		if ( $vystup ) {
			$this->exportuj( $vystup );
		}
		return $this->souhrn();
	}

	private function priprav_web() {
		switch_theme( SASA_SABLONA );
		update_option( 'blogname', $this->web['nazev'] );
		update_option( 'blogdescription', $this->web['popis'] );
		update_option( 'timezone_string', 'Europe/Prague' );
		update_option( 'date_format', 'j. n. Y' );
		update_option( 'time_format', 'G:i' );
		update_option( 'permalink_structure', '/%postname%/' );
		$nase = array_merge( array_column( $this->web['stranky'], 'slug' ), array_column( $this->web['prispevky'], 'slug' ) );
		foreach ( get_posts( array( 'post_type' => array( 'post', 'page' ), 'post_status' => 'any', 'numberposts' => -1 ) ) as $stary ) {
			if ( ! in_array( $stary->post_name, $nase, true ) ) {
				wp_delete_post( $stary->ID, true );
			}
		}
		update_option( 'wp_page_for_privacy_policy', 0 );
		$this->posun_cislovani( 1000 );
	}

	private function posun_cislovani( $od ) {
		global $wpdb;
		if ( (int) $wpdb->get_var( "SELECT MAX(ID) FROM {$wpdb->posts}" ) >= $od ) {
			return;
		}
		$zarazka = wp_insert_post( array( 'import_id' => $od - 1, 'post_title' => 'zarazka', 'post_status' => 'draft', 'post_type' => 'post' ) );
		wp_delete_post( $zarazka, true );
		foreach ( get_comments( array( 'status' => 'all' ) ) as $komentar ) {
			wp_delete_comment( $komentar->comment_ID, true );
		}
	}

	private function najdi_prilohu( $soubor ) {
		$nalez = get_posts(
			array(
				'post_type'   => 'attachment',
				'post_status' => 'inherit',
				'meta_key'    => '_sasa_soubor',
				'meta_value'  => $soubor,
				'numberposts' => 1,
				'fields'      => 'ids',
			)
		);
		return $nalez ? (int) $nalez[0] : 0;
	}

	private function nahraj_obrazky() {
		foreach ( $this->web['galerie'] as $obrazky ) {
			foreach ( $obrazky as $obrazek ) {
				$id = $this->najdi_prilohu( $obrazek['soubor'] );
				if ( ! $id ) {
					$docasny = wp_tempnam( $obrazek['soubor'] );
					copy( SASA_SLOZKA . 'obsah/obrazky/' . $obrazek['soubor'], $docasny );
					$id = media_handle_sideload(
						array( 'name' => $obrazek['soubor'], 'tmp_name' => $docasny ),
						0,
						$obrazek['popisek'],
						array( 'post_excerpt' => $obrazek['popisek'] )
					);
					if ( is_wp_error( $id ) ) {
						throw new RuntimeException( $id->get_error_message() );
					}
					update_post_meta( $id, '_sasa_soubor', $obrazek['soubor'] );
				}
				update_post_meta( $id, '_wp_attachment_image_alt', $obrazek['alt'] );
				$this->obrazky[ $obrazek['soubor'] ] = (int) $id;
			}
		}
	}

	private function blok_galerie( $skupina ) {
		$casti = array();
		foreach ( $this->web['galerie'][ $skupina ] as $obrazek ) {
			$id       = $this->obrazky[ $obrazek['soubor'] ];
			$atributy = array(
				'lightbox'        => array( 'enabled' => true ),
				'id'              => $id,
				'sizeSlug'        => 'large',
				'linkDestination' => 'none',
			);
			$casti[]  = '<!-- wp:image ' . wp_json_encode( $atributy, JSON_UNESCAPED_SLASHES ) . " -->\n"
				. '<figure class="wp-block-image size-large"><img src="' . esc_url( wp_get_attachment_image_url( $id, 'large' ) ) . '" alt="' . esc_attr( $obrazek['alt'] ) . '" class="wp-image-' . $id . '"/>'
				. '<figcaption class="wp-element-caption">' . esc_html( $obrazek['popisek'] ) . "</figcaption></figure>\n"
				. '<!-- /wp:image -->';
		}
		return "<!-- wp:gallery {\"linkTo\":\"none\"} -->\n"
			. '<figure class="wp-block-gallery has-nested-images columns-default is-cropped">'
			. implode( "\n\n", $casti )
			. "</figure>\n<!-- /wp:gallery -->";
	}

	private function blok_shortcode( $kod ) {
		return "<!-- wp:shortcode -->\n" . $kod . "\n<!-- /wp:shortcode -->";
	}

	private function vytvor_formulare() {
		if ( ! class_exists( 'Forminator_API' ) ) {
			throw new RuntimeException( 'Forminator není aktivní.' );
		}
		$this->formular = $this->vytvor_formular();
		$this->anketa   = $this->vytvor_anketu();
	}

	private function vytvor_formular() {
		$nastaveni = $this->web['formular'];
		foreach ( Forminator_API::get_forms() as $existujici ) {
			if ( $existujici->name === $nastaveni['nazev'] || ( isset( $existujici->settings['formName'] ) && $existujici->settings['formName'] === $nastaveni['nazev'] ) ) {
				return (int) $existujici->id;
			}
		}
		$moznosti = array();
		foreach ( $nastaveni['temata'] as $poradi => $tema ) {
			$moznosti[] = array( 'label' => $tema, 'value' => $tema, 'limit' => '', 'key' => 'tema-' . ( $poradi + 1 ) );
		}
		$pole  = array(
			array( 'element_id' => 'name-1', 'type' => 'name', 'cols' => '12', 'required' => 'true', 'field_label' => 'Jméno', 'placeholder' => 'Např. Jan Novák', 'required_message' => 'Vyplňte prosím jméno.' ),
			array( 'element_id' => 'email-1', 'type' => 'email', 'cols' => '12', 'required' => 'true', 'validation' => true, 'field_label' => 'E-mail', 'placeholder' => 'jmeno@example.cz', 'required_message' => 'Vyplňte prosím e-mail.', 'validation_message' => 'Zadejte platnou e-mailovou adresu.' ),
			array( 'element_id' => 'select-1', 'type' => 'select', 'cols' => '12', 'required' => 'true', 'value_type' => 'single', 'field_label' => 'Téma', 'placeholder' => 'Vyberte téma', 'options' => $moznosti, 'required_message' => 'Vyberte prosím téma.' ),
			array( 'element_id' => 'textarea-1', 'type' => 'textarea', 'cols' => '12', 'required' => 'true', 'input_type' => 'paragraph', 'field_label' => 'Zpráva', 'placeholder' => 'Co nám chcete napsat?', 'required_message' => 'Napište prosím zprávu.' ),
			array( 'element_id' => 'gdprcheckbox-1', 'type' => 'gdprcheckbox', 'cols' => '12', 'required' => 'true', 'field_label' => 'Souhlas', 'gdpr_description' => 'Souhlasím se zpracováním osobních údajů podle stránky <a href="/zdroje/">Zdroje a info</a>.', 'required_message' => 'Bez souhlasu nemůžeme zprávu přijmout.' ),
		);
		$obaly = array();
		foreach ( $pole as $poradi => $jedno ) {
			$obaly[] = array( 'wrapper_id' => 'wrapper-' . ( 2000 + $poradi ) . '-msc', 'fields' => array( $jedno ) );
		}
		$id = Forminator_API::add_form(
			$nastaveni['nazev'],
			$obaly,
			array(
				'formName'                => $nastaveni['nazev'],
				'form-style'              => 'none',
				'honeypot'                => 'true',
				'custom_sequence_enabled' => false,
				'enable-ajax'             => 'true',
				'store_submissions'       => '1',
				'submission-behaviour'    => 'behaviour-thankyou',
				'thankyou-message'        => $nastaveni['hlaska'],
				'autoclose'               => '',
				'use-custom-submit'       => 'true',
				'custom-submit-text'      => 'Odeslat zprávu',
				'submitData'              => array( 'custom-submit-text' => 'Odeslat zprávu' ),
				'validation-inline'       => '1',
			)
		);
		if ( is_wp_error( $id ) ) {
			throw new RuntimeException( $id->get_error_message() );
		}
		return (int) $id;
	}

	private function vytvor_anketu() {
		$nastaveni = $this->web['anketa'];
		foreach ( Forminator_API::get_polls() as $existujici ) {
			if ( $existujici->name === $nastaveni['nazev'] || ( isset( $existujici->settings['formName'] ) && $existujici->settings['formName'] === $nastaveni['nazev'] ) ) {
				return (int) $existujici->id;
			}
		}
		$odpovedi = array();
		foreach ( $nastaveni['moznosti'] as $poradi => $moznost ) {
			$odpovedi[] = array( 'element_id' => 'answer-' . ( $poradi + 1 ), 'title' => $moznost );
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
			throw new RuntimeException( $id->get_error_message() );
		}
		return (int) $id;
	}

	private function priprav_obsah( $cesta ) {
		$html = file_get_contents( SASA_SLOZKA . 'obsah/' . $cesta );
		$html = preg_replace_callback(
			'/\{\{GALERIE:([a-z]+)\}\}/',
			function ( $shoda ) {
				return $this->blok_galerie( $shoda[1] );
			},
			$html
		);
		$html = str_replace( '{{FORMULAR}}', $this->blok_shortcode( '[forminator_form id="' . $this->formular . '"]' ), $html );
		$html = str_replace( '{{ANKETA}}', $this->blok_shortcode( '[forminator_poll id="' . $this->anketa . '"]' ), $html );
		return trim( $html );
	}

	private function uloz( $typ, $slug, $titulek, $obsah, $navic = array() ) {
		$existujici = get_page_by_path( $slug, OBJECT, $typ );
		$data       = array_merge(
			array(
				'post_type'    => $typ,
				'post_name'    => $slug,
				'post_title'   => $titulek,
				'post_content' => wp_slash( $obsah ),
				'post_status'  => 'publish',
			),
			$navic
		);
		if ( $existujici ) {
			$data['ID'] = $existujici->ID;
			return (int) wp_update_post( $data, true );
		}
		return (int) wp_insert_post( $data, true );
	}

	private function vytvor_stranky() {
		foreach ( $this->web['stranky'] as $poradi => $stranka ) {
			$this->stranky[ $stranka['slug'] ] = $this->uloz( 'page', $stranka['slug'], $stranka['titulek'], $this->priprav_obsah( 'stranky/' . $stranka['soubor'] ), array( 'menu_order' => $poradi ) );
		}
	}

	private function vytvor_prispevky() {
		$kategorie = array();
		foreach ( $this->web['kategorie'] as $jedna ) {
			$term = term_exists( $jedna['slug'], 'category' );
			if ( ! $term ) {
				$term = wp_insert_term( $jedna['nazev'], 'category', array( 'slug' => $jedna['slug'] ) );
			}
			$kategorie[ $jedna['slug'] ] = (int) $term['term_id'];
		}
		$vychozi = get_term_by( 'slug', 'nezarazene', 'category' ) ?: get_term_by( 'slug', 'uncategorized', 'category' );
		if ( $vychozi ) {
			update_option( 'default_category', $kategorie['my-summer-car'] );
			wp_delete_term( $vychozi->term_id, 'category' );
		}
		foreach ( $this->web['prispevky'] as $prispevek ) {
			$id = $this->uloz(
				'post',
				$prispevek['slug'],
				$prispevek['titulek'],
				$this->priprav_obsah( 'prispevky/' . $prispevek['soubor'] ),
				array(
					'post_date'     => $prispevek['datum'],
					'post_date_gmt' => get_gmt_from_date( $prispevek['datum'] ),
					'post_category' => array( $kategorie[ $prispevek['kategorie'] ] ),
				)
			);
			wp_set_post_tags( $id, $prispevek['stitky'], false );
		}
	}

	private function odkaz_menu( $polozka, $nejvyssi ) {
		$atributy = array( 'label' => $polozka['nazev'], 'url' => $polozka['url'], 'kind' => 'custom' );
		if ( ! empty( $polozka['externi'] ) ) {
			$atributy['opensInNewTab'] = true;
			$atributy['rel']           = 'noopener';
		}
		if ( $nejvyssi ) {
			$atributy['isTopLevelLink'] = true;
		}
		$json = wp_json_encode( $atributy, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
		if ( empty( $polozka['podmenu'] ) ) {
			return '<!-- wp:navigation-link ' . $json . ' /-->';
		}
		$vnorene = array();
		foreach ( $polozka['podmenu'] as $podpolozka ) {
			$vnorene[] = $this->odkaz_menu( $podpolozka, false );
		}
		unset( $atributy['isTopLevelLink'] );
		$atributy['isTopLevelItem'] = true;
		$json = wp_json_encode( $atributy, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
		return '<!-- wp:navigation-submenu ' . $json . " -->\n" . implode( "\n", $vnorene ) . "\n<!-- /wp:navigation-submenu -->";
	}

	private function navigace( $polozky, $atributy ) {
		$casti = array();
		foreach ( $polozky as $polozka ) {
			$casti[] = $this->odkaz_menu( $polozka, true );
		}
		return '<!-- wp:navigation ' . wp_json_encode( $atributy, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . " -->\n" . implode( "\n", $casti ) . "\n<!-- /wp:navigation -->";
	}

	private function uloz_sablonu( $typ, $slug, $titulek, $obsah, $oblast = '' ) {
		$existujici = get_posts(
			array(
				'post_type'   => $typ,
				'name'        => $slug,
				'post_status' => 'any',
				'numberposts' => 1,
				'tax_query'   => array( array( 'taxonomy' => 'wp_theme', 'field' => 'name', 'terms' => SASA_SABLONA ) ),
			)
		);
		$data = array(
			'post_type'    => $typ,
			'post_name'    => $slug,
			'post_title'   => $titulek,
			'post_content' => wp_slash( $obsah ),
			'post_status'  => 'publish',
			'tax_input'    => array( 'wp_theme' => array( SASA_SABLONA ) ),
		);
		if ( $existujici ) {
			$data['ID'] = $existujici[0]->ID;
			$id         = wp_update_post( $data, true );
		} else {
			$id = wp_insert_post( $data, true );
		}
		wp_set_post_terms( $id, array( SASA_SABLONA ), 'wp_theme' );
		if ( $oblast ) {
			wp_set_post_terms( $id, array( $oblast ), 'wp_template_part_area' );
		}
	}

	private function vytvor_sablonu() {
		$stranky_webu = array();
		foreach ( $this->web['menu'] as $polozka ) {
			if ( empty( $polozka['externi'] ) ) {
				foreach ( empty( $polozka['podmenu'] ) ? array( $polozka ) : $polozka['podmenu'] as $jedna ) {
					$stranky_webu[] = array( 'nazev' => $jedna['nazev'], 'url' => $jedna['url'] );
				}
			}
		}
		$stranky_webu[] = array( 'nazev' => 'Zdroje a info', 'url' => '/zdroje/' );
		$venku          = end( $this->web['menu'] )['podmenu'];

		$hlavni = $this->navigace(
			$this->web['menu'],
			array(
				'ariaLabel'             => 'Hlavní menu',
				'overlayBackgroundColor' => 'contrast',
				'overlayTextColor'      => 'base',
				'layout'                => array( 'type' => 'flex', 'justifyContent' => 'right', 'flexWrap' => 'wrap' ),
			)
		);
		$paticka_stranky = $this->navigace(
			$stranky_webu,
			array( 'ariaLabel' => 'Stránky webu', 'overlayMenu' => 'never', 'layout' => array( 'type' => 'flex', 'orientation' => 'vertical' ) )
		);
		$paticka_ven = $this->navigace(
			$venku,
			array( 'ariaLabel' => 'Odkazy ven', 'overlayMenu' => 'never', 'layout' => array( 'type' => 'flex', 'orientation' => 'vertical' ) )
		);
		$slozka    = SASA_SLOZKA . 'obsah/sablona/';
		$hlavicka  = str_replace( '{{NAVIGACE}}', $hlavni, file_get_contents( $slozka . 'header.html' ) );
		$paticka   = str_replace(
			array( '{{NAVIGACE_PATICKA_STRANKY}}', '{{NAVIGACE_PATICKA_VEN}}' ),
			array( $paticka_stranky, $paticka_ven ),
			file_get_contents( $slozka . 'footer.html' )
		);
		$this->uloz_sablonu( 'wp_template_part', 'header', 'Záhlaví', trim( $hlavicka ), 'header' );
		$this->uloz_sablonu( 'wp_template_part', 'footer', 'Zápatí', trim( $paticka ), 'footer' );
		$this->uloz_sablonu( 'wp_template', '404', 'Stránka nenalezena', trim( file_get_contents( $slozka . '404.html' ) ) );
	}

	private function nastav_styly() {
		$slozka = SASA_SLOZKA . 'obsah/sablona/';
		$styly  = json_decode( file_get_contents( $slozka . 'styly.json' ), true );
		$styly['styles']['css'] = trim( file_get_contents( $slozka . 'dodatecne.css' ) );
		$id = WP_Theme_JSON_Resolver::get_user_global_styles_post_id();
		wp_update_post(
			array(
				'ID'           => $id,
				'post_content' => wp_slash( wp_json_encode( $styly, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) ),
			)
		);
		WP_Theme_JSON_Resolver::clean_cached_data();
	}

	private function nastav_cteni() {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $this->stranky[ $this->web['uvodni_stranka'] ] );
		update_option( 'page_for_posts', $this->stranky[ $this->web['stranka_prispevku'] ] );
		update_option( 'posts_per_page', 6 );
	}

	private function exportuj( $vystup ) {
		ob_start();
		export_wp( array( 'content' => 'all' ) );
		$xml      = ob_get_clean();
		$nahrane  = wp_get_upload_dir();
		$xml      = preg_replace( '#' . preg_quote( $nahrane['baseurl'], '#' ) . '/\d{4}/\d{2}#', SASA_ADRESA_OBR, $xml );
		if ( ! is_dir( dirname( $vystup ) ) ) {
			mkdir( dirname( $vystup ), 0777, true );
		}
		file_put_contents( $vystup, $xml );
	}

	private function souhrn() {
		return array(
			'stranky'  => $this->stranky,
			'obrazky'  => $this->obrazky,
			'formular' => $this->formular,
			'anketa'   => $this->anketa,
			'adresa'   => home_url( '/' ),
		);
	}
}

$sasa_souhrn = ( new Sestaveni_Webu() )->spust( getenv( 'SASA_EXPORT' ) ?: ( defined( 'SASA_EXPORT' ) ? SASA_EXPORT : '' ) );
file_put_contents( SASA_SLOZKA . 'local/posledni-sestaveni.json', wp_json_encode( $sasa_souhrn, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) );
