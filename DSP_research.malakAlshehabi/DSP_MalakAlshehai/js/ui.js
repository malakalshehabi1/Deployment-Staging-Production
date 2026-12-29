/* واجهة الصفحة: العدسة، الجدول، التبويبات، النسخ، الأسعار، التكبير، التمرير */
function initUI() {
  /* lens */
  let lens = '';
  function setLens(e) {
    lens = (lens === e) ? '' : e; document.documentElement.dataset.env = lens;
    $$('.pill,.node').forEach(b => b.setAttribute('aria-pressed', b.dataset.e === lens));
    $('#cmp').dataset.lens = lens; renderDim();
  }
  $$('.pill,.node').forEach(b => b.onclick = () => setLens(b.dataset.e));
  function renderDim() {
    const i = { dev: 1, stg: 2, prd: 3 }[lens]; const d = $('#dim');
    if (!i) { d.innerHTML = '<p class="ph">اضغط على بيئة لتظهر تفاصيلها</p>'; return }
    d.innerHTML = '<h3>' + NAME[lens] + '</h3><dl>' + CMP.map(r => '<div><dt>' + r[0] + '</dt><dd>' + r[i] + '</dd></div>').join('') + '</dl>'
  }
  /* comparison table */
  (function () {
    const t = document.createElement('table'); const E = ['dev', 'stg', 'prd'];
    t.innerHTML = '<thead><tr><th class="k">وجه المقارنة</th>' + E.map(e => '<th data-e="' + e + '">' + NAME[e] + '</th>').join('') + '</tr></thead><tbody>' +
      CMP.map(r => '<tr><td class="k">' + r[0] + '</td>' + E.map((e, i) => '<td data-e="' + e + '" data-n="' + NAME[e] + '">' + r[i + 1] + '</td>').join('') + '</tr>').join('') + '</tbody>';
    $('#cmp').appendChild(t)
  })();
  /* tabs */
  $$('[data-tabs]').forEach(w => {
    const tabs = $$('[role=tab]', w); tabs.forEach(t => t.onclick = () => { tabs.forEach(x => { x.setAttribute('aria-selected', x === t); $('#' + x.dataset.pane).hidden = x !== t }) });
    w.addEventListener('keydown', e => { if (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') return; const i = tabs.findIndex(x => x.getAttribute('aria-selected') === 'true'); const n = tabs[(i + (e.key === 'ArrowLeft' ? 1 : -1) + tabs.length) % tabs.length]; n.click(); n.focus() })
  });
  /* prices */
  (function () {
    const w = $('.prices'); if (!w) return;
    $$('.chip').forEach(c => c.onclick = () => { $$('.chip').forEach(x => x.classList.toggle('on', x === c)); $$('.price', w).forEach(p => p.hidden = c.dataset.p !== 'all' && p.dataset.p !== c.dataset.p) });
    $$('.viewtog button').forEach(b => b.onclick = () => { $$('.viewtog button').forEach(x => x.classList.toggle('on', x === b)); w.dataset.view = b.dataset.v })
  })();
  /* lightbox */
  const lb = $('#lb'); $$('.zoom').forEach(z => z.onclick = () => { $('img', lb).src = z.dataset.src; lb.showModal() }); lb.onclick = () => lb.close();
  /* progress, spy, menu, reveal */
  const bar = $('#bar'); function prog() { const h = document.documentElement; bar.style.width = (h.scrollTop / (h.scrollHeight - h.clientHeight) * 100) + '%' } addEventListener('scroll', prog, { passive: true }); prog();
  const links = $$('#nav a'); const spy = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) links.forEach(a => a.classList.toggle('on', a.getAttribute('href') === '#' + e.target.id)) }), { rootMargin: '-40% 0px -55% 0px' });
  $$('section.sec').forEach(s => spy.observe(s));
  $('#menu').onclick = () => { const o = $('#hd').classList.toggle('open'); $('#menu').setAttribute('aria-expanded', o) }; links.forEach(a => a.addEventListener('click', () => $('#hd').classList.remove('open')));
  const rv = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); rv.unobserve(e.target) } }), { threshold: .04 });
  $$('.reveal').forEach(r => rv.observe(r));
}

/* copy: يعمل فور تحميل الصفحة، ولا ينتظر البيانات */
(function () {
  // طريقة احتياطية عندما لا يتوفر navigator.clipboard (رابط http غير localhost)
  function oldCopy(txt) {
    const a = document.createElement('textarea'); a.value = txt; a.readOnly = true;
    a.style.position = 'fixed'; a.style.opacity = '0'; document.body.appendChild(a); a.select();
    let ok = false; try { ok = document.execCommand('copy') } catch (e) { }
    a.remove(); return ok
  }
  $$('.copy').forEach(b => b.onclick = async () => {
    const pre = $('pre', b.parentNode), txt = pre.textContent; let ok = false;
    try { await navigator.clipboard.writeText(txt); ok = true } catch (e) { ok = oldCopy(txt) }
    if (!ok) { const r = document.createRange(); r.selectNodeContents(pre); getSelection().removeAllRanges(); getSelection().addRange(r) }
    b.textContent = ok ? 'تم النسخ' : 'حدّدتُ النص'; setTimeout(() => b.textContent = 'نسخ', 1600)
  });
})();
