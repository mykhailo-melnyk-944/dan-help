(() => {
	const menuPrepinac = document.querySelector('.menu-prepinac');
	const panel = document.getElementById('hlavni-panel');
	const podmenuPrepinace = Array.from(document.querySelectorAll('.podmenu-prepinac'));

	const nastavPodmenu = (tlacitko, otevrit) => {
		tlacitko.setAttribute('aria-expanded', String(otevrit));
		tlacitko.parentElement.classList.toggle('je-otevrene', otevrit);
	};

	const zavriPodmenu = (krome) => {
		podmenuPrepinace.forEach((tlacitko) => {
			if (tlacitko !== krome) {
				nastavPodmenu(tlacitko, false);
			}
		});
	};

	const nastavMenu = (otevrit) => {
		if (!menuPrepinac || !panel) {
			return;
		}
		menuPrepinac.setAttribute('aria-expanded', String(otevrit));
		panel.classList.toggle('je-otevreny', otevrit);
	};

	if (menuPrepinac && panel) {
		menuPrepinac.addEventListener('click', () => {
			nastavMenu(menuPrepinac.getAttribute('aria-expanded') !== 'true');
		});
	}

	podmenuPrepinace.forEach((tlacitko) => {
		tlacitko.addEventListener('click', () => {
			const otevrit = tlacitko.getAttribute('aria-expanded') !== 'true';
			zavriPodmenu(tlacitko);
			nastavPodmenu(tlacitko, otevrit);
		});
	});

	document.addEventListener('keydown', (udalost) => {
		if (udalost.key !== 'Escape') {
			return;
		}
		const otevrene = podmenuPrepinace.find((tlacitko) => tlacitko.parentElement.contains(document.activeElement));
		zavriPodmenu(null);
		if (otevrene) {
			otevrene.focus();
		} else if (menuPrepinac && menuPrepinac.getAttribute('aria-expanded') === 'true') {
			nastavMenu(false);
			menuPrepinac.focus();
		}
	});

	document.addEventListener('click', (udalost) => {
		if (!udalost.target.closest('.navigace')) {
			zavriPodmenu(null);
		}
	});

	const nahoru = document.querySelector('.nahoru');
	if (nahoru) {
		const aktualizuj = () => {
			nahoru.classList.toggle('je-videt', window.scrollY > 600);
		};
		window.addEventListener('scroll', aktualizuj, { passive: true });
		aktualizuj();
		nahoru.addEventListener('click', (udalost) => {
			udalost.preventDefault();
			const plynule = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
			window.scrollTo({ top: 0, behavior: plynule ? 'smooth' : 'auto' });
			const obsah = document.getElementById('obsah');
			if (obsah) {
				obsah.focus({ preventScroll: true });
			}
		});
	}
})();
