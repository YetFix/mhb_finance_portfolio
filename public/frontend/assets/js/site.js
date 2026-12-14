/*
 * MHBCon site behaviour: the only pieces of the original theme script the pages still use.
 * Replaces main.js + GSAP/ScrollTrigger/SplitText/Lenis/Swiper/scrollCue (~400 KB of unused JS).
 */
(function () {
    'use strict';

    var navbar = document.getElementById('navbar');
    var progressWrap = document.getElementById('progress-wrap');
    var progressPath = document.getElementById('progress-path');
    var pathLength = 0;

    if (progressPath) {
        pathLength = progressPath.getTotalLength();
        progressPath.style.strokeDasharray = pathLength + ' ' + pathLength;
        progressPath.style.strokeDashoffset = pathLength;
    }

    var ticking = false;
    function update() {
        ticking = false;
        var y = window.scrollY;

        // Sticky header: compact bar once the page has scrolled a little.
        if (navbar) navbar.classList.toggle('sticky', y >= 150);

        // Back-to-top ring shows how far down the page you are.
        if (progressPath) {
            var height = document.documentElement.scrollHeight - window.innerHeight;
            progressPath.style.strokeDashoffset = height > 0 ? pathLength - (y * pathLength) / height : pathLength;
            progressWrap.classList.toggle('active-progress', y > 50);
        }
    }

    window.addEventListener('scroll', function () {
        if (!ticking) { ticking = true; window.requestAnimationFrame(update); }
    }, { passive: true });
    update();

    if (progressWrap) {
        progressWrap.addEventListener('click', function (e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // Mobile menu: a parent item opens its submenu (megamenu.js) instead of navigating.
    document.querySelectorAll('.menu .menu-item-has-children > a').forEach(function (link) {
        link.addEventListener('click', function (e) {
            if (link.closest('.menu').classList.contains('active')) e.preventDefault();
        });
    });
})();
