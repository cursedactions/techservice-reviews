const form = document.querySelector('#review-form');
const errorBox = document.querySelector('#form-errors');

if (form) {
    form.noValidate = true;
    const stars = form.querySelector('.stars');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    stars.addEventListener('change', (event) => {
        if (reducedMotion.matches) return;

        const symbols = stars.querySelectorAll('label span');
        symbols.forEach((symbol, index) => {
            symbol.getAnimations().forEach((animation) => animation.cancel());
            if (index < Number(event.target.value)) {
                symbol.animate(
                    [{ transform: 'scale(1)' }, { transform: 'scale(1.28)' }, { transform: 'scale(1)' }],
                    { duration: 250, delay: index * 35, easing: 'ease-out' }
                );
            }
        });
    });
    form.addEventListener('submit', (event) => {
        const { name, date, category, rating, text } = form.elements;
        const errors = [];

        if (!name.value.trim()) errors.push(['Введите имя или никнейм.', name]);
        if (!date.value || !date.validity.valid) errors.push(['Укажите корректную дату.', date]);
        if (!category.value) errors.push(['Выберите категорию.', category]);
        if (!rating.value) errors.push(['Выберите от 1 до 5 звёзд.', rating[0]]);
        if (!text.value.trim()) errors.push(['Введите текст отзыва.', text]);

        errorBox.replaceChildren();
        errorBox.hidden = errors.length === 0;
        if (errors.length) {
            event.preventDefault();
            for (const [message] of errors) {
                const paragraph = document.createElement('p');
                paragraph.textContent = message;
                errorBox.append(paragraph);
            }
            errors[0][1].focus();
        }
    });
}
