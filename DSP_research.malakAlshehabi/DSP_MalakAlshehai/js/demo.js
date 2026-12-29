/* إعادة تشغيل التجربة العملية (Demo) */
function initDemo() {
  /* demo replay */
  const term = $('#term'), bD = $('#bDeploy'), bP = $('#bPromote'), vd = $('#verdict'); let st, busy = false, run = 0;
  const esc = s => s.replace(/&/g, '&amp;').replace(/</g, '&lt;');
  function cls(l) { if (/^\$ /.test(l)) return 'c'; if (/^PASS/.test(l) || /SMOKE PASSED/.test(l)) return 'g'; if (/^FAIL|SMOKE FAILED|BLOCKED/.test(l)) return 'r'; return '' }
  function line(l) { const c = cls(l); const s = document.createElement('span'); if (c) s.className = c; s.innerHTML = esc(l) + '\n'; term.appendChild(s); term.scrollTop = term.scrollHeight }
  const sleep = ms => new Promise(r => setTimeout(r, matchMedia('(prefers-reduced-motion:reduce)').matches ? 0 : ms));
  function panels() {
    const s = st.stg, p = st.prod;
    $('#stgSite').innerHTML = '<div class="bn"><span>ENV: STAGING</span><span>' + (s ? 'commit: ' + s.commit : '—') + '</span></div><div class="bd">' + (!s ? '<p class="emp">لم يُنشر شيء إلى Staging بعد</p>' : '<p><b style="color:#111827">الإصدار ' + s.ver + '</b></p>' + (s.broken ? '<p class="bad">الصفحة معطوبة: الملف discount.js غير موجود (HTTP 404)</p><p class="emp">الشريط عالق على «جارٍ التحميل»</p>' : '<p class="ok">الصفحة تعمل وكود الخصم يُحسب</p>')) + '</div>';
    $('#prdSite').innerHTML = '<div class="bn"><span>ENV: PRODUCTION</span><span>commit: ' + p.commit + '</span></div><div class="bd"><p><b style="color:#111827">الإصدار ' + p.ver + '</b></p><p class="ok">يعمل ويخدم المستخدمين</p></div>'
  }
  function reset() { run++; $('input[name=v][value=v110]').checked = true; st = { stg: null, prod: { ver: '1.0.0', commit: 'b681e21' }, sel: null, passed: false }; term.innerHTML = '<span class="m">$ جاهز. Production يعمل الآن بالإصدار 1.0.0. اختر نسخة ثم انشرها إلى Staging.</span>\n'; vd.className = 'verdict'; vd.textContent = ''; bD.disabled = false; bP.disabled = true; busy = false; panels() }
  async function play(lines, d) { const id = run; for (const l of lines) { if (id !== run) return false; line(l); await sleep(d) } return id === run }
  bD.onclick = async () => {
    if (busy) return; busy = true; bD.disabled = bP.disabled = true; vd.className = 'verdict'; const k = $('input[name=v]:checked').value, L = LOGS[k]; term.innerHTML = ''; if (!await play(L.deploy, 140)) return;
    st.stg = { ver: L.ver, commit: L.commit, broken: k === 'v110' }; st.sel = k; panels(); busy = false; bD.disabled = false; bP.disabled = false
  };
  bP.onclick = async () => {
    if (busy || !st.stg) return; busy = true; bD.disabled = bP.disabled = true; const L = LOGS[st.sel]; line(''); if (!await play(L.promote, 170)) return;
    if (st.sel === 'v111') { st.prod = { ver: L.ver, commit: L.commit }; panels(); vd.className = 'verdict ok'; vd.textContent = 'نجح فحص الدخان على Staging، فرُقّي الـ commit نفسه إلى Production، وصار الإصدار 1.1.1 يعمل هناك' }
    else { vd.className = 'verdict no'; vd.textContent = 'فشل فحص الدخان على Staging، فمُنعت الترقية. Production ما زال على الإصدار 1.0.0 والمستخدمون لم يتأثروا' }
    busy = false; bD.disabled = false; bP.disabled = true
  };
  $('#reset').onclick = reset; reset();
}
