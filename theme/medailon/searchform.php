<?php $medailon_id = wp_unique_id( 'hledat-' ); ?>
<form role="search" method="get" class="hledani" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="hledani__popisek" for="<?php echo esc_attr( $medailon_id ); ?>">Hledat na webu</label>
	<span class="hledani__radek">
		<input class="hledani__pole" type="search" id="<?php echo esc_attr( $medailon_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Např. Ciri" autocomplete="off">
		<button class="hledani__tlacitko" type="submit">Hledat</button>
	</span>
</form>
