<?php get_header(); ?>
<section class="clanek">
	<header class="clanek__hlavicka">
		<?php the_archive_title( '<h1 class="clanek__nadpis">', '</h1>' ); ?>
		<?php the_archive_description( '<div class="clanek__popis">', '</div>' ); ?>
	</header>
	<?php if ( ! medailon_karty_dotazu() ) : ?>
		<p class="nic-nenalezeno">V tomto archivu zatím nejsou žádné články.</p>
	<?php endif; ?>
</section>
<?php
get_footer();
