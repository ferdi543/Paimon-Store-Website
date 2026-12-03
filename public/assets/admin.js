(function () {
  document.querySelectorAll('.crud-modal').forEach(function (m) {
    var form = m.querySelector('form');
    var method = form.querySelector('[name=_method]');
    var editId = form.querySelector('[name=_edit_id]');
    var title = m.querySelector('.modal-title');
    var tabsNav = m.querySelector('.crud-tabs');

    function showTab(name) {
      var btn = m.querySelector('[data-crud-tab="' + name + '"]');
      if (btn && window.bootstrap && bootstrap.Tab) {
        bootstrap.Tab.getOrCreateInstance(btn).show();
      }
    }

    function setCreate() {
      form.action = m.dataset.storeUrl;
      method.disabled = true;
      editId.value = '';
      title.textContent = m.dataset.titleNew;
      if (tabsNav) tabsNav.classList.remove('d-none');
    }
    function setEdit(id) {
      form.action = m.dataset.updateTpl.replace(':id', id);
      method.disabled = false;
      editId.value = id;
      title.textContent = m.dataset.titleEdit;
      if (tabsNav) tabsNav.classList.add('d-none');
      showTab('layanan');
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
          showTab('layanan');
        }
      });
    });

    if (m.dataset.reopen === '1') {
      if (editId.value) setEdit(editId.value); else setCreate();
      if (m.dataset.reopenTab) showTab(m.dataset.reopenTab);
      bootstrap.Modal.getOrCreateInstance(m).show();
    }
  });
})();
