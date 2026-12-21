const buttons = document.querySelectorAll('[data-filter]');
const cards = document.querySelectorAll('.card');

buttons.forEach((button) => {
    button.addEventListener('click', () => {
        const filter = button.dataset.filter;

        cards.forEach((card) => {
            card.hidden = filter !== '' && card.dataset.tag !== filter;
        });
    });
});