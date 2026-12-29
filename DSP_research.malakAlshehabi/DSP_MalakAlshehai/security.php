<?php
// رؤوس الأمان: تُستدعى في أول كل ملف PHP قبل أي إخراج
header_remove('X-Powered-By');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; "
    . "script-src 'self'; "
    . "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; "
    . "font-src 'self' https://fonts.gstatic.com; "
    . "object-src 'none'; base-uri 'self'; form-action 'self'; "
    . "frame-ancestors 'self'");
