<?php
get_header();
while ( have_posts() ) :
	the_post();
	list( $medailon_uvod, $medailon_zbytek ) = medailon_bloky_stranky( get_the_content() );
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'uvodni-stranka' ); ?>>
		<header class="hero">
			<div class="hero__vnitrek">
				<div class="hero__medailon" aria-hidden="true"><?php echo medailon_logo(); ?></div>
				<p class="hero__stitek">Neoficiální fanouškovský web</p>
				<h1 class="hero__nadpis"><?php bloginfo( 'name' ); ?><span class="hero__podnadpis">Svět her CD PROJEKT RED</span></h1>
				<?php echo $medailon_uvod; ?>
			</div>
		</header>
		<div class="obsah-clanku">
			<?php echo $medailon_zbytek; ?>
		</div>
	</article>
	<?php
endwhile;
get_footer();
