document.addEventListener('DOMContentLoaded', function() {
    const smoothScrollLinks = document.querySelectorAll('a[href^="#"]');
    const backToTopButton = document.querySelector('.back-to-top');
    const mainNavbar = document.getElementById('main-navbar');
    const offcanvasNavbar = document.getElementById('offcanvasNavbar');
    const bsOffcanvas = new bootstrap.Offcanvas(offcanvasNavbar);

    if (smoothScrollLinks) {
        smoothScrollLinks.forEach(link => {
            link.addEventListener('click', function() {
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;

                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    const offset = mainNavbar ? mainNavbar.offsetHeight : 0;
                    const elementPosition = targetElement.getBoundingClientRect().top + window.pageYOffset;
                    const offsetPosition = elementPosition - offset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });

                    if (offcanvasNavbar && offcanvasNavbar.classList.contains('show')) {
                        bsOffcanvas.hide();
                    }
                }
            });
        });
    }

    if (backToTopButton) {
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.add('show');
            } else {
                backToTopButton.classList.remove('show');
            }
        });

        backToTopButton.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    const cookieConsentBanner = document.getElementById('cookieConsentBanner');
    const acceptCookiesButton = document.getElementById('acceptCookies');
    const rejectCookiesButton = document.getElementById('rejectCookies');

    function getCookieConsent() {
        return localStorage.getItem('cookieConsent');
    }

    function setCookieConsent(status) {
        localStorage.setItem('cookieConsent', status);
        if (cookieConsentBanner) {
            cookieConsentBanner.style.display = 'none';
        }
    }

    if (cookieConsentBanner) {
        if (!getCookieConsent()) {
            cookieConsentBanner.style.display = 'flex';
        }

        if (acceptCookiesButton) {
            acceptCookiesButton.addEventListener('click', function() {
                setCookieConsent('accepted');
            });
        }

        if (rejectCookiesButton) {
            rejectCookiesButton.addEventListener('click', function() {
                setCookieConsent('rejected');
            });
        }
    }
});