// import $ from 'jquery';

// --- Third Party & Modules ---
import 'what-input';
import Swiper from 'swiper/bundle';
import 'swiper/css/bundle';
import { initNavigation } from './modules/navigation.js';
import emptyParentLinks from './modules/empty-parent-links.js';
import hasScrolled from './modules/has-scrolled.js';
import headerHeight from './modules/header-height.js';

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
        
    emptyParentLinks();
    hasScrolled();
    headerHeight();
    initNavigation();
});
