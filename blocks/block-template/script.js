// Frontend initialization
if (document.readyState === 'loading') {
	document.addEventListener('DOMContentLoaded', () => {
		// initLogoTicker();
	});
} else {
	// initLogoTicker();
}

// SCF/ACF editor preview initialization
if (window.acf) {
	// window.acf.addAction(
	// 	'render_block_preview/type=logo-ticker',
	// 	($block) => {
	// 		initLogoTicker($block[0]);
	// 	}
	// );
}