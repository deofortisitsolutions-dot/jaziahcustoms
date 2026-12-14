(() => {
    const sidebar = document.getElementById('admin-navigation');
    const toggle = document.querySelector('[data-nav-toggle]');
    const backdrop = document.querySelector('.sidebar-backdrop');
    const content = document.getElementById('admin-content');
    if (!sidebar || !toggle || !backdrop || !content) return;

    const mobile = window.matchMedia('(max-width: 900px)');
    let previouslyFocused = null;
    const isOpen = () => document.body.classList.contains('navigation-open');
    const focusableItems = () => [...sidebar.querySelectorAll('a[href], button:not([disabled])')]
        .filter(element => element.getClientRects().length > 0);

    function setOpen(open, restoreFocus = true) {
        open = open && mobile.matches;
        if (open && !isOpen()) previouslyFocused = document.activeElement;
        document.body.classList.toggle('navigation-open', open);
        toggle.setAttribute('aria-expanded', String(open));
        backdrop.hidden = !open;
        sidebar.inert = mobile.matches && !open;
        content.inert = open;
        if (open) {
            sidebar.setAttribute('role', 'dialog');
            sidebar.setAttribute('aria-modal', 'true');
            sidebar.querySelector('[data-nav-close]').focus();
        } else {
            sidebar.removeAttribute('role');
            sidebar.removeAttribute('aria-modal');
            if (restoreFocus && previouslyFocused instanceof HTMLElement) previouslyFocused.focus();
            previouslyFocused = null;
        }
    }

    toggle.addEventListener('click', () => setOpen(!isOpen()));
    document.querySelectorAll('[data-nav-close]').forEach(button => button.addEventListener('click', () => setOpen(false)));
    sidebar.querySelectorAll('a').forEach(link => link.addEventListener('click', () => setOpen(false)));
    document.addEventListener('keydown', event => {
        if (!isOpen()) return;
        if (event.key === 'Escape') { event.preventDefault(); setOpen(false); }
        if (event.key === 'Tab') {
            const items = focusableItems();
            const first = items[0];
            const last = items[items.length - 1];
            if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
            else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
        }
    });
    mobile.addEventListener('change', () => {
        const focusedElement = document.activeElement;
        const focusedInside = sidebar.contains(focusedElement);
        setOpen(false, false);
        if (mobile.matches && focusedInside) toggle.focus();
        else if (!mobile.matches && (focusedElement === toggle || focusedElement === sidebar.querySelector('[data-nav-close]'))) {
            (sidebar.querySelector('[aria-current="page"]') || sidebar.querySelector('a[href]')).focus();
        }
    });
    setOpen(false, false);
    document.body.classList.add('navigation-ready');
})();
