const CATEGORIES = {
  GPU: 'Placas de Vídeo',
  CPU: 'Processadores',
  RAM: 'Memórias RAM',
  PSU: 'Fontes de Alimentação',
  Motherboard: 'Placas-Mãe'
};

const dataElement = document.getElementById('componentData');
let components = [];
if (dataElement && dataElement.textContent) {
  try {
    components = JSON.parse(dataElement.textContent) || [];
  } catch (e) {
    components = [];
  }
}

let selected = [null, null];
let activeCategory = 'GPU';

const elements = {
  catalogPage: null,
  comparePage: null,
  categories: null,
  catalogGrid: null,
  search: null,
  searchResults: null,
  compareBar: null,
  modal: null,
  toast: null,

  slot0: null,
  slot1: null,
  compareGoBtn: null,
  compareNotice: null,

  modalChip: null,
  modalCategory: null,
  modalName: null,
  modalBrandModel: null,
  modalDescription: null,
  modalPrice: null,
  modalSpecs: null,
  modalTests: null,

  detailRowTemplate: null,
  searchResultTemplate: null
};

function refreshElements() {
  elements.catalogPage = document.getElementById('catalogPage');
  elements.comparePage = document.getElementById('comparePage');
  elements.categories = document.getElementById('categories');
  elements.catalogGrid = document.getElementById('catalogGrid');
  elements.search = document.getElementById('search');
  elements.searchResults = document.getElementById('results');
  elements.compareBar = document.getElementById('compareBar');
  elements.modal = document.getElementById('componentModal');
  elements.toast = document.getElementById('toast');

  elements.slot0 = document.getElementById('compareSlot0');
  elements.slot1 = document.getElementById('compareSlot1');
  elements.compareGoBtn = document.getElementById('compareGoBtn');
  elements.compareNotice = document.getElementById('compareNotice');

  elements.modalChip = document.getElementById('modalChip');
  elements.modalCategory = document.getElementById('modalCategory');
  elements.modalName = document.getElementById('modalName');
  elements.modalBrandModel = document.getElementById('modalBrandModel');
  elements.modalDescription = document.getElementById('modalDescription');
  elements.modalPrice = document.getElementById('modalPrice');
  elements.modalSpecs = document.getElementById('modalSpecs');
  elements.modalTests = document.getElementById('modalTests');

  elements.detailRowTemplate = document.getElementById('detailRowTemplate');
  elements.searchResultTemplate = document.getElementById('searchResultTemplate');
}

function formatMoney(value) {
  return Number(value).toLocaleString('pt-BR', {
    style: 'currency',
    currency: 'BRL'
  });
}

function showToast(message) {
  refreshElements();
  if (!elements.toast) return;
  elements.toast.textContent = message;
  elements.toast.classList.remove('hidden');

  clearTimeout(showToast.timeout);
  showToast.timeout = setTimeout(() => {
    elements.toast.classList.add('hidden');
  }, 2800);
}

function closeModal() {
  refreshElements();
  if (elements.modal && elements.modal.open) {
    elements.modal.close();
  }
}

function findComponent(id) {
  if (id === null || id === undefined) return null;
  return components.find((c) => String(c.id) === String(id)) || null;
}

function canSelect(component) {
  const first = findComponent(selected[0]);
  const second = findComponent(selected[1]);

  if (!first && !second) {
    return true;
  }

  return (
    (!first || first.category === component.category || String(first.id) === String(component.id)) &&
    (!second || second.category === component.category || String(second.id) === String(component.id))
  );
}

function setCategory(category) {
  activeCategory = category;
  renderCategories();
  updateCardVisibility();
}

function renderCategories() {
  document.querySelectorAll('[data-action="category"]').forEach((button) => {
    button.classList.toggle('active', button.dataset.category === activeCategory);
  });
}

function updateCardVisibility() {
  let visibleCount = 0;
  document.querySelectorAll('#catalogGrid .card').forEach((card) => {
    const isCurrent = card.dataset.category === activeCategory;
    card.style.display = isCurrent ? '' : 'none';
    if (isCurrent) {
      visibleCount++;
    }
  });

  const emptyEl = document.getElementById('emptyCategory');
  if (emptyEl) {
    emptyEl.classList.toggle('hidden', visibleCount > 0);
  }
}

