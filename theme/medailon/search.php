<?php get_header(); ?>
<section class="clanek">
	<header class="clanek__hlavicka">
		<h1 class="clanek__nadpis">Výsledky hledání: „<?php echo esc_html( get_search_query() ); ?>“</h1>
		<?php if ( have_posts() ) : ?>
			<p class="clanek__popis">Počet nalezených stránek a článků: <?php echo (int) $GLOBALS['wp_query']->found_posts; ?>.</p>
		<?php endif; ?>
	</header>
	<?php if ( ! medailon_karty_dotazu() ) : ?>
		<div class="nic-nenalezeno">
			<p>Je nám líto, ale pro „<?php echo esc_html( get_search_query() ); ?>“ jsme nic nenašli. Zkuste jiné slovo, třeba jméno postavy nebo název hry.</p>
			<?php get_search_form(); ?>
		</div>
	<?php endif; ?>
</section>
<?php
get_footer();
