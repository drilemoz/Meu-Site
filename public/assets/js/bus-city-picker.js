// Transporte: lista própria, com cidades cadastradas disponíveis sem consultar a API.
(() => {
  const normalize = value => value.trim().normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase('pt-BR');
  const pickers = [];
  document.querySelectorAll('[data-bus-city]').forEach(root => {
    const field = root.querySelector('input');
    const native = root.querySelector('datalist');
    const toggle = root.querySelector('.bus-city-toggle');
    const panel = root.querySelector('.bus-city-panel');
    const list = root.querySelector('.bus-city-options');
    const status = root.querySelector('.bus-city-status');
    if (!field || !native || !toggle || !panel || !list || !status) return;
    const local = Array.from(native.options, option => ({name: option.value, source: 'Portal'}));
    const optional = !field.required;
    let active = -1, rows = [], timer, controller, generation = 0;
    field.removeAttribute('list'); // O datalist continua disponível se o JS não carregar.
    field.setAttribute('role', 'combobox');
    field.setAttribute('aria-autocomplete', 'list');
    field.setAttribute('aria-controls', list.id);
    field.setAttribute('aria-expanded', 'false');
    toggle.hidden = false;
    const cancel = () => { clearTimeout(timer); controller?.abort(); generation++; };
    const activate = index => {
      active = index;
      Array.from(list.children).forEach((node, i) => node.classList.toggle('is-active', i === active));
      if (active < 0) field.removeAttribute('aria-activedescendant');
      else {
        const node = list.children[active];
        field.setAttribute('aria-activedescendant', node.id);
        // Rola apenas a lista, sem deslocar a página ou o teclado.
        const top = node.offsetTop, bottom = top + node.offsetHeight;
        if (top < list.scrollTop) list.scrollTop = top;
        else if (bottom > list.scrollTop + list.clientHeight) list.scrollTop = bottom - list.clientHeight;
      }
    };
    const close = () => {
      cancel(); panel.hidden = true; activate(-1);
      field.setAttribute('aria-expanded', 'false'); toggle.setAttribute('aria-expanded', 'false');
    };
    pickers.push({root, close});
    const choose = index => {
      if (!rows[index]) return;
      field.value = rows[index].name;
      close();
      field.dispatchEvent(new Event('change', {bubbles: true}));
      // No celular, recolhe o teclado; a seta permanece disponível para reabrir.
      if (document.activeElement === field) field.blur();
      toggle.focus({preventScroll: true});
    };
    const render = (query, remote = [], pending = false, failed = false) => {
      const term = normalize(query);
      const matches = new Map();
      for (const item of local) if (normalize(item.name).includes(term)) matches.set(normalize(item.name), item);
      for (const item of remote) {
        if (!item || typeof item.name !== 'string' || !item.name.trim() || !normalize(item.name).includes(term)) continue;
        const key = normalize(item.name), prior = matches.get(key);
        matches.set(key, {name: prior?.name || item.name, uf: typeof item.uf === 'string' ? item.uf : '', source: prior?.source || item.source});
      }
      rows = Array.from(matches.values()).sort((a,b) => Number(b.source === 'Portal') - Number(a.source === 'Portal') || Number(normalize(b.name).startsWith(term)) - Number(normalize(a.name).startsWith(term)) || a.name.localeCompare(b.name, 'pt-BR'));
      if (optional && !term) rows.unshift({name: '', source: 'Todas as rotas'});
      list.replaceChildren(...rows.map((item, index) => {
        const option = document.createElement('div');
        option.id = `${list.id}-${index}`; option.setAttribute('role', 'option');
        option.setAttribute('aria-selected', String(normalize(item.name) === normalize(field.value)));
        option.className = 'bus-city-option';
        const name = document.createElement('span'); name.textContent = item.name || 'Todos os destinos';
        const meta = document.createElement('small');
        meta.textContent = [item.uf, item.source === 'Portal' ? 'Linha cadastrada' : item.source === 'Todas as rotas' ? 'Sem filtro' : 'Município'].filter(Boolean).join(' · ');
        option.append(name, meta);
        option.addEventListener('mousedown', event => event.preventDefault());
        option.addEventListener('click', () => choose(index));
        return option;
      }));
      list.scrollTop = 0; activate(-1);
      status.textContent = pending ? 'Buscando mais cidades…' : failed ? (rows.length ? 'Catálogo externo indisponível. Resultados locais:' : 'Catálogo indisponível. Você pode digitar a cidade.') : rows.length ? (term ? `${rows.length} opções encontradas` : 'Cidades com linhas cadastradas') : term ? 'Nenhuma sugestão. Você pode digitar a cidade.' : 'Nenhuma cidade cadastrada. Digite para pesquisar.';
    };
    const open = (query, searchRemote = false) => {
      pickers.forEach(picker => { if (picker.root !== root) picker.close(); });
      cancel(); panel.hidden = false;
      field.setAttribute('aria-expanded', 'true'); toggle.setAttribute('aria-expanded', 'true');
      const q = query.trim(), pending = searchRemote && q.length >= 2 && q.length <= 60;
      render(q, [], pending);
      if (!pending) return;
      const token = generation;
      timer = setTimeout(async () => {
        controller = new AbortController();
        try {
          const response = await fetch(`/api_cities.php?q=${encodeURIComponent(q)}`, {signal: controller.signal});
          if (!response.ok) throw new Error('Catálogo indisponível');
          const data = await response.json();
          if (!Array.isArray(data)) throw new Error('Resposta inválida');
          if (token === generation && !panel.hidden) render(q, data);
        } catch (error) {
          if (token === generation && !panel.hidden && error.name !== 'AbortError') render(q, [], false, true);
        }
      }, 280);
    };
    toggle.addEventListener('click', () => { if (!panel.hidden) close(); else open(''); });
    field.addEventListener('focus', () => { if (panel.hidden) open(''); });
    field.addEventListener('click', () => { if (panel.hidden) open(''); });
    field.addEventListener('input', () => open(field.value, true));
    field.addEventListener('keydown', event => {
      if (event.isComposing) return;
      if (event.key === 'Escape' && !panel.hidden) { event.preventDefault(); close(); }
      if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
        event.preventDefault(); if (panel.hidden) open('');
        if (rows.length) activate(active < 0 ? (event.key === 'ArrowDown' ? 0 : rows.length - 1) : (active + (event.key === 'ArrowDown' ? 1 : -1) + rows.length) % rows.length);
      }
      if (event.key === 'Enter' && !panel.hidden && active >= 0) { event.preventDefault(); choose(active); }
      if (event.key === 'Tab') close();
    });
    root.addEventListener('focusout', event => { if (event.relatedTarget && !root.contains(event.relatedTarget)) close(); });
    root.closest('details')?.addEventListener('toggle', event => { if (!event.currentTarget.open) close(); });
    root.closest('form')?.addEventListener('submit', close);
  });
  if (pickers.length) document.addEventListener('pointerdown', event => pickers.forEach(picker => { if (!picker.root.contains(event.target)) picker.close(); }));
  if (pickers.length) document.addEventListener('keydown', event => { if (event.key === 'Escape') pickers.forEach(picker => picker.close()); });
})();
