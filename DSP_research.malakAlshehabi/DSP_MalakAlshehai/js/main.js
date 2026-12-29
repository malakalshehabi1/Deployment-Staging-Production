/* تحميل البيانات من api.php ثم تشغيل الواجهة */
const api = n => fetch('api.php?name=' + n).then(r => { if (!r.ok) throw 0; return r.json() });
Promise.all([api('comparison'), api('logs')]).then(([c, l]) => {
  CMP = c; LOGS = l; initUI(); initDemo();
}).catch(() => {
  $('#cmp').textContent = 'تعذّر تحميل البيانات. شغّل الموقع عبر خادم PHP (php -S localhost:8000)';
});
