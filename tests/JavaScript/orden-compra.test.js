import test from 'node:test';
import assert from 'node:assert/strict';
import { appendOrderLine } from '../../public/js/orden-compra.js';

// A text-only DOM fixture fails immediately if rendering starts interpreting HTML.
class Element {
    constructor(tag, document) {
        this.tagName = tag;
        this.ownerDocument = document;
        this.children = [];
        this.dataset = {};
        this.attributes = {};
    }
    set innerHTML(value) {
        throw new Error('Untrusted content must never be interpreted as HTML');
    }
    setAttribute(name, value) { this.attributes[name] = value; }
    appendChild(child) { this.children.push(child); return child; }
    insertCell() { return this.appendChild(this.ownerDocument.createElement('td')); }
}

test('product markup remains literal text when adding an order line', () => {
    const document = { createElement: tag => new Element(tag, document) };
    const tbody = document.createElement('tbody');
    const name = '<img src=x onerror="throw new Error(\'XSS\')"><script>alert(1)</script>';
    const row = appendOrderLine(tbody, { id: '7', name, price: '0.10' }, 3, 0);
    assert.equal(row.children[0].textContent, name);
    assert.equal(row.children[0].children.length, 1);
    assert.equal(row.children[0].children[0].tagName, 'input');
    assert.equal(row.children[0].children[0].value, '7');
    assert.equal(row.children[1].children[0].name, 'productos[0][cantidad]');
    assert.equal(row.children[2].children[0].readOnly, true);
});
