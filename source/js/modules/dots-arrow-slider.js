
import Swiper from 'swiper';
import { Autoplay, Navigation, Pagination } from 'swiper/modules';

export function initDotsArrowSlider() {
	const sliders = document.querySelectorAll('.dots-arrow-slider');

	sliders.forEach((slider) => {
		const slides = slider.querySelectorAll('.swiper-slide');

		if (slides.length <= 1) {
			slider.style.opacity = '1';
			return;
		}

		const delay = parseFloat(slider.dataset.delay);
		const autoplayDelay = Number.isFinite(delay) && delay > 0
			? delay * 1000
			: 5000;

		new Swiper(slider, {
			modules: [Autoplay, Navigation, Pagination],
			loop: true,
			slidesPerView: 1,
			speed: 500,
			spaceBetween: 0,
			autoplay: {
				delay: autoplayDelay,
				disableOnInteraction: false
			},
			pagination: {
				el: slider.querySelector('.swiper-pagination'),
				clickable: true
			},
			navigation: {
				nextEl: slider.querySelector('.swiper-button-next'),
				prevEl: slider.querySelector('.swiper-button-prev')
			}
		});
	});
}
