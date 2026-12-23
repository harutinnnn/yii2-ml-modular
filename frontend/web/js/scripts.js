let timeOut = null;

function initListFilter(inputId, listSelector, textElement) {

    const input = document.getElementById(inputId);
    const items = document.querySelectorAll(listSelector);

    $(input).keyup(function (e) {


        if (timeOut) {
            clearTimeout(timeOut);
        }


        timeOut = setTimeout(function () {

            $.each(items, function (i, v) {

                const text = $(v).find(textElement).text();
                const regex = new RegExp($(input).val(), "gi");
                const matches = text.match(regex) || [];

                if (matches.length > 0) {
                    $(v).slideDown(100);
                } else {
                    $(v).slideUp(100);
                }

            })
        }, 500);
    })

}

$(document).ready(function () {

    let activeParentMenu = $('.menu-main-item.active').attr('data-menu-index');

    if (activeParentMenu) {
        $('.two-step-panel').removeClass('active');
        $(".two-step-panel[data-menu-panel='" + activeParentMenu + "']").addClass('active');
    } else {
        $('.menu-main-item').eq(0).addClass('active');
        $(".two-step-panel").eq(0).addClass('active');
    }
});

(() => {
    const menu = document.querySelector('.menu-panel');
    if (!menu) return;
    const steps = menu.querySelector('.two-step-menu');
    if (!steps) return;
    const main = steps.querySelector('.two-step-main');
    const sub = steps.querySelector('.two-step-sub');
    const items = [...main.querySelectorAll('[data-menu-index]')];
    const panels = [...sub.querySelectorAll('[data-menu-panel]')];
    const back = sub.querySelector('.mobile-menu-back');
    const title = sub.querySelector('.mobile-submenu-title');
    if (!back || !title) return;
    const mobile = window.matchMedia('(max-width: 1180px)');
    let selected = null;

    const sync = () => {
        const showingSubmenu = mobile.matches && steps.classList.contains('submenu-open');
        main.inert = showingSubmenu;
        sub.inert = mobile.matches && !showingSubmenu;
        items.forEach(item => {
            if (mobile.matches) {
                item.setAttribute('aria-expanded', String(showingSubmenu && item === selected));
            } else {
                item.removeAttribute('aria-expanded');
            }
        });
    };
    const reset = () => {
        steps.classList.remove('submenu-open');
        sync();
    };

    items.forEach(item => {
        const panel = panels.find(panel => panel.dataset.menuPanel === item.dataset.menuIndex);
        if (!panel) return;
        panel.id = `mobile-submenu-${item.dataset.menuIndex}`;
        item.setAttribute('aria-controls', panel.id);
        const activate = () => {
            items.forEach(other => other.classList.toggle('active', other === item));
            panels.forEach(other => other.classList.toggle('active', other === panel));
        };
        item.addEventListener('mouseenter', event => {
            event.stopImmediatePropagation();
            if (!mobile.matches) activate();
        }, true);
        item.addEventListener('focus', event => {
            event.stopImmediatePropagation();
            if (!mobile.matches) activate();
        }, true);
        item.addEventListener('click', event => {
            event.stopImmediatePropagation();
            activate();
            if (!mobile.matches) return;
            selected = item;
            title.textContent = item.querySelector('span').textContent;
            sub.scrollTop = 0;
            steps.classList.add('submenu-open');
            sync();
            requestAnimationFrame(() => {
                if (menu.classList.contains('open') && !sub.inert) back.focus({ preventScroll: true });
            });
        }, true);
    });
    back.addEventListener('click', () => {
        reset();
        requestAnimationFrame(() => {
            if (menu.classList.contains('open') && !main.inert) selected?.focus({ preventScroll: true });
        });
    });
    document.querySelector('[data-menu-open]')?.addEventListener('click', reset);
    new MutationObserver(() => {
        if (!menu.classList.contains('open')) reset();
    }).observe(menu, { attributes: true, attributeFilter: ['class'] });
    mobile.addEventListener('change', reset);
    sync();
})();
