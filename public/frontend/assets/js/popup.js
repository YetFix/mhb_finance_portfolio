/* Home page pop-up banner: opens once per visit, again if the banner is changed in the admin. */
(function () {
    'use strict';

    var popup = document.getElementById('popup-banner');
    if (!popup || typeof popup.showModal !== 'function') return;

    var KEY = 'mhb-popup-seen';
    var version = popup.dataset.version;
    // Storage can be blocked by browser privacy settings; the popup then just shows on every load.
    function seen() { try { return sessionStorage.getItem(KEY) === version; } catch (e) { return false; } }
    function markSeen() { try { sessionStorage.setItem(KEY, version); } catch (e) { /* ignore */ } }
    if (seen()) return;

    // Escape and the Tab focus trap come with <dialog>.
    popup.querySelector('.popup-banner__close').addEventListener('click', function () { popup.close(); });
    popup.addEventListener('click', function (e) {
        if (!e.target.closest('.popup-banner__box')) popup.close(); // click outside the banner
    });
    popup.addEventListener('close', function () { document.documentElement.classList.remove('popup-open'); });

    // Open only when the image is ready, so visitors never see an empty box (or a broken image).
    function load() {
        var img = popup.querySelector('.popup-banner__img');
        img.addEventListener('load', function () {
            document.documentElement.classList.add('popup-open');
            popup.showModal();
            markSeen();
        }, { once: true });
        img.src = img.dataset.src;
    }
    function start() { setTimeout(load, 600); }
    if (document.readyState === 'complete') start();
    else window.addEventListener('load', start, { once: true });
})();
