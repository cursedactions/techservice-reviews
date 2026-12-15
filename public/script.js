const form = document.querySelector('#review-form');
const errorBox = document.querySelector('#form-errors');

if (form) {
    form.noValidate = true;
    form.addEventListener('submit', (event) => {
        const { name, date, category, rating, text } = form.elements;
        const errors = [];

        if (!name.value.trim()) errors.push(['Введите имя или никнейм.', name]);
        if (!date.value || !date.validity.valid) errors.push(['Укажите корректную дату.', date]);
        if (!category.value) errors.push(['Выберите категорию.', category]);
        if (!/^[1-5]$/.test(rating.value)) errors.push(['Введите целую оценку от 1 до 5.', rating]);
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
