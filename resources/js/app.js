import './bootstrap';

document.addEventListener('click', (event) => {
    const dismissTrigger = event.target.closest('[data-bs-dismiss="alert"]');
    if (dismissTrigger) {
        event.preventDefault();
        dismissTrigger.closest('[role="alert"]')?.remove();
        return;
    }

    const collapseTrigger = event.target.closest('[data-bs-toggle="collapse"]');
    if (collapseTrigger) {
        event.preventDefault();
        const selector = collapseTrigger.getAttribute('data-bs-target');
        if (!selector) return;

        const target = document.querySelector(selector);
        if (!target) return;

        target.classList.toggle('show');
        const expanded = target.classList.contains('show');
        collapseTrigger.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        return;
    }

    const tabTrigger = event.target.closest('[data-bs-toggle="tab"]');
    if (tabTrigger) {
        event.preventDefault();
        const tabList = tabTrigger.closest('[role="tablist"], .nav-tabs');
        const selector = tabTrigger.getAttribute('data-bs-target');
        if (!tabList || !selector) return;

        tabList.querySelectorAll('[data-bs-toggle="tab"]').forEach((button) => {
            button.classList.remove('active');
            button.setAttribute('aria-selected', 'false');
        });

        document.querySelectorAll('.tab-pane').forEach((pane) => {
            pane.classList.remove('show', 'active');
        });

        tabTrigger.classList.add('active');
        tabTrigger.setAttribute('aria-selected', 'true');
        document.querySelector(selector)?.classList.add('show', 'active');
    }
});
