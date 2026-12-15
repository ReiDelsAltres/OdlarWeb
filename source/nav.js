const menuList = document.querySelector('#menu');

async function loadMenu() {
    const response = await fetch('/source/php/api.php?resource=menu');
    if (!response.ok) throw new Error('Не удалось загрузить меню.');

    const menu = await response.json();
    for (const page of menu) {
        const link = document.createElement('a');
        link.className = 'navs';
        link.href = page.link;
        link.textContent = page.title;

        if (link.pathname === location.pathname) {
            link.setAttribute('aria-current', 'page');
        }

        menuList.appendChild(link);
    }
}

if (menuList) {
    loadMenu().catch(error => console.error(error));
}
