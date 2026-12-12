<?php get_header(); ?>
<section class="clanek chyba-404">
	<header class="clanek__hlavicka">
		<p class="chyba-404__kod" aria-hidden="true">404</p>
		<h1 class="clanek__nadpis">Tahle stezka nikam nevede</h1>
	</header>
	<div class="obsah-clanku">
		<p class="perex">Medailon se ani nepohnul: na této adrese žádná stránka není. Možná ji odnesl utopenec do bažin Velenu, možná se ztratila v portálu, nebo se jen někdo překlepl v adrese. To se stává i nejlepším zaklínačům.</p>
		<p>Zaklínačské smysly doporučují tři cesty:</p>
		<ul>
			<li>vrátit se na <a href="<?php echo esc_url( home_url( '/' ) ); ?>">úvodní stránku</a>,</li>
			<li>podívat se, co je nového v <a href="<?php echo esc_url( home_url( '/novinky/' ) ); ?>">novinkách</a>,</li>
			<li>nebo stopu hledat sami:</li>
		</ul>
		<?php get_search_form(); ?>
	</div>
</section>
<?php
get_footer();
