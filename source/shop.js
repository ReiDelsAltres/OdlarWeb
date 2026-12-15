const form = document.querySelector('#order-form');
const productsList = document.querySelector('#products');
const statusText = document.querySelector('#status');
const totalText = document.querySelector('#total');
const submit = form.querySelector('button');
const fields = form.querySelector('fieldset');

function priceText(price) {
    return (price / 100).toLocaleString('ru-RU') + ' AZN';
}

async function loadProducts() {
    const response = await fetch('source/php/api.php?resource=products');
    if (!response.ok) throw new Error();

    const products = await response.json();
    if (!products.length) {
        statusText.textContent = 'Саженцев пока нет.';
        return;
    }

    const quantities = [];
    for (const product of products) {
        const item = document.createElement('article');
        item.className = 'catalog-card product';

        const image = document.createElement('img');
        image.className = 'catalog-image';
        image.src = product.image;
        image.alt = '';
        image.loading = 'lazy';

        const content = document.createElement('div');
        content.className = 'catalog-content';

        const name = document.createElement('h2');
        name.textContent = product.name;
        const price = document.createElement('span');
        price.className = 'product-price';
        price.textContent = priceText(product.price);

        const label = document.createElement('label');
        label.textContent = 'Количество';
        const quantity = document.createElement('input');
        quantity.className = 'field';
        quantity.type = 'number';
        quantity.name = 'quantity[' + product.id + ']';
        quantity.min = 0;
        quantity.max = 99;
        quantity.value = 0;

        label.appendChild(quantity);
        content.append(name, price, label);
        item.append(image, content);
        productsList.appendChild(item);
        quantities.push(quantity);
    }

    function updateTotal() {
        let total = 0;
        for (const [index, quantity] of quantities.entries()) {
            if (quantity.validity.valid) {
                total += (quantity.valueAsNumber || 0) * products[index].price;
            }
        }

        totalText.textContent = 'Итого ' + priceText(total);
        submit.disabled = total === 0;
    }

    statusText.textContent = '';
    form.hidden = false;
    form.addEventListener('input', updateTotal);

    form.addEventListener('submit', async event => {
        event.preventDefault();
        const data = new FormData(form);
        for (const quantity of quantities) {
            if (!quantity.valueAsNumber) data.delete(quantity.name);
        }

        fields.disabled = true;
        try {
            const response = await fetch('source/php/api.php?resource=orders', {
                method: 'POST',
                body: data
            });

            const result = await response.json();
            statusText.textContent = result.message;
            if (response.ok) form.reset();
        } catch {
            statusText.textContent = 'Не удалось связаться с сервером.';
        } finally {
            fields.disabled = false;
            updateTotal();
        }
    });
}

loadProducts().catch(() => {
    statusText.textContent = 'Не удалось загрузить товары.';
});
