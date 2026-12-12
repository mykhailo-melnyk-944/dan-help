</main>
<footer class="paticka">
	<div class="paticka__vnitrek">
		<div class="paticka__znacka">
			<a class="logo logo--paticka" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php echo medailon_logo(); ?>
				<span class="logo__nazev"><?php bloginfo( 'name' ); ?></span>
			</a>
			<p class="prohlaseni">Toto je neoficiální fanouškovské dílo, které není schváleno ani podporováno společností CD PROJEKT RED.</p>
		</div>
		<nav class="paticka__navigace" aria-label="Odkazy v patičce">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'hlavni',
					'container'      => false,
					'menu_id'        => 'menu-paticka',
					'menu_class'     => 'menu-paticka',
					'depth'          => 2,
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>
		<p class="paticka__autor">
			Školní projekt MSI3 – <?php echo esc_html( medailon_autor() ); ?>, 2026
			· <a href="<?php echo esc_url( home_url( '/zdroje/' ) ); ?>">Zdroje a info</a>
			· <a href="<?php echo esc_url( home_url( '/zdroje/#ochrana-udaju' ) ); ?>">Ochrana osobních údajů</a>
		</p>
	</div>
	<a class="nahoru" href="#">
		<span aria-hidden="true">↑</span> Nahoru
	</a>
</footer>
<?php wp_footer(); ?>
</body>
</html>
