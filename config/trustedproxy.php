<?php

$configuredProxies = array_values(array_filter(array_map(
    'trim',
    explode(',', (string) env('TRUSTED_PROXIES', ''))
)));

return [
    // Keep this null by default so forwarded headers are never trusted accidentally.
    'proxies' => $configuredProxies === [] ? null : $configuredProxies,
];
