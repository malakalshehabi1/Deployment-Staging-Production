/* أدوات مشتركة وبيانات الصفحة (تأتي من api.php) */
const $ = (s, r = document) => r.querySelector(s), $$ = (s, r = document) => [...r.querySelectorAll(s)];
const NAME = { dev: 'Development', stg: 'Staging', prd: 'Production' };
let CMP, LOGS;
