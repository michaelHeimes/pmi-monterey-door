
/**
 * Accessible mobile off-canvas navigation.
 *
 * Features:
 * - Native dialog for focus trapping and accessibility
 * - Multiple menu triggers
 * - Escape key closes the menu
 * - Click outside to close
 * - Focus returns to the original trigger
 * - Accessible expandable submenus
 * - Automatically closes at desktop breakpoint
 */

export function initOffcanvas() {
	const dialog = document.getElementById('mobile-offcanvas');

	if (!dialog || typeof dialog.showModal !== 'function') {
		return;
	}

	const triggers = document.querySelectorAll('[data-offcanvas-open]');
	const closeButton = dialog.querySelector('[data-offcanvas-close]');
	const nav = dialog.querySelector('.offcanvas-nav');

	// Match your xlarge breakpoint (1200px).
	const desktopQuery = window.matchMedia('(min-width: 1200px)');

	let lastTrigger = null;
	
	
	/**
	 * Return focusable elements currently available inside the dialog.
	 */
	function getFocusableElements() {
		const selector = [
			'a[href]',
			'button:not([disabled])',
			'input:not([disabled])',
			'select:not([disabled])',
			'textarea:not([disabled])',
			'[tabindex]:not([tabindex="-1"])'
		].join(', ');
	
		return Array.from(dialog.querySelectorAll(selector)).filter(element => {
			return !element.closest('[inert]') &&
				!element.closest('[hidden]') &&
				element.getClientRects().length > 0 &&
				getComputedStyle(element).visibility !== 'hidden' &&
				element.tabIndex >= 0;
		});
	}
	
	/**
	 * Keep Tab and Shift+Tab inside the off-canvas.
	 */
	dialog.addEventListener('keydown', event => {
		if (event.key !== 'Tab' || !dialog.open) {
			return;
		}
	
		const focusable = getFocusableElements();
	
		if (!focusable.length) {
			event.preventDefault();
			dialog.focus();
			return;
		}
	
		const first = focusable[0];
		const last = focusable[focusable.length - 1];
		const active = document.activeElement;
	
		if (event.shiftKey) {
			if (active === first || !dialog.contains(active)) {
				event.preventDefault();
				last.focus();
			}
		} else {
			if (active === last || !dialog.contains(active)) {
				event.preventDefault();
				first.focus();
			}
		}
	});


	if (!nav || !closeButton) {
		return;
	}

	/**
	 * Initialize expandable submenus.
	 *
	 * Keep the parent link clickable and add a separate
	 * button to expand/collapse its submenu.
	 */
	
	/**
	 * Initialize expandable submenus.
	 */
	nav.querySelectorAll(
		'.menu-item-has-children, .page_item_has_children'
	).forEach((item, index) => {
		const submenu = Array.from(item.children).find(child =>
			child.matches('ul.sub-menu, ul.children')
		);
	
		const link = Array.from(item.children).find(child =>
			child.matches('a')
		);
	
		if (!submenu || !link) {
			return;
		}
	
		const submenuId = `offcanvas-submenu-${index}`;
	
		submenu.id = submenuId;
	
		const toggle = document.createElement('button');
	
		toggle.type = 'button';
		toggle.className = 'submenu-toggle';
	
		toggle.setAttribute('aria-expanded', 'false');
		toggle.setAttribute('aria-controls', submenuId);
		toggle.setAttribute(
			'aria-label',
			`Expand submenu for ${link.textContent.trim()}`
		);
	
		toggle.innerHTML = `
			<span class="submenu-chevron" aria-hidden="true">
				<svg xmlns="http://www.w3.org/2000/svg" width="29.156" height="18.004" viewBox="0 0 29.156 18.004"><path d="M25.73 0 14.578 11.128 3.426 0 0 3.426 14.578 18 29.156 3.426Z" fill="currentColor"/></svg>
			</span>
		`;
	
		link.insertAdjacentElement('afterend', toggle);
	
		// Initially collapsed.
		submenu.style.height = '0px';
		submenu.style.overflow = 'hidden';
		submenu.setAttribute('inert', '');
		
		toggle.addEventListener('click', () => {
			const isOpening = toggle.getAttribute('aria-expanded') !== 'true';
		
			toggle.setAttribute('aria-expanded', String(isOpening));
		
			if (isOpening) {
				submenu.removeAttribute('inert');
				submenu.style.height = `${submenu.scrollHeight}px`;
			} else {
				submenu.style.height = `${submenu.scrollHeight}px`;
		
				requestAnimationFrame(() => {
					submenu.style.height = '0px';
				});
		
				submenu.setAttribute('inert', '');
			}
		});
		
		submenu.addEventListener('transitionend', event => {
			if (event.propertyName !== 'height') {
				return;
			}
		
			if (toggle.getAttribute('aria-expanded') === 'true') {
				submenu.style.height = 'auto';
			}
		});
	});


	/**
	 * Open the off-canvas menu.
	 */
	function openOffcanvas(event) {
		if (desktopQuery.matches || dialog.open) {
			return;
		}

		lastTrigger = event.currentTarget;

		dialog.showModal();

		closeButton.focus();

		triggers.forEach(trigger => {
			trigger.setAttribute('aria-expanded', 'true');
		});

		document.body.classList.add('offcanvas-open');
	}

	/**
	 * Close the off-canvas menu.
	 */
	function closeOffcanvas() {
		if (dialog.open) {
			dialog.close();
		}
	}

	/**
	 * Register all menu toggle buttons.
	 */
	triggers.forEach(trigger => {
		trigger.setAttribute('aria-expanded', 'false');

		trigger.addEventListener('click', openOffcanvas);
	});

	/**
	 * Close button.
	 */
	closeButton.addEventListener('click', closeOffcanvas);

	/**
	 * Close when clicking the backdrop.
	 */
	dialog.addEventListener('click', event => {
		if (event.target !== dialog) {
			return;
		}

		const bounds = dialog.getBoundingClientRect();

		const clickedInside =
			event.clientX >= bounds.left &&
			event.clientX <= bounds.right &&
			event.clientY >= bounds.top &&
			event.clientY <= bounds.bottom;

		if (!clickedInside) {
			closeOffcanvas();
		}
	});

	/**
	 * Reset state and restore focus when closed.
	 *
	 * This also runs when the user presses Escape.
	 */
	dialog.addEventListener('close', () => {
		triggers.forEach(trigger => {
			trigger.setAttribute('aria-expanded', 'false');
		});
	
		document.body.classList.remove('offcanvas-open');
	
		if (
			lastTrigger &&
			lastTrigger.isConnected &&
			!desktopQuery.matches
		) {
			lastTrigger.focus();
		}
	
		lastTrigger = null;
	});

	/**
	 * Close the mobile menu when switching
	 * to the desktop breakpoint.
	 */
	desktopQuery.addEventListener('change', event => {
		if (event.matches) {
			closeOffcanvas();
		}
	});
}
