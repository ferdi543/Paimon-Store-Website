/* Modal tambah/edit untuk halaman admin (Games & Layanan).
   - Tombol "Tambah": form dikosongkan, action ke route store (POST).
   - Tombol "Edit": field diisi dari atribut data-*, action ke route update, _method=PUT.
   - Jika validasi server gagal, modal dibuka lagi dengan nilai old() dari Laravel. */
(function () {
  document.querySelectorAll('.crud-modal').forEach(function (m) {
    var form = m.querySelector('form');
    var method = form.querySelector('[name=_method]');
    var editId = form.querySelector('[name=_edit_id]');
    var title = m.querySelector('.modal-title');

    function setCreate() {
      form.action = m.dataset.storeUrl;
      method.disabled = true;
      editId.value = '';
      title.textContent = m.dataset.titleNew;
    }
    function setEdit(id) {
      form.action = m.dataset.updateTpl.replace(':id', id);
      method.disabled = false;
      editId.value = id;
      title.textContent = m.dataset.titleEdit;
    }
    function clearForm() {
      form.querySelectorAll('input:not([type=hidden]),textarea').forEach(function (e) { e.value = ''; });
      form.querySelectorAll('select').forEach(function (s) { s.selectedIndex = 0; });
      form.querySelectorAll('.is-invalid').forEach(function (e) { e.classList.remove('is-invalid'); });
      form.querySelectorAll('.invalid-feedback').forEach(function (e) { e.remove(); });
    }

    document.querySelectorAll('[data-bs-target="#' + m.id + '"]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        clearForm();
        if (btn.dataset.id) {
          setEdit(btn.dataset.id);
          Object.keys(btn.dataset).forEach(function (k) {
            if (k === 'id' || k === 'bsToggle' || k === 'bsTarget') return;
            var el = form.elements[k];
            if (el) el.value = btn.dataset[k];
          });
        } else {
          setCreate();
        }
      });
    });

    if (m.dataset.reopen === '1') {
      if (editId.value) setEdit(editId.value); else setCreate();
      bootstrap.Modal.getOrCreateInstance(m).show();
    }
  });
})();
