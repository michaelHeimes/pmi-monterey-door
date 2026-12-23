import Swiper from 'swiper';
import { Autoplay, FreeMode } from 'swiper/modules';

export function initLogoTicker() {
	const tickers = document.querySelectorAll('.logo-ticker');

	tickers.forEach((ticker) => {
		const slides = ticker.querySelectorAll('.swiper-slide');

		if (slides.length <= 1) return;

		new Swiper(ticker, {
			modules: [Autoplay, FreeMode],
			loop: true,
			slidesPerView: 'auto',
			spaceBetween: 40,
			speed: 6000,
			allowTouchMove: false,
			freeMode: {
				enabled: true,
				momentum: false
			},
			autoplay: {
				delay: 0,
				disableOnInteraction: false,
				pauseOnMouseEnter: false
			}
		});
	});
}