function updateCardsSelection() {
  const selectedStrings = selected.filter(Boolean).map(String);
  document.querySelectorAll('#catalogGrid .card').forEach((card) => {
    const id = card.dataset.id;
    const comp = findComponent(id);
    const isSelected = selectedStrings.includes(String(id));
    const isCompatible = comp ? canSelect(comp) : true;

    card.classList.toggle('selected', isSelected);
    card.classList.toggle('disabled', !isCompatible);

    const selectBtn = card.querySelector('[data-action="select"]');
    if (selectBtn) {
      selectBtn.classList.toggle('neon', isSelected);
      selectBtn.classList.toggle('primary', !isSelected);
      selectBtn.textContent = isSelected ? 'Selecionado' : 'Comparar';
      selectBtn.disabled = !isCompatible && !isSelected;
    }
  });
}

function toggleSelection(id) {
  const sid = String(id);
  const targetComp = findComponent(sid);
  if (!targetComp) return;

  if (String(selected[0]) === sid) {
    selected[0] = null;
  } else if (String(selected[1]) === sid) {
    selected[1] = null;
  } else if (selected[0] === null) {
    const other = findComponent(selected[1]);
    if (other && other.category !== targetComp.category) {
      showToast('Selecione componentes da mesma categoria.');
      return;
    }
    selected[0] = sid;
  } else if (selected[1] === null) {
    const other = findComponent(selected[0]);
    if (other && other.category !== targetComp.category) {
      showToast('Selecione componentes da mesma categoria.');
      return;
    }
    selected[1] = sid;
  } else {
    const other = findComponent(selected[0]);
    if (other && other.category !== targetComp.category) {
      showToast('Selecione componentes da mesma categoria.');
      return;
    }
    selected[1] = sid;
  }

  sessionStorage.setItem('framechek_selected', JSON.stringify(selected));
  updateCardsSelection();
  updateCompareBar();
}

function removeSlot(slotIndex) {
  const index = Number(slotIndex);
  if (index === 0) {
    selected[0] = null;
  } else if (index === 1) {
    selected[1] = null;
  }

  sessionStorage.setItem('framechek_selected', JSON.stringify(selected));

  if (window.location.search.includes('c1=')) {
    window.location.href = 'index.php';
    return;
  }

  updateCardsSelection();
  updateCompareBar();
}

function updateCompareBar() {
  refreshElements();
  const first = findComponent(selected[0]);
  const second = findComponent(selected[1]);

  if (!first && !second) {
    if (elements.compareBar) {
      elements.compareBar.classList.add('hidden');
    }
    return;
  }

  if (elements.compareBar) {
    elements.compareBar.classList.remove('hidden');
  }

  updateSlot(elements.slot0, first);
  updateSlot(elements.slot1, second);

  const bothSelected = Boolean(first && second);
  if (elements.compareGoBtn) {
    elements.compareGoBtn.classList.toggle('hidden', !bothSelected);
  }
  if (elements.compareNotice) {
    elements.compareNotice.classList.toggle('hidden', bothSelected);
  }
}

function updateSlot(slotEl, component) {
  if (!slotEl) return;
  const placeholder = slotEl.querySelector('.slot-placeholder');
  const info = slotEl.querySelector('.slot-info');
  const brandEl = slotEl.querySelector('.slot-brand');
  const nameEl = slotEl.querySelector('.slot-name');

  if (component) {
    slotEl.classList.add('filled');
    if (placeholder) placeholder.classList.add('hidden');
    if (info) info.classList.remove('hidden');
    if (brandEl) brandEl.textContent = component.brand;
    if (nameEl) nameEl.textContent = component.name;
  } else {
    slotEl.classList.remove('filled');
    if (placeholder) placeholder.classList.remove('hidden');
    if (info) info.classList.add('hidden');
    if (brandEl) brandEl.textContent = '';
    if (nameEl) nameEl.textContent = '';
  }
}

