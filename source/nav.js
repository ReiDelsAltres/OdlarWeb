const menuList = document.querySelector('#menu');
const logo = document.querySelector("#logo");

logo.addEventListener("hover", async event => {
    event.preventDefault();

    let text = event.target.querySelector("#logo-text");
    text.style.display = "block";
});

async function loadMenu() {
    const response = await fetch('/source/php/api.php?resource=menu');
    const menus = await response.json();

    if (!response.ok) {
        throw new Error(menus.message);
    }

    for (const menu of menus) {
        const item = document.createElement('div');
        item.classList.add('navs', 'navbar-scondary');
        item.innerHTML = `<a href="${menu.link}">${menu.title}</a>`;
        menuList.appendChild(item);
    }
}

if (menuList) {
    loadMenu().catch(error => {
        console.error("Ошибка загрузки меню:", error);
    });
}