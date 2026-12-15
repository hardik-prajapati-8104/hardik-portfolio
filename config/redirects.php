<?php

return [
    /*
    | Hosts an administrator may redirect to (besides this site's own host from APP_URL). Anything else is refused, which
    | prevents open / unsafe external redirects. Comma separated in .env, e.g.:
    |   REDIRECT_ALLOWED_HOSTS=github.com,www.linkedin.com
    */
    'allowed_hosts' => array_values(array_filter(array_map(
        fn ($h) => strtolower(trim($h)),
        explode(',', (string) env('REDIRECT_ALLOWED_HOSTS', ''))
    ))),

    // how long redirect / 404 log rows are kept
    'log_days' => 90,
];
