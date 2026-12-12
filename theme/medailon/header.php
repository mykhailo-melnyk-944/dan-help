<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>document.documentElement.classList.replace('no-js', 'js');</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="preskocit" href="#obsah">Přeskočit na obsah</a>
<header class="hlavicka">
	<div class="hlavicka__vnitrek">
		<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php echo medailon_logo(); ?>
			<span class="logo__text">
				<span class="logo__nazev"><?php bloginfo( 'name' ); ?></span>
				<span class="logo__popis">Fanouškovský web o hrách CD PROJEKT RED</span>
			</span>
		</a>
		<button type="button" class="menu-prepinac" aria-expanded="false" aria-controls="hlavni-panel">
			<span class="menu-prepinac__ikona" aria-hidden="true"></span>
			<span class="menu-prepinac__text">Menu</span>
		</button>
		<div class="hlavni-panel" id="hlavni-panel">
			<nav class="navigace" aria-label="Hlavní menu">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'hlavni',
						'container'      => false,
						'menu_id'        => 'menu-hlavni',
						'menu_class'     => 'menu',
						'depth'          => 2,
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>
			<?php get_search_form(); ?>
		</div>
	</div>
</header>
<main id="obsah" class="obsah" tabindex="-1">
