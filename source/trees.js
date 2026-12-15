const treesList = document.querySelector('#trees');
const slide = document.querySelector('#slide');

function treeImage(tree) {
    const image = document.createElement('img');
    image.src = tree.image;
    image.alt = tree.name;
    return image;
}

function photoLink(tree) {
    const link = document.createElement('a');
    link.href = tree.source;
    link.textContent = 'Фото и лицензия';
    return link;
}

async function loadTrees(container, resource, render) {
    const status = container.querySelector('.trees-status');

    try {
        const response = await fetch('source/php/api.php?resource=' + resource);
        if (!response.ok) throw new Error();

        const trees = await response.json();
        if (!trees.length) {
            status.textContent = 'Деревья пока не добавлены.';
            return;
        }

        render(trees);
    } catch {
        status.textContent = 'Не удалось загрузить деревья.';
    }
}

function showTrees(trees) {
    treesList.replaceChildren();

    for (const tree of trees) {
        const card = document.createElement('article');
        card.className = 'catalog-card tree-card';

        const image = treeImage(tree);
        image.className = 'catalog-image';
        image.loading = 'lazy';

        const content = document.createElement('div');
        content.className = 'catalog-content';

        const title = document.createElement('h2');
        title.textContent = tree.name;
        const description = document.createElement('p');
        description.textContent = tree.description;

        content.append(title, description, photoLink(tree));
        card.append(image, content);
        treesList.appendChild(card);
    }
}

function showCarousel(trees) {
    const prev = document.querySelector('#prev');
    const next = document.querySelector('#next');
    const figure = document.createElement('figure');
    const caption = document.createElement('figcaption');
    const title = document.createElement('span');
    const image = document.createElement('img');
    let index = 0;

    function showSlide(step) {
        index = (index + step + trees.length) % trees.length;
        const tree = trees[index];

        image.src = tree.image;
        image.alt = tree.name;
        title.textContent = tree.name;
        caption.replaceChildren(title, photoLink(tree));
    }

    showSlide(0);
    figure.append(image, caption);
    slide.replaceChildren(figure);

    prev.disabled = next.disabled = trees.length < 2;
    prev.addEventListener('click', () => showSlide(-1));
    next.addEventListener('click', () => showSlide(1));
}

if (treesList) loadTrees(treesList, 'trees', showTrees);
if (slide) loadTrees(slide, 'products', showCarousel);