function showCompare() {
  const c1 = selected[0] || selected[1];
  const c2 = selected[0] ? selected[1] : null;

  if (!selected[0] || !selected[1]) {
    showToast('Selecione dois componentes para comparar.');
    return;
  }
  window.location.href = `index.php?c1=${encodeURIComponent(selected[0])}&c2=${encodeURIComponent(selected[1])}`;
}

function showCatalog() {
  window.location.href = 'index.php';
}

function showDetail(id) {
  refreshElements();
  const component = findComponent(id);
  if (!component) return;

  if (elements.modalChip) {
    elements.modalChip.textContent = component.category === 'Motherboard' ? 'MB' : component.category;
  }
  if (elements.modalCategory) {
    elements.modalCategory.textContent = CATEGORIES[component.category] || component.category;
  }
  if (elements.modalName) {
    elements.modalName.textContent = component.name;
  }
  if (elements.modalBrandModel) {
    elements.modalBrandModel.textContent = `${component.brand} · ${component.model}`;
  }
  if (elements.modalDescription) {
    elements.modalDescription.textContent = component.description || '';
  }
  if (elements.modalPrice) {
    elements.modalPrice.textContent = formatMoney(component.price);
  }

  if (elements.modalSpecs && elements.detailRowTemplate) {
    elements.modalSpecs.replaceChildren();
    Object.entries(component.specs || {}).forEach(([key, value]) => {
      const fragment = elements.detailRowTemplate.content.cloneNode(true);
      const keySpan = fragment.querySelector('.detail-key');
      const valB = fragment.querySelector('.detail-val');
      if (keySpan) keySpan.textContent = key;
      if (valB) valB.textContent = value;
      elements.modalSpecs.appendChild(fragment);
    });
  }

  if (elements.modalTests) {
    elements.modalTests.replaceChildren();
    if (!component.tests || !component.tests.length) {
      const p = document.createElement('p');
      p.style.cssText = 'color:#777;font-size:13px;padding:12px';
      p.textContent = 'Testes não disponíveis para esta peça.';
      elements.modalTests.appendChild(p);
    } else {
      const grid = document.createElement('div');
      grid.className = 'detail-grid';
      component.tests.forEach(([name, result]) => {
        if (elements.detailRowTemplate) {
          const fragment = elements.detailRowTemplate.content.cloneNode(true);
          const keySpan = fragment.querySelector('.detail-key');
          const valB = fragment.querySelector('.detail-val');
          if (keySpan) keySpan.textContent = name;
          if (valB) valB.textContent = result;
          grid.appendChild(fragment);
        }
      });
      elements.modalTests.appendChild(grid);
    }
  }

  if (elements.modal && typeof elements.modal.showModal === 'function') {
    elements.modal.showModal();
  }
}

function renderSearchResults(query) {
  refreshElements();
  if (!elements.searchResults) return;

  const q = (query || '').trim().toLowerCase();
  let results = [];
  if (!q) {
    results = components.slice(0, 8);
  } else {
    results = components.filter((item) => {
      const name = (item.name || '').toLowerCase();
      const brand = (item.brand || '').toLowerCase();
      const model = (item.model || '').toLowerCase();
      const cat = (CATEGORIES[item.category] || item.category || '').toLowerCase();
      return name.includes(q) || brand.includes(q) || model.includes(q) || cat.includes(q);
    }).slice(0, 8);
  }

  elements.searchResults.replaceChildren();

  if (!results || !results.length) {
    const emptyDiv = document.createElement('div');
    emptyDiv.style.cssText = 'padding:16px;color:#777;font-size:13px;text-align:center';
    emptyDiv.textContent = 'Nenhum componente encontrado.';
    elements.searchResults.appendChild(emptyDiv);
  } else {
    results.forEach((item) => {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.dataset.action = 'search-result';
      btn.dataset.id = item.id;

      const chip = document.createElement('div');
      chip.className = 'chip search-chip';
      chip.textContent = item.category === 'Motherboard' ? 'MB' : item.category;

      const textSpan = document.createElement('span');
      textSpan.style.cssText = 'flex:1;min-width:0;text-align:left;pointer-events:none';

      const title = document.createElement('strong');
      title.className = 'search-name';
      title.style.cssText = 'display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis';
      title.textContent = item.name;

      const meta = document.createElement('small');
      meta.className = 'search-meta';
      meta.style.cssText = 'display:block;color:#777;white-space:nowrap;overflow:hidden;text-overflow:ellipsis';
      meta.textContent = `${item.brand} · ${item.model} · ${CATEGORIES[item.category] || item.category}`;

      textSpan.appendChild(title);
      textSpan.appendChild(meta);

      const price = document.createElement('span');
      price.className = 'search-price';
      price.style.cssText = 'pointer-events:none';
      price.textContent = formatMoney(item.price);

      btn.appendChild(chip);
      btn.appendChild(textSpan);
      btn.appendChild(price);

      elements.searchResults.appendChild(btn);
    });
  }

  elements.searchResults.classList.remove('hidden');
}

