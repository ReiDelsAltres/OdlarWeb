const form = document.querySelector('#registration-form');
const statusText = document.querySelector('#status');
const submit = form.querySelector('button');

form.addEventListener('submit', async event => {
    event.preventDefault();
    submit.disabled = true;

    try {
        const response = await fetch('source/php/api.php', {
            method: 'POST',
            body: new FormData(form)
        });

        const result = await response.json();
        statusText.textContent = result.message;

        if (response.ok) form.reset();
    } catch {
        statusText.textContent = 'Не удалось связаться с сервером.';
    } finally {
        submit.disabled = false;
    }
});
