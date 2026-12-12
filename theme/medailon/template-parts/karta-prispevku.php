<article id="post-<?php the_ID(); ?>" <?php post_class( 'karta-prispevku' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="karta-prispevku__obrazek" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'medailon-karta', array( 'alt' => '' ) ); ?>
		</a>
	<?php endif; ?>
	<div class="karta-prispevku__text">
		<?php if ( 'post' === get_post_type() ) : ?>
			<p class="karta-prispevku__meta">
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			</p>
		<?php endif; ?>
		<h2 class="karta-prispevku__nadpis"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p class="karta-prispevku__vytah"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<a class="karta-prispevku__dal" href="<?php the_permalink(); ?>">Číst dál<span class="screen-reader-text">: <?php the_title(); ?></span></a>
	</div>
</article>
