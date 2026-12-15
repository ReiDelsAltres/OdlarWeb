const form = document.querySelector('#registration-form');
const status = document.querySelector('#status');
const userList = document.querySelector('#users');


async function loadUsers() {
    const response = await fetch('/source/php/api.php');
    const users = await response.json();

    if (!response.ok) {
        throw new Error(users.message);
    }

    userList.replaceChildren();
    for (const user of users) {
        const item = document.createElement('li');
        item.textContent = user.email;
        userList.appendChild(item);
        //console.log(item);
    }
}

if (form) {
    form.addEventListener('submit', async event => {
        event.preventDefault();

        try {
            const response = await fetch('/source/php/api.php', {
                method: 'POST',
                body: new FormData(form)
            });

            const result = await response.json();
            status.textContent = result.message;

            if (response.ok) {
                form.reset();
                await loadUsers();
            }
        } catch {
            status.textContent = 'Не удалось связаться с сервером.';
        }
    });
}

loadUsers().catch(() => {
    console.log("Ошибка загрузки пользователей");
});
