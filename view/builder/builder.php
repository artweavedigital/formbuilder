<?php
$pageId = $this->getUrl(0);
$schema = $this->getData(['module', $pageId, 'schema']);
$config = $this->getData(['module', $pageId, 'config']);
$csrf = isset($_SESSION['csrf']) ? $_SESSION['csrf'] : '';
?>
<style>
/* --- FormBuilder — UI (admin) --- */
.fbWrap{display:grid;grid-template-columns:280px 1fr 340px;gap:16px;align-items:start}
.fbCard{background:rgba(255,255,255,.86);border:1px solid rgba(0,0,0,.08);border-radius:14px;box-shadow:0 10px 30px rgba(0,0,0,.06);backdrop-filter:blur(8px)}
.fbHeader{display:grid;grid-template-columns:1fr;gap:10px;padding:14px 16px;margin-bottom:12px}
.fbHeaderTop{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
.fbHeader .fbTitle{font-weight:800;font-size:1.08rem;letter-spacing:.2px}
.fbHeaderActions{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px;align-items:stretch}
.fbNavActions{display:flex;gap:10px;flex-wrap:wrap}
.fbBtn{display:inline-flex;align-items:center;justify-content:center;gap:8px;border:1px solid rgba(0,0,0,.12);background:#fff;border-radius:12px;padding:10px 12px;font-weight:800;cursor:pointer;white-space:nowrap}
.fbBtn:hover{filter:brightness(.98)}
.fbBtnPrimary{background:linear-gradient(135deg,#111,#333);color:#fff;border-color:#111}
.fbBtnDanger{background:#fff;color:#a11414;border-color:rgba(161,20,20,.35)}
.fbSmall{font-size:.9rem;padding:6px 9px}
.fbBody{padding:14px 16px}
.fbPalette .fbItemTpl{display:flex;align-items:center;justify-content:space-between;gap:10px;border:1px dashed rgba(0,0,0,.18);border-radius:12px;padding:10px 12px;margin:10px 0;background:rgba(0,0,0,.02);cursor:grab}
.fbPalette .fbItemTpl b{font-size:.95rem}
.fbHint{font-size:.88rem;opacity:.75;line-height:1.35;margin-top:8px}
.fbCanvas{min-height:520px}
.fbCanvasGrid{display:grid;grid-template-columns:repeat(12,1fr);gap:12px;padding:14px;border-radius:14px;border:1px solid rgba(0,0,0,.08);background:linear-gradient(180deg,rgba(0,0,0,.02),rgba(0,0,0,.01))}
.fbField{position:relative;border:1px solid rgba(0,0,0,.12);border-radius:14px;background:#fff;padding:12px 12px 16px;box-shadow:0 8px 20px rgba(0,0,0,.05)}
.fbField.isActive{outline:3px solid rgba(0,0,0,.2)}
.fbFieldTop{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:10px}
.fbTag{font-size:.78rem;padding:3px 8px;border-radius:999px;background:rgba(0,0,0,.06)}
.fbHandle{cursor:grab;opacity:.7}
.fbResize{position:absolute;right:8px;bottom:8px;width:18px;height:18px;border-radius:6px;background:rgba(0,0,0,.08);cursor:ew-resize}
.fbGhost{opacity:.25}
.fbTrash{margin-top:10px;border:1px dashed rgba(161,20,20,.45);color:#a11414;border-radius:14px;padding:10px 12px;background:rgba(161,20,20,.04)}
.fbPropsRow{display:grid;grid-template-columns:1fr;gap:10px}
.fbLabel{font-weight:700;font-size:.92rem;margin-bottom:4px}
.fbInput, .fbSelect, .fbTextarea{width:100%;border:1px solid rgba(0,0,0,.16);border-radius:10px;padding:8px 10px;background:#fff}
.fbTextarea{min-height:92px;resize:vertical}
.fbTwoCols{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.fbMuted{opacity:.75;font-size:.88rem;line-height:1.35}
.fbFooter{margin-top:12px;display:flex;gap:8px;flex-wrap:wrap}
@media (max-width: 1100px){
  .fbWrap{grid-template-columns:1fr}
  .fbCanvasGrid{min-height:440px}
}
</style>

<div class="fbHeader fbCard">
  <div class="fbHeaderTop">
    <div class="fbTitle">FormBuilder — Constructeur</div>
    <div class="fbMuted">Glisser-déposer · Redimensionnement 1–12 · Ctrl+Z / Ctrl+Y</div>
  </div>

  <div class="fbHeaderActions">
    <button class="fbBtn fbBtnPrimary" id="fbSaveBtn">Enregistrer</button>
    <button class="fbBtn" id="fbExportBtn">Exporter JSON</button>
    <button class="fbBtn" id="fbImportBtn">Importer JSON</button>
  </div>

  <div class="fbNavActions">
    <a class="fbBtn fbSmall" href="<?php echo helper::baseUrl() . $pageId; ?>">Voir la page</a>
    <a class="fbBtn fbSmall" href="<?php echo helper::baseUrl() . $pageId . '/config'; ?>">Configuration</a>
    <a class="fbBtn fbSmall" href="<?php echo helper::baseUrl() . $pageId . '/submissions'; ?>">Soumissions</a>
  </div>
</div>

<div class="fbWrap">
  <div class="fbCard fbBody fbPalette">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px">
      <b>Palette</b><span class="fbTag">Glisser</span>
    </div>

    <div id="fbPaletteList">
      <div class="fbItemTpl" data-type="text"><b>Texte</b><span class="fbTag">input</span></div>
      <div class="fbItemTpl" data-type="textarea"><b>Texte long</b><span class="fbTag">textarea</span></div>
      <div class="fbItemTpl" data-type="email"><b>Email</b><span class="fbTag">email</span></div>
      <div class="fbItemTpl" data-type="tel"><b>Téléphone</b><span class="fbTag">tel</span></div>
      <div class="fbItemTpl" data-type="number"><b>Nombre</b><span class="fbTag">#</span></div>
      <div class="fbItemTpl" data-type="password"><b>Mot de passe</b><span class="fbTag">•••</span></div>
      <div class="fbItemTpl" data-type="date"><b>Date</b><span class="fbTag">date</span></div>
      <div class="fbItemTpl" data-type="upload"><b>Fichier</b><span class="fbTag">upload</span></div>
      <div class="fbItemTpl" data-type="select"><b>Liste déroulante</b><span class="fbTag">select</span></div>
      <div class="fbItemTpl" data-type="radio"><b>Radio</b><span class="fbTag">radio</span></div>
      <div class="fbItemTpl" data-type="checkbox"><b>Cases à cocher</b><span class="fbTag">checkbox</span></div>
      <div class="fbItemTpl" data-type="separator"><b>Séparateur</b><span class="fbTag">—</span></div>
      <div class="fbItemTpl" data-type="title"><b>Titre de section</b><span class="fbTag">H</span></div>
      <div class="fbItemTpl" data-type="paragraph"><b>Paragraphe</b><span class="fbTag">¶</span></div>
    </div>

    <div class="fbTrash" id="fbTrash">Corbeille — dépose ici pour supprimer</div>
    <div class="fbHint">Astuce : clique un bloc dans la zone de travail pour éditer ses propriétés à droite. Poignée en bas à droite pour ajuster la largeur (1–12).</div>
  </div>

  <div class="fbCard fbBody fbCanvas">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:10px">
      <b>Zone de travail</b><span class="fbTag">Grille 12</span>
    </div>
    <div class="fbCanvasGrid" id="fbCanvasGrid"></div>
    <div class="fbHint">Les éléments se placent automatiquement dans la grille. Le déplacement conserve l’ordre d’affichage.</div>
  </div>

  <div class="fbCard fbBody">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px">
      <b>Propriétés</b><span class="fbTag" id="fbSelTag">Aucune</span>
    </div>

    <div class="fbHint" style="margin-top:8px" id="fbPropsHint">Sélectionne un champ pour afficher ses options.</div>

    <div id="fbProps" style="margin-top:10px;display:none">
      <div class="fbPropsRow">
        <div>
          <div class="fbLabel">Libellé</div>
          <input class="fbInput" id="fbPropLabel" type="text" placeholder="Ex : Votre nom">
        </div>

        <div class="fbTwoCols">
          <div>
            <div class="fbLabel">Nom technique</div>
            <input class="fbInput" id="fbPropName" type="text" placeholder="ex : nom">
          </div>
          <div>
            <div class="fbLabel">Largeur</div>
            <select class="fbSelect" id="fbPropSpan"></select>
          </div>
        </div>

        <div class="fbTwoCols">
          <div>
            <div class="fbLabel">Obligatoire</div>
            <select class="fbSelect" id="fbPropReq">
              <option value="0">Non</option>
              <option value="1">Oui</option>
            </select>
          </div>
          <div>
            <div class="fbLabel">Placeholder</div>
            <input class="fbInput" id="fbPropPh" type="text" placeholder="ex : Jean Dupont">
          </div>
        </div>
        <div id="fbPropUploadWrap" style="display:none">
          <div class="fbLabel">Upload</div>

          <div class="fbTwoCols">
            <div>
              <div class="fbLabel">Multiple</div>
              <select class="fbSelect" id="fbPropMultiple">
                <option value="0">Non</option>
                <option value="1">Oui</option>
              </select>
            </div>
            <div>
              <div class="fbLabel">Fichiers max</div>
              <input class="fbInput" id="fbPropMaxFiles" type="number" min="1" max="20" value="3">
            </div>
          </div>

          <div class="fbTwoCols">
            <div>
              <div class="fbLabel">Taille max (Mo)</div>
              <input class="fbInput" id="fbPropMaxSize" type="number" min="1" max="64" value="8">
            </div>
            <div>
              <div class="fbLabel">Extensions</div>
              <input class="fbInput" id="fbPropAllowedExt" type="text" placeholder="pdf,jpg,png">
            </div>
          </div>

          <div class="fbMuted">Par défaut, le module utilise la configuration globale (Configuration → Upload). Ici tu peux surcharger par champ.</div>
        </div>


        <div id="fbPropOptionsWrap" style="display:none">
          <div class="fbLabel">Options (une par ligne)</div>
          <textarea class="fbTextarea" id="fbPropOptions" placeholder="Option A&#10;Option B&#10;Option C"></textarea>
          <div class="fbMuted">Pour “select / radio / checkbox”.</div>
        </div>

        <div id="fbPropTextWrap" style="display:none">
          <div class="fbLabel">Texte</div>
          <textarea class="fbTextarea" id="fbPropText" placeholder="Texte libre…"></textarea>
          <div class="fbMuted">Pour “titre / paragraphe”.</div>
        </div>

        <div class="fbFooter">
          <button class="fbBtn fbBtnDanger" id="fbDeleteBtn">Supprimer</button>
          <button class="fbBtn" id="fbDuplicateBtn">Dupliquer</button>
        </div>
      </div>
    </div>
  </div>
</div>


<script>
(function(){
  const PAGE_ID = <?php echo json_encode($pageId, JSON_UNESCAPED_UNICODE); ?>;
  const SAVE_URL = <?php echo json_encode(helper::baseUrl() . $pageId . '/save', JSON_UNESCAPED_UNICODE); ?>;
  const CSRF = <?php echo json_encode($csrf, JSON_UNESCAPED_UNICODE); ?>;

  // Schéma initial
  let schema = <?php echo json_encode($schema ? $schema : [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;

  // Historique (simple)
  let hist = [];
  let histIndex = -1;
  const pushHist = () => {
    hist = hist.slice(0, histIndex + 1);
    hist.push(JSON.parse(JSON.stringify(schema)));
    histIndex = hist.length - 1;
  };
  const undo = () => { if (histIndex > 0) { histIndex--; schema = JSON.parse(JSON.stringify(hist[histIndex])); render(); } };
  const redo = () => { if (histIndex < hist.length - 1) { histIndex++; schema = JSON.parse(JSON.stringify(hist[histIndex])); render(); } };

  const $ = (s, el=document) => el.querySelector(s);
  const $$ = (s, el=document) => Array.from(el.querySelectorAll(s));

  const canvas = $('#fbCanvasGrid');
  const palette = $('#fbPaletteList');
  const trash = $('#fbTrash');

  // Props
  const propsWrap = $('#fbProps');
  const propsHint = $('#fbPropsHint');
  const selTag = $('#fbSelTag');
  const propLabel = $('#fbPropLabel');
  const propName = $('#fbPropName');
  const propSpan = $('#fbPropSpan');
  const propReq = $('#fbPropReq');
  const propPh = $('#fbPropPh');
  const optWrap = $('#fbPropOptionsWrap');
  const propOptions = $('#fbPropOptions');
  const txtWrap = $('#fbPropTextWrap');
  const propText = $('#fbPropText');
  const upWrap = $('#fbPropUploadWrap');
  const propMultiple = $('#fbPropMultiple');
  const propMaxFiles = $('#fbPropMaxFiles');
  const propMaxSize = $('#fbPropMaxSize');
  const propAllowedExt = $('#fbPropAllowedExt');

  const fillSpan = () => {
    propSpan.innerHTML = '';
    for (let i=1;i<=12;i++){
      const o=document.createElement('option');
      o.value=String(i);
      o.textContent = i + '/12';
      propSpan.appendChild(o);
    }
  };
  fillSpan();

  const normalizeName = (s) => {
    s = (s || '').trim().toLowerCase();
    try { s = s.normalize('NFD').replace(/[\u0300-\u036f]/g,''); } catch(e){}
    s = s.replace(/[^a-z0-9]+/g,'_').replace(/^_+|_+$/g,'');
    return s || ('champ_' + Math.random().toString(36).slice(2,7));
  };

  const uid = () => 'fb_' + Math.random().toString(36).slice(2,10);

  const defaults = (type) => {
    const base = { eid: uid(), type, span: 12, props: { label: '', name: '', placeholder:'', required:false } };
    switch(type){
      case 'text': base.props.label='Champ texte'; base.span=6; break;
      case 'textarea': base.props.label='Texte long'; base.span=12; break;
      case 'email': base.props.label='Email'; base.span=6; break;
      case 'tel': base.props.label='Téléphone'; base.span=6; break;
      case 'number': base.props.label='Nombre'; base.span=4; break;
      case 'password': base.props.label='Mot de passe'; base.span=6; break;
      case 'date': base.props.label='Date'; base.span=4; break;
      case 'upload': base.props.label='Fichier'; base.span=12; base.props.multiple=true; base.props.maxFiles=3; base.props.maxSizeMb=8; base.props.allowedExt='pdf,jpg,jpeg,png'; break;
      case 'select': base.props.label='Sélection'; base.span=6; base.props.options=['Option A','Option B']; break;
      case 'radio': base.props.label='Choix unique'; base.span=12; base.props.options=['Option A','Option B']; break;
      case 'checkbox': base.props.label='Choix multiples'; base.span=12; base.props.options=['Option A','Option B']; break;
      case 'separator': base.props.label=''; base.span=12; break;
      case 'title': base.props.text='Titre de section'; base.span=12; break;
      case 'paragraph': base.props.text='Texte descriptif…'; base.span=12; break;
    }
    if (!base.props.name && base.props.label) base.props.name = normalizeName(base.props.label);
    return base;
  };

  let selectedEid = null;

  const isChoice = (type) => ['select','radio','checkbox'].includes(type);
  const isTextual = (type) => ['title','paragraph'].includes(type);
  const isUpload = (type) => ['upload'].includes(type);

  const renderFieldPreview = (item) => {
    const p = item.props || {};
    const lbl = p.label || (item.type || 'Champ');
    const ph = p.placeholder || '';
    const req = p.required ? ' *' : '';
    const tag = item.type;

    let inner = '';
    if (item.type === 'separator'){
      inner = `<div style="height:1px;background:rgba(0,0,0,.12);margin:8px 0"></div>`;
    } else if (item.type === 'title'){
      inner = `<div style="font-weight:800;font-size:1.05rem">${escapeHtml(p.text||'Titre')}</div>`;
    } else if (item.type === 'paragraph'){
      inner = `<div style="opacity:.8;line-height:1.35">${escapeHtml(p.text||'')}</div>`;
    } else if (isChoice(item.type)){
      inner = `<div style="font-weight:700;margin-bottom:6px">${escapeHtml(lbl)}${req}</div><div style="opacity:.75;font-size:.9rem">(${tag})</div>`;
    } else {
      inner = `<div style="font-weight:700;margin-bottom:6px">${escapeHtml(lbl)}${req}</div><div style="opacity:.75;font-size:.9rem">${escapeHtml(ph||tag)}</div>`;
    }

    return `
      <div class="fbFieldTop">
        <span class="fbHandle">⋮⋮</span>
        <span class="fbTag">${tag}</span>
      </div>
      ${inner}
      <div class="fbResize" title="Redimensionner"></div>
    `;
  };

  function escapeHtml(s){
    return String(s||'').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  }

  const render = () => {
    canvas.innerHTML = '';
    schema.forEach(item => {
      const el = document.createElement('div');
      el.className = 'fbField' + (item.eid === selectedEid ? ' isActive' : '');
      el.dataset.eid = item.eid;
      el.style.gridColumn = `span ${item.span || 12}`;
      el.innerHTML = renderFieldPreview(item);

      // selection
      el.addEventListener('click', (ev)=>{
        ev.stopPropagation();
        selectedEid = item.eid;
        showProps();
        render();
      });

      canvas.appendChild(el);
    });

    bindResizers();
    syncSortable();
  };

  const getSelected = () => schema.find(x => x.eid === selectedEid) || null;

  const showProps = () => {
    const item = getSelected();
    if (!item){
      propsWrap.style.display = 'none';
      propsHint.style.display = 'block';
      selTag.textContent = 'Aucune';
      return;
    }

    propsWrap.style.display = 'block';
    propsHint.style.display = 'none';
    selTag.textContent = item.type;

    const p = item.props || {};
    propLabel.value = p.label || '';
    propName.value  = p.name || '';
    propSpan.value  = String(item.span || 12);
    propReq.value   = p.required ? '1' : '0';
    propPh.value    = p.placeholder || '';

    optWrap.style.display = isChoice(item.type) ? 'block' : 'none';
    txtWrap.style.display = isTextual(item.type) ? 'block' : 'none';
    upWrap.style.display = isUpload(item.type) ? 'block' : 'none';

    propOptions.value = (p.options && Array.isArray(p.options)) ? p.options.join('\n') : '';
    propText.value = p.text || '';

    propMultiple.value = p.multiple ? '1' : '0';
    propMaxFiles.value = (p.maxFiles || 3);
    propMaxSize.value = (p.maxSizeMb || 8);
    propAllowedExt.value = (p.allowedExt || '');
  };

  const applyProp = (fn) => {
    const item = getSelected();
    if (!item) return;
    pushHist();
    fn(item);
    render();
    showProps();
  };

  // Inputs events
  propLabel.addEventListener('input', () => applyProp(it => {
    it.props = it.props || {};
    it.props.label = propLabel.value;
    if (!it.props.name) it.props.name = normalizeName(it.props.label);
  }));
  propName.addEventListener('input', () => applyProp(it => {
    it.props = it.props || {};
    it.props.name = normalizeName(propName.value);
    propName.value = it.props.name;
  }));
  propSpan.addEventListener('change', () => applyProp(it => { it.span = parseInt(propSpan.value,10)||12; }));
  propReq.addEventListener('change', () => applyProp(it => { it.props.required = (propReq.value === '1'); }));
  propPh.addEventListener('input', () => applyProp(it => { it.props.placeholder = propPh.value; }));
  propOptions.addEventListener('input', () => applyProp(it => {
    it.props.options = propOptions.value.split('\n').map(s=>s.trim()).filter(Boolean);
  }));
  propText.addEventListener('input', () => applyProp(it => {
    it.props.text = propText.value;
  }));

  // Upload props
  propMultiple.addEventListener('change', () => applyProp(it => { it.props.multiple = (propMultiple.value === '1'); }));
  propMaxFiles.addEventListener('input', () => applyProp(it => { it.props.maxFiles = Math.max(1, Math.min(20, parseInt(propMaxFiles.value,10)||3)); propMaxFiles.value = String(it.props.maxFiles); }));
  propMaxSize.addEventListener('input', () => applyProp(it => { it.props.maxSizeMb = Math.max(1, Math.min(64, parseInt(propMaxSize.value,10)||8)); propMaxSize.value = String(it.props.maxSizeMb); }));
  propAllowedExt.addEventListener('input', () => applyProp(it => { it.props.allowedExt = propAllowedExt.value; }));

  // Delete / duplicate
  $('#fbDeleteBtn').addEventListener('click', () => {
    const item = getSelected();
    if (!item) return;
    pushHist();
    schema = schema.filter(x => x.eid !== item.eid);
    selectedEid = null;
    render();
    showProps();
  });
  $('#fbDuplicateBtn').addEventListener('click', () => {
    const item = getSelected();
    if (!item) return;
    pushHist();
    const clone = JSON.parse(JSON.stringify(item));
    clone.eid = uid();
    schema.splice(schema.findIndex(x=>x.eid===item.eid)+1, 0, clone);
    selectedEid = clone.eid;
    render();
    showProps();
  });

  // Sorting / drag from palette
  let sortableCanvas = null;
  let sortablePalette = null;

  function syncSortable(){
    if (sortableCanvas) return;
    sortablePalette = new Sortable(palette, {
      group: { name: 'fb', pull: 'clone', put: false },
      sort: false,
      animation: 150,
      ghostClass: 'fbGhost'
    });

    sortableCanvas = new Sortable(canvas, {
      group: { name: 'fb', pull: true, put: true },
      handle: '.fbHandle',
      animation: 150,
      ghostClass: 'fbGhost',
      onAdd: (evt) => {
        // item dropped from palette
        const tpl = evt.item;
        const type = tpl.getAttribute('data-type');
        if (!type) return;

        pushHist();

        const newItem = defaults(type);
        const insertAt = evt.newIndex;

        // Remove clone DOM element
        tpl.parentNode && tpl.parentNode.removeChild(tpl);

        schema.splice(insertAt, 0, newItem);
        selectedEid = newItem.eid;
        render();
        showProps();
      },
      onUpdate: () => {
        pushHist();
        // reorder schema from DOM order
        const order = $$('.fbField', canvas).map(el => el.dataset.eid);
        schema.sort((a,b) => order.indexOf(a.eid) - order.indexOf(b.eid));
      }
    });

    // Trash as drop zone via Sortable (fake list)
    new Sortable(trash, {
      group: { name: 'fb', pull: false, put: true },
      sort: false,
      onAdd: (evt) => {
        const eid = evt.item && evt.item.dataset ? evt.item.dataset.eid : null;
        if (!eid) { evt.item && evt.item.remove(); return; }
        pushHist();
        schema = schema.filter(x => x.eid !== eid);
        if (selectedEid === eid) selectedEid = null;
        evt.item && evt.item.remove();
        render();
        showProps();
      }
    });
  }

  // Native resizer (no extra libs)
  function bindResizers(){
    $$('.fbResize', canvas).forEach(handle => {
      handle.onpointerdown = (ev) => {
        ev.preventDefault();
        ev.stopPropagation();
        const field = handle.closest('.fbField');
        if (!field) return;
        const eid = field.dataset.eid;
        selectedEid = eid;
        showProps();
        render();

        const startX = ev.clientX;
        const startW = field.getBoundingClientRect().width;
        const gridW  = canvas.getBoundingClientRect().width;

        field.setPointerCapture(ev.pointerId);

        const onMove = (e) => {
          const dx = e.clientX - startX;
          const w = Math.max(120, startW + dx);
          const span = Math.max(1, Math.min(12, Math.round((w / gridW) * 12)));
          field.style.gridColumn = `span ${span}`;
          const item = getSelected();
          if (item) {
            item.span = span;
            propSpan.value = String(span);
          }
        };
        const onUp = (e) => {
          field.releasePointerCapture(ev.pointerId);
          field.removeEventListener('pointermove', onMove);
          field.removeEventListener('pointerup', onUp);
          field.removeEventListener('pointercancel', onUp);
          pushHist();
        };

        field.addEventListener('pointermove', onMove);
        field.addEventListener('pointerup', onUp);
        field.addEventListener('pointercancel', onUp);
      };
    });
  }

  // Save
  async function save(){
    const btn = $('#fbSaveBtn');
    const old = btn.textContent;
    btn.textContent = 'Enregistrement…';
    btn.disabled = true;

    try{
      const fd = new FormData();
      fd.append('csrf', CSRF);
      fd.append('schema', JSON.stringify(schema));

      const res = await fetch(SAVE_URL, {
        method:'POST',
        body: fd,
        credentials:'same-origin',
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
      });

      const txt = await res.text();
      let j = null;
      try { j = JSON.parse(txt); } catch(e) {}

      if (!res.ok) {
        throw new Error('HTTP ' + res.status + ' — ' + (j && j.error ? j.error : (txt ? txt.slice(0, 200) : 'Erreur inconnue')));
      }
      if (!j || !j.ok) {
        throw new Error((j && j.error) ? j.error : (txt ? txt.slice(0, 200) : 'Erreur inconnue'));
      }
      btn.textContent = 'Enregistré ✓';
      setTimeout(()=>btn.textContent=old, 1100);
    }catch(err){
      console.error(err);
      alert('Impossible d’enregistrer : ' + err.message);
      btn.textContent = old;
    }finally{
      btn.disabled = false;
    }
  }
  $('#fbSaveBtn').addEventListener('click', save);

  // Export / Import
  $('#fbExportBtn').addEventListener('click', () => {
    const blob = new Blob([JSON.stringify(schema, null, 2)], {type:'application/json'});
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = `formbuilder-${PAGE_ID}.json`;
    document.body.appendChild(a); a.click(); a.remove();
    URL.revokeObjectURL(a.href);
  });

  $('#fbImportBtn').addEventListener('click', () => {
    const input = document.createElement('input');
    input.type = 'file';
    input.accept = 'application/json';
    input.onchange = async () => {
      const file = input.files && input.files[0];
      if (!file) return;
      const txt = await file.text();
      let j = null;
      try { j = JSON.parse(txt); } catch(e){}
      if (!Array.isArray(j)) { alert('JSON invalide'); return; }
      pushHist();
      schema = j;
      selectedEid = null;
      render();
      showProps();
    };
    input.click();
  });

  // Keyboard shortcuts
  window.addEventListener('keydown', (e)=>{
    if (e.ctrlKey && e.key.toLowerCase() === 'z') { e.preventDefault(); undo(); showProps(); }
    if (e.ctrlKey && e.key.toLowerCase() === 'y') { e.preventDefault(); redo(); showProps(); }
    if (e.key === 'Delete' || e.key === 'Backspace') {
      const item = getSelected();
      if (!item) return;
      // éviter de supprimer quand on tape dans un input
      const tag = (document.activeElement && document.activeElement.tagName || '').toLowerCase();
      if (['input','textarea','select'].includes(tag)) return;
      e.preventDefault();
      pushHist();
      schema = schema.filter(x => x.eid !== item.eid);
      selectedEid = null;
      render();
      showProps();
    }
  });

  // Init
  pushHist();
  render();
  showProps();

  // Click outside => unselect
  document.addEventListener('click', (e)=>{
    if (!e.target.closest('.fbField') && !e.target.closest('#fbProps')) {
      selectedEid = null;
      render();
      showProps();
    }
  });

})();
</script>
