document.addEventListener('DOMContentLoaded', function () {

    const popups = document.querySelectorAll('[ef-popups]');

    const getPopup = (popup) => {
        if (typeof popup === 'string') {
            return document.querySelector(`[ef-popups=${popup}]`);
        }
        else if (typeof popup.getAttribute === 'function') {
            if (popup.getAttribute('ef-popups')) {
                return popup;
            }
            else {
                console.error('The element is not a valid popup.');
                return false;
            }
        }
        else {
            console.error('The parameter is not a popup.');
            return false;
        }
    }
    
    window.openEfPopup = function (popup) {
        const tmp = getPopup(popup);
        if (tmp) {
            tmp.setAttribute('data-state', 'shown');
            document.body.style.overflow = 'hidden';
        }
    }
    window.closeEfPopup = function (popup) {
        const tmp = getPopup(popup);
        if (tmp) {
            tmp.setAttribute('data-state', 'hidden');
            document.body.style.overflow = null;
        }
    }
    
    popups.forEach(popup => {
        const name = popup.getAttribute('ef-popups');

        const background = popup.querySelector('[ef-popups-background]');
        const frame = popup.querySelector('[ef-popups-frame]');
        const close = popup.querySelector('[ef-popups-close]');

        if (
            !name ||
            !background ||
            !frame ||
            !close
        ) return false;

        background.addEventListener('click', () => closeEfPopup(popup));
        close.addEventListener('click', () => closeEfPopup(popup));
    });

    document.querySelectorAll('a[href]').forEach(link => {
        const hashStart = link.href.indexOf('#popup:');

        if (hashStart >= 0) {
            link.addEventListener('click', e => {
                e.preventDefault();

                const slug = link.href.substring(hashStart + 7);
                
                openEfPopup(slug);
            });
        }
    });
});