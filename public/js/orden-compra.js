// All product names enter the DOM as text, including names restored after validation.
export function appendOrderLine(tbody, product, quantity, index) {
    const doc = tbody.ownerDocument;
    const row = doc.createElement('tr');
    const nameCell = row.insertCell();
    nameCell.textContent = product.name;

    const input = (cell, field, value, type = 'text') => {
        const element = doc.createElement('input');
        element.type = type;
        if (type !== 'hidden') element.className = 'form-control';
        element.name = `productos[${index}][${field}]`;
        element.dataset.field = field;
        element.value = value;
        element.setAttribute('aria-label', field === 'cantidad' ? 'Cantidad' : 'Costo unitario');
        cell.appendChild(element);
        return element;
    };
    input(nameCell, 'producto_id', product.id, 'hidden');
    const qty = input(row.insertCell(), 'cantidad', quantity, 'number');
    qty.min = '1';
    qty.max = '2147483647';
    qty.step = '1';
    qty.required = true;
    input(row.insertCell(), 'precio_unitario', product.price).readOnly = true;
    row.insertCell().dataset.lineSubtotal = '';
    const button = doc.createElement('button');
    button.type = 'button';
    button.className = 'btn btn-outline-danger btn-sm';
    button.dataset.removeProduct = '';
    button.textContent = 'Quitar';
    row.insertCell().appendChild(button);
    tbody.appendChild(row);
    return row;
}

function cents(value) {
    if (! /^\d{1,8}(?:\.\d{1,2})?$/.test(value)) return null;
    const [whole, fraction = ''] = value.split('.');
    return BigInt(whole) * 100n + BigInt(fraction.padEnd(2, '0'));
}

function decimal(value) {
    return `${value / 100n}.${String(value % 100n).padStart(2, '0')}`;
}

function formattedDecimal(value) {
    const [whole, fraction] = decimal(value).split('.');
    return whole.replace(/\B(?=(\d{3})+(?!\d))/g, ',') + '.' + fraction;
}

function setupOrderForm(form) {
    const select = form.querySelector('[data-product-select]');
    const quantity = form.querySelector('[data-quantity]');
    const price = form.querySelector('[data-price-display]');
    const tbody = form.querySelector('[data-order-lines]');
    const error = form.querySelector('[data-order-error]');
    const refresh = () => {
        let total = 0n;
        let valid = true;
        [...tbody.rows].forEach((row, index) => {
            row.querySelectorAll('[data-field]').forEach(input => {
                input.name = `productos[${index}][${input.dataset.field}]`;
            });
            const qty = row.querySelector('[data-field="cantidad"]').value;
            const amount = cents(row.querySelector('[data-field="precio_unitario"]').value);
            if (! /^\d+$/.test(qty) || BigInt(qty) < 1n || BigInt(qty) > 2147483647n || amount === null) {
                valid = false;
                row.querySelector('[data-line-subtotal]').textContent = 'Revisar importe';
                return;
            }
            const subtotal = BigInt(qty) * amount;
            row.querySelector('[data-line-subtotal]').textContent = formattedDecimal(subtotal);
            total += subtotal;
        });
        form.querySelector('[data-order-total]').textContent = formattedDecimal(total);
        const emptyState = form.querySelector('[data-empty-order]');
        if (emptyState) emptyState.hidden = tbody.rows.length > 0;
        if (total > 9999999999n) {
            valid = false;
            error.textContent = 'El total excede el importe permitido.';
        }
        return valid;
    };
    select.addEventListener('change', () => {
        price.value = select.selectedOptions[0]?.dataset.price ?? '';
    });
    form.querySelector('[data-add-product]').addEventListener('click', () => {
        error.textContent = '';
        const option = select.selectedOptions[0];
        if (! option?.value || ! /^\d+$/.test(quantity.value) || BigInt(quantity.value) < 1n || BigInt(quantity.value) > 2147483647n) {
            error.textContent = 'Seleccione un producto y una cantidad entera válida.';
            return;
        }
        if (tbody.rows.length >= 100) {
            error.textContent = 'Puede agregar hasta 100 productos.';
            return;
        }
        const existing = [...tbody.rows].find(row => row.querySelector('[data-field="producto_id"]').value === option.value);
        if (existing) {
            error.textContent = 'El producto ya está agregado. Modifique su cantidad en la tabla.';
            return;
        }
        appendOrderLine(tbody, { id: option.value, name: option.textContent.trim(), price: option.dataset.price }, quantity.value, tbody.rows.length);
        refresh();
        select.value = '';
        price.value = '';
        quantity.value = '1';
    });
    tbody.addEventListener('input', () => { error.textContent = ''; refresh(); });
    tbody.addEventListener('click', event => {
        const button = event.target.closest('[data-remove-product]');
        if (button) {
            button.closest('tr').remove();
            error.textContent = '';
            refresh();
        }
    });
    form.addEventListener('submit', event => {
        error.textContent = '';
        if (! refresh() || tbody.rows.length === 0) {
            event.preventDefault();
            error.textContent ||= 'Agregue al menos un producto y revise las cantidades.';
        }
    });
    refresh();
}

if (typeof document !== 'undefined') {
    document.querySelectorAll('[data-order-form]').forEach(setupOrderForm);
}
