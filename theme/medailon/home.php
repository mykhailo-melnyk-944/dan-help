<?php
get_header();
$medailon_stranka = (int) get_option( 'page_for_posts' );
?>
<section class="clanek">
	<header class="clanek__hlavicka">
		<h1 class="clanek__nadpis"><?php echo esc_html( $medailon_stranka ? get_the_title( $medailon_stranka ) : 'Novinky' ); ?></h1>
	</header>
	<?php if ( $medailon_stranka ) : ?>
		<div class="obsah-clanku">
			<?php echo apply_filters( 'the_content', get_post_field( 'post_content', $medailon_stranka ) ); ?>
		</div>
	<?php endif; ?>
	<?php if ( ! medailon_karty_dotazu() ) : ?>
		<p class="nic-nenalezeno">Zatím tu nejsou žádné články.</p>
	<?php endif; ?>
</section>
<?php
get_footer();
