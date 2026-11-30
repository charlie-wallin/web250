<?php
// Run locally in your browser, not on a public webhost.
header('Content-Type: text/plain; charset=UTF-8');
print 'PHP version: ' . PHP_VERSION . PHP_EOL;
foreach (['curl', 'pdo_mysql', 'json'] as $extension) {
    print $extension . ': ' . (extension_loaded($extension) ? 'enabled' : 'MISSING') . PHP_EOL;
}
print 'Bird photo cache writable: ' . (is_writable(__DIR__ . '/../asgn13/private/photo_cache') ? 'yes' : 'no') . PHP_EOL;
print 'Salamander photo cache writable: ' . (is_writable(__DIR__ . '/02_salamander_api/cache') ? 'yes' : 'no') . PHP_EOL;
