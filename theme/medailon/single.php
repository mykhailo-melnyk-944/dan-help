<?php
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'clanek clanek--prispevek' ); ?>>
		<header class="clanek__hlavicka">
			<p class="clanek__meta">
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				<span class="clanek__kategorie"><?php the_category( ', ' ); ?></span>
			</p>
			<?php the_title( '<h1 class="clanek__nadpis">', '</h1>' ); ?>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="clanek__obrazek">
				<?php the_post_thumbnail( 'large' ); ?>
			</figure>
		<?php endif; ?>
		<div class="obsah-clanku">
			<?php the_content(); ?>
		</div>
		<footer class="clanek__paticka">
			<?php the_tags( '<p class="stitky"><span class="stitky__nadpis">Štítky:</span> ', ' ', '</p>' ); ?>
		</footer>
	</article>
	<?php
	the_post_navigation(
		array(
			'prev_text'          => '<span class="navigace-clanku__smer">Předchozí článek</span> %title',
			'next_text'          => '<span class="navigace-clanku__smer">Další článek</span> %title',
			'screen_reader_text' => 'Další články',
			'aria_label'         => 'Další články',
			'class'              => 'navigace-clanku',
		)
	);
endwhile;
get_footer();
