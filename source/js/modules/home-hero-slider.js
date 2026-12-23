
import Swiper from 'swiper';
import { Autoplay, EffectFade, Navigation, Pagination } from 'swiper/modules';

export function initHomeHeroSlider() {
	const bannerSlider = document.querySelector('.page-banner .hero-slider');

	if (!bannerSlider) {
		return;
	}

	const slides = bannerSlider.querySelectorAll('.swiper-slide');
	const delay = parseFloat(bannerSlider.dataset.delay) || 5;

	function pauseAndRestartAllVideos() {
		const videos = bannerSlider.querySelectorAll('.swiper-slide video');

		videos.forEach((video) => {
			video.pause();
			video.currentTime = 0;
		});
	}

	function playVideoInActiveSlide() {
		const activeVideo = bannerSlider.querySelector('.swiper-slide-active video');

		if (!activeVideo) {
			return;
		}

		const playPromise = activeVideo.play();

		if (playPromise !== undefined) {
			playPromise.catch((error) => {
				console.warn('Video autoplay prevented:', error);
			});
		}
	}

	if (slides.length <= 1) {
		bannerSlider.style.opacity = '1';

		const video = bannerSlider.querySelector('video');

		if (video) {
			video.play().catch(() => {});
		}

		return;
	}

	return new Swiper(bannerSlider, {
		modules: [Autoplay, EffectFade, Navigation, Pagination],
		loop: true,
		slidesPerView: 1,
		speed: 500,
		spaceBetween: 0,
		effect: 'fade',
		// autoplay: {
		// 	delay: delay * 1000,
		// 	disableOnInteraction: false
		// },
		// pagination: {
		// 	el: bannerSlider.querySelector('.swiper-pagination'),
		// 	clickable: true
		// },
		navigation: {
			nextEl: bannerSlider.querySelector('.swiper-button-next'),
			prevEl: bannerSlider.querySelector('.swiper-button-prev')
		},
		on: {
			init() {
				playVideoInActiveSlide();
			},
			transitionStart() {
				pauseAndRestartAllVideos();
				playVideoInActiveSlide();
			}
		}
	});
}
