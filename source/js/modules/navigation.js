/**
 * Navigation
 *
 * Handles toggling the navigation menu for small screens
 * and enables keyboard and touch navigation for dropdown menus.
 */

export function initNavigation() {
	const siteNavigation = document.getElementById('site-navigation');

	if (!siteNavigation) return;

	const button = siteNavigation.querySelector('button');
	const menu = siteNavigation.querySelector('ul');

	if (!button) return;

	// Hide toggle button if the menu doesn't exist.
	if (!menu) {
		button.style.display = 'none';
		return;
	}

	menu.classList.add('nav-menu');

	/**
	 * Open or close mobile navigation.
	 */
	function toggleMenu() {
		const isOpen = siteNavigation.classList.toggle('toggled');

		button.setAttribute('aria-expanded', String(isOpen));
	}

	/**
	 * Close mobile navigation.
	 */
	function closeMenu() {
		siteNavigation.classList.remove('toggled');
		button.setAttribute('aria-expanded', 'false');
	}

	button.addEventListener('click', toggleMenu);

	// Close navigation when clicking outside.
	document.addEventListener('click', event => {
		if (!siteNavigation.contains(event.target)) {
			closeMenu();
		}
	});

	// Close navigation with Escape.
	document.addEventListener('keydown', event => {
		if (event.key === 'Escape' && siteNavigation.classList.contains('toggled')) {
			closeMenu();
			button.focus();
		}
	});

	/**
	 * Handle focus and touch interactions on dropdown menus.
	 */
	function toggleFocus(event) {
		if (event.type === 'focus' || event.type === 'blur') {
			let element = event.currentTarget;

			while (element && element !== menu) {
				if (element.tagName === 'LI') {
					element.classList.toggle('focus');
				}

				element = element.parentElement;
			}
		}

		if (event.type === 'touchstart') {
			const menuItem = event.currentTarget.parentElement;

			if (!menuItem) return;

			event.preventDefault();

			// Close sibling dropdowns.
			Array.from(menuItem.parentElement.children).forEach(item => {
				if (item !== menuItem) {
					item.classList.remove('focus');
				}
			});

			menuItem.classList.toggle('focus');
		}
	}

	const links = menu.querySelectorAll('a');

	const linksWithChildren = menu.querySelectorAll(
		'.menu-item-has-children > a, .page_item_has_children > a'
	);

	links.forEach(link => {
		link.addEventListener('focus', toggleFocus);
		link.addEventListener('blur', toggleFocus);
	});

	linksWithChildren.forEach(link => {
		link.addEventListener('touchstart', toggleFocus, { passive: false });
	});
}