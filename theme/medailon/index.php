<?php get_header(); ?>
<section class="clanek">
	<header class="clanek__hlavicka">
		<h1 class="clanek__nadpis"><?php echo esc_html( wp_get_document_title() ); ?></h1>
	</header>
	<?php if ( ! medailon_karty_dotazu() ) : ?>
		<p class="nic-nenalezeno">Nic tu zatím není.</p>
	<?php endif; ?>
</section>
<?php
get_footer();
