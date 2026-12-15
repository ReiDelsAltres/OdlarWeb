async function bestSellers() {
    const container = document.querySelector('#best-sellers');
    if (!container) return;

    try {
        const response = await fetch('source/php/api.php?resource=best-sellers');
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        const trees = await response.json();

        container.replaceChildren();
        if (!trees.length) {
            const status = document.createElement('p');
            status.className = 'trees-status';
            status.textContent = 'Деревья пока не добавлены.';
            container.appendChild(status);
            return;
        }

        for (const tree of trees) {
            const card = document.createElement('article');
            card.className = 'tree-card';

            const image = document.createElement('img');
            image.src = tree.image;
            image.alt = tree.name;
            image.loading = 'lazy';
            image.decoding = 'async';

            const content = document.createElement('div');
            content.className = 'tree-card-content ';
            const title = document.createElement('h2');
            title.textContent = tree.name;
            const description = document.createElement('p');
            description.textContent = tree.description;

            content.append(title, description);
            card.append(image, content);
            container.appendChild(card);
        }
    } catch (error) {
        console.error('Ошибка загрузки деревьев:', error);
        const status = document.createElement('p');
        status.className = 'trees-status';
        status.textContent = 'Не удалось загрузить деревья.';
        container.replaceChildren(status);
    }
}

async function loadTrees() {
    const container = document.querySelector('#trees');
    if (!container) return;

    try {
        const response = await fetch('source/php/api.php?resource=trees');
        if (!response.ok) throw new Error(`HTTP ${response.status}`);
        const trees = await response.json();

        container.replaceChildren();
        if (!trees.length) {
            const status = document.createElement('p');
            status.className = 'trees-status';
            status.textContent = 'Деревья пока не добавлены.';
            container.appendChild(status);
            return;
        }

        for (const tree of trees) {
            const card = document.createElement('article');
            card.className = 'tree-card';

            const image = document.createElement('img');
            image.src = tree.image;
            image.alt = tree.name;
            image.loading = 'lazy';
            image.decoding = 'async';

            const content = document.createElement('div');
            content.className = 'tree-card-content';
            const title = document.createElement('h2');
            title.textContent = tree.name;
            const description = document.createElement('p');
            description.textContent = tree.description;

            content.append(title, description);
            card.append(image, content);
            container.appendChild(card);
        }
    } catch (error) {
        console.error('Ошибка загрузки деревьев:', error);
        const status = document.createElement('p');
        status.className = 'trees-status';
        status.textContent = 'Не удалось загрузить деревья.';
        container.replaceChildren(status);
    }
}

loadTrees();
bestSellers();
