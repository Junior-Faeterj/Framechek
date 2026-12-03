const undoStack = [];

function updateUndoButtons() {
  const hasHistory = undoStack.length > 0;
  document.querySelectorAll('#undoBtn, #undoBtnBottom').forEach((btn) => {
    btn.disabled = !hasHistory;
    btn.style.opacity = hasHistory ? '1' : '0.45';
    if (hasHistory) {
      btn.classList.add('neon');
    } else {
      btn.classList.remove('neon');
    }
  });
}

function pushUndoAction(action) {
  undoStack.push(action);
  updateUndoButtons();
}

function showAdminToast(msg) {
  let toast = document.getElementById('adminToast');
  if (!toast) {
    toast = document.createElement('div');
    toast.id = 'adminToast';
    toast.className = 'toast';
    toast.style.cssText = 'position:fixed;bottom:24px;left:50%;transform:translateX(-50%);z-index:70;display:block';
    document.body.appendChild(toast);
  }
  toast.textContent = msg;
  toast.classList.remove('hidden');

  clearTimeout(showAdminToast.timeout);
  showAdminToast.timeout = setTimeout(() => {
    toast.classList.add('hidden');
  }, 2600);
}

function undoLastAction() {
  if (!undoStack.length) return;
  const action = undoStack.pop();

  if (action.type === 'remove-row') {
    const container = document.getElementById(action.containerId);
    const tpl = document.getElementById(action.tplId);
    if (container && tpl) {
      const fragment = tpl.content.cloneNode(true);
      const inputs = fragment.querySelectorAll('input');
      if (inputs[0]) inputs[0].value = action.name;
      if (inputs[1]) inputs[1].value = action.value;

      if (action.nextSibling && action.nextSibling.parentNode === container) {
        container.insertBefore(fragment, action.nextSibling);
      } else {
        container.appendChild(fragment);
      }
    }
    showAdminToast('Remoção desfeita com sucesso.');
  } else if (action.type === 'add-row') {
    if (action.rowElement && action.rowElement.parentNode) {
      action.rowElement.remove();
    }
    showAdminToast('Adição desfeita com sucesso.');
  } else if (action.type === 'edit-field') {
    if (action.input) {
      action.input.value = action.oldValue;
      action.input.dispatchEvent(new Event('input', { bubbles: true }));
    }
    showAdminToast('Alteração de campo desfeita.');
  }

  updateUndoButtons();
}

document.getElementById('adminSearch')?.addEventListener('input', (event) => {
  const query = event.target.value.toLowerCase().trim();
  document.querySelectorAll('#adminList .admin-row:not(.head)').forEach((row) => {
    const nameData = row.dataset.name || '';
    row.style.display = nameData.includes(query) ? '' : 'none';
  });
});

function addSpecField() {
  const container = document.getElementById('specFields');
  const tpl = document.getElementById('specRowTpl');
  if (!container || !tpl) return;
  const fragment = tpl.content.cloneNode(true);
  const row = fragment.firstElementChild || fragment.querySelector('.spec-row');
  container.appendChild(fragment);

  pushUndoAction({
    type: 'add-row',
    rowElement: row
  });
  showAdminToast('Especificação adicionada.');
}

function addTestField() {
  const container = document.getElementById('testFields');
  const tpl = document.getElementById('testRowTpl');
  if (!container || !tpl) return;
  const fragment = tpl.content.cloneNode(true);
  const row = fragment.firstElementChild || fragment.querySelector('.test-row');
  container.appendChild(fragment);

  pushUndoAction({
    type: 'add-row',
    rowElement: row
  });
  showAdminToast('Teste adicionado.');
}

document.addEventListener('click', (event) => {
  const removeBtn = event.target.closest('.btn-remove');
  if (removeBtn) {
    const row = removeBtn.closest('.spec-row, .test-row');
    if (row) {
      const isSpec = row.classList.contains('spec-row');
      const container = row.parentNode;
      const inputs = row.querySelectorAll('input');
      const nameVal = inputs[0] ? inputs[0].value : '';
      const valVal = inputs[1] ? inputs[1].value : '';
      const nextSibling = row.nextSibling;

      pushUndoAction({
        type: 'remove-row',
        containerId: container.id,
        tplId: isSpec ? 'specRowTpl' : 'testRowTpl',
        name: nameVal,
        value: valVal,
        nextSibling: nextSibling
      });

      row.remove();
      showAdminToast(isSpec ? 'Especificação removida. Clique em "Desfazer" para restaurar.' : 'Teste removido. Clique em "Desfazer" para restaurar.');
    }
    return;
  }

  if (event.target.closest('#undoBtn, #undoBtnBottom')) {
    undoLastAction();
  }
});

document.addEventListener('focusin', (event) => {
  if (event.target.matches('input, textarea, select')) {
    event.target.dataset.previousValue = event.target.value;
  }
});

document.addEventListener('change', (event) => {
  if (event.target.matches('input, textarea, select')) {
    const prev = event.target.dataset.previousValue;
    const current = event.target.value;
    if (prev !== undefined && prev !== current) {
      pushUndoAction({
        type: 'edit-field',
        input: event.target,
        oldValue: prev,
        newValue: current
      });
      event.target.dataset.previousValue = current;
    }
  }
});

document.addEventListener('keydown', (event) => {
  if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'z') {
    const activeEl = document.activeElement;
    if (activeEl && (activeEl.tagName === 'INPUT' || activeEl.tagName === 'TEXTAREA') && activeEl.selectionStart !== activeEl.selectionEnd) {
      return;
    }
    if (undoStack.length > 0 && !event.shiftKey) {
      event.preventDefault();
      undoLastAction();
    }
  }
});

document.getElementById('addSpecBtn')?.addEventListener('click', addSpecField);
document.getElementById('addTestBtn')?.addEventListener('click', addTestField);
