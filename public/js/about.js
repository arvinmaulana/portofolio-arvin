const tabs = document.querySelectorAll('[data-tab]');
const panels = document.querySelectorAll('[data-panel]');

tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
        tabs.forEach((t) => t.classList.toggle('on', t === tab));
        panels.forEach((p) => {
            p.hidden = p.dataset.panel !== tab.dataset.tab;
        });
    });
});