function handleSearch() {
  refreshElements();
  const query = elements.search ? elements.search.value : '';
  renderSearchResults(query);
}

function hideSearchResults() {
  refreshElements();
  if (elements.searchResults) {
    elements.searchResults.classList.add('hidden');
  }
}

function selectSearchResult(id) {
  const component = findComponent(id);
  if (!component) return;

  if (!canSelect(component)) {
    showToast('Só é possível comparar componentes da mesma categoria.');
    return;
  }

  activeCategory = component.category;
  renderCategories();
  updateCardVisibility();
  toggleSelection(id);

  if (elements.search) {
    elements.search.value = '';
  }
  hideSearchResults();
}

function handleDocumentClick(event) {
  const searchWrap = event.target.closest('.search-wrap');
  if (!searchWrap) {
    hideSearchResults();
  }

  const actionElement = event.target.closest('[data-action]');
  if (!actionElement) return;

  const action = actionElement.dataset.action;
  const id = actionElement.dataset.id;
  const category = actionElement.dataset.category;

  switch (action) {
    case 'category':
      if (category) setCategory(category);
      break;
    case 'detail':
      if (id) showDetail(id);
      break;
    case 'select':
      if (id) toggleSelection(id);
      break;
    case 'remove-slot':
      if (actionElement.dataset.slot !== undefined) {
        removeSlot(actionElement.dataset.slot);
      }
      break;
    case 'search-result':
      if (id) selectSearchResult(id);
      break;
    case 'compare':
      showCompare();
      break;
    case 'close-modal':
      closeModal();
      break;
    case 'back-catalog':
      showCatalog();
      break;
    default:
      break;
  }
}

function init() {
  refreshElements();
  document.addEventListener('click', handleDocumentClick);

  if (elements.search) {
    elements.search.addEventListener('input', handleSearch);
    elements.search.addEventListener('focus', handleSearch);
    elements.search.addEventListener('click', handleSearch);
  }

  if (elements.compareBar) {
    elements.compareBar.addEventListener('click', (event) => {
      const removeBtn = event.target.closest('[data-action="remove-slot"]');
      if (removeBtn && removeBtn.dataset.slot !== undefined) {
        event.preventDefault();
        event.stopPropagation();
        removeSlot(removeBtn.dataset.slot);
      }
    });
  }

  if (elements.modal) {
    elements.modal.addEventListener('click', (event) => {
      if (event.target === elements.modal) {
        closeModal();
      }
    });
  }

  const initialCompareEl = document.getElementById('initialCompare');
  if (initialCompareEl) {
    try {
      const initData = JSON.parse(initialCompareEl.textContent);
      if (initData.c1 && initData.c2) {
        selected = [initData.c1, initData.c2];
        sessionStorage.setItem('framechek_selected', JSON.stringify(selected));
      } else {
        const saved = sessionStorage.getItem('framechek_selected');
        if (saved) {
          const parsed = JSON.parse(saved);
          if (Array.isArray(parsed) && parsed.length === 2) {
            selected = [
              parsed[0] && findComponent(parsed[0]) ? String(parsed[0]) : null,
              parsed[1] && findComponent(parsed[1]) ? String(parsed[1]) : null
            ];
          }
        }
      }
    } catch (e) {}
  }

  renderCategories();
  updateCardVisibility();
  updateCardsSelection();
  updateCompareBar();
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', init);
} else {
  init();
}
