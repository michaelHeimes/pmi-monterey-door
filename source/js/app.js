// import $ from 'jquery';

// --- Third Party & Modules ---
import 'what-input';
import { initNavigation } from './modules/navigation.js';
import { initOffcanvas } from './modules/offcanvas.js';
import { initHomeHeroSlider } from './modules/home-hero-slider.js';
import { initLogoTicker } from './modules/logo-ticker.js';
import emptyParentLinks from './modules/empty-parent-links.js';
import hasScrolled from './modules/has-scrolled.js';
import headerHeight from './modules/header-height.js';
import { initDotsArrowSlider } from './modules/dots-arrow-slider.js';

// ---------------------------------------------------------
// 2. REGISTRATION & GLOBALS
// ---------------------------------------------------------
// window.jQuery = $;
// window.$ = $;


// ---------------------------------------------------------
// 3. INITIALIZATION
// ---------------------------------------------------------


document.addEventListener('DOMContentLoaded', () => {
    'use strict';
        
    initOffcanvas();
    initNavigation();
    initHomeHeroSlider();
    emptyParentLinks();
    hasScrolled();
    headerHeight();
    initDotsArrowSlider();
    initLogoTicker();
});
