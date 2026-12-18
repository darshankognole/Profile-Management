
/**
 * Global Loader Utility
 *
 * Provides reusable loading functionality
 * for all PHP pages.
 */

(function () {

    'use strict';

    const loader = document.getElementById('globalLoader');
    const loaderMessage = document.getElementById('loaderMessage');

    // Number of currently running operations.
    // Prevents one operation from hiding another operation's loader.
    let loadingCount = 0;


    /**
     * Show global loader.
     *
     * @param {string} message Loading message
     */
    function showLoader(message = 'Please wait...') {

        if (!loader) return;

        loadingCount++;

        loaderMessage.textContent = message;

        loader.classList.remove('hidden');
        loader.classList.add('flex');

        loader.setAttribute('aria-hidden', 'false');
    }


    /**
     * Hide global loader.
     */
    function hideLoader() {

        if (!loader) return;

        // Prevent negative loading count.
        if (loadingCount > 0) {
            loadingCount--;
        }

        // Hide only when all operations are completed.
        if (loadingCount === 0) {

            loader.classList.add('hidden');
            loader.classList.remove('flex');

            loader.setAttribute('aria-hidden', 'true');
        }
    }


    /**
     * Execute an asynchronous operation with loader.
     *
     * Automatically hides loader even if an error occurs.
     *
     * @param {Function} operation Async operation
     * @param {string} message Loading message
     */
    async function runWithLoader(operation, message = 'Please wait...') {

        showLoader(message);

        try {

            return await operation();

        } finally {

            hideLoader();

        }
    }


    // Make functions globally available.
    window.showLoader = showLoader;
    window.hideLoader = hideLoader;
    window.runWithLoader = runWithLoader;


    /**
     * Automatically show loader for internal page navigation.
     */
    document.addEventListener('click', function (event) {

        const link = event.target.closest('a[href]');

        if (!link) return;

        // Ignore links which explicitly disable the loader.
        if (link.hasAttribute('data-no-loader')) return;

        // Ignore new-tab links and downloads.
        if (
            link.target === '_blank' ||
            link.hasAttribute('download') ||
            event.ctrlKey ||
            event.metaKey ||
            event.shiftKey ||
            event.altKey ||
            event.button !== 0
        ) {
            return;
        }

        const href = link.getAttribute('href');

        if (!href || href.startsWith('#') || href.startsWith('javascript:')) {
            return;
        }

        try {

            const targetUrl = new URL(href, window.location.href);

            // Only show for same-origin navigation.
            if (targetUrl.origin !== window.location.origin) {
                return;
            }

            // Ignore links to the current page.
            if (
                targetUrl.pathname === window.location.pathname &&
                targetUrl.search === window.location.search
            ) {
                return;
            }

            showLoader('Loading page...');

        } catch (error) {

            // Ignore invalid URLs.

        }

    });


    /**
     * Reset loader when returning through browser back/forward cache.
     */
    window.addEventListener('pageshow', function () {

        loadingCount = 0;

        if (loader) {
            loader.classList.add('hidden');
            loader.classList.remove('flex');
            loader.setAttribute('aria-hidden', 'true');
        }

    });

})();
