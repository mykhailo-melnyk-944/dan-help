<?php
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'clanek' ); ?>>
		<header class="clanek__hlavicka">
			<?php the_title( '<h1 class="clanek__nadpis">', '</h1>' ); ?>
		</header>
		<div class="obsah-clanku">
			<?php the_content(); ?>
		</div>
	</article>
	<?php
endwhile;
get_footer();
