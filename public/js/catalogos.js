document.addEventListener('click', event => {
    const button = event.target.closest('[data-catalog-edit]');
    if (! button) return;
    const modal = document.querySelector(button.dataset.bsTarget);
    const form = modal?.querySelector('form');
    if (! form) return;
    form.action = button.dataset.updateUrl;
    form.querySelector('[name="descripcion"]').value = button.dataset.description;
    const recordId = form.querySelector('[name="_catalog_id"]');
    if (recordId) recordId.value = button.dataset.recordId;
});
