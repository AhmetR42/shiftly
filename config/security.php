<?php

return [
    /*
     * Content Security Policy for the React app. Everything (scripts, fonts,
     * API calls) comes from this site. React sets some inline styles, so
     * styles allow them.
     */
    'csp' => [
        "default-src 'self'",
        "script-src 'self'",
        "style-src 'self' 'unsafe-inline'",
        "font-src 'self' data:",
        "img-src 'self' data:",
        "connect-src 'self'",
        "manifest-src 'self'",
        "object-src 'none'",
        "base-uri 'self'",
        "form-action 'self'",
        "frame-ancestors 'none'",
    ],
